@load('mobile-menu.js', 'body')
@load('theme.css')
<section class="xt-helpdesk xt-board">
    @if (!empty($module_info->header_text))
        {!! $module_info->header_text !!}
    @endif
    @if ($oDocument && $oDocument->isExists())
        @include('article')
    @else
        @php
            $entries = array();
            $notices = ($category || $search_keyword) ? array() : (array)$notice_list;
            foreach (array($notices, (array)$document_list) as $group) {
                foreach ($group as $doc) {
                    if (!isset($entries[$doc->document_srl])) {
                        $entries[$doc->document_srl] = $doc;
                    }
                }
            }

        @endphp
        <header class="xt-heading">
            <h1>{{ $module_info->browser_title }}</h1>
            @if (!empty($grant->write_document))
                <a class="xt-action" href="{{ getNotEncodedUrl('act','dispBoardWrite','document_srl','') }}"><span aria-hidden="true">＋</span> {{ $lang->cmd_write }}</a>
            @endif
        </header>
        <div class="xt-index">
            <aside class="xt-index-aside"><h2 class="xt-subhead">{{ $lang->category }}</h2>
                @if (empty($category_list) || $module_info->use_category !== 'Y')
                    <a class="xt-return" href="{{ getNotEncodedUrl('','mid',$mid,'vid',$vid) }}">전체 게시글</a>
                @else
                    <details class="xt-mobile-menu" open><summary>분류 선택</summary>@include('categories')</details>
                @endif
            </aside>
            <div class="xt-register">
                @include('search')
                <div class="xt-band flex items-center justify-between"><span>게시글 색인</span><span>{{ number_format((int)$total_count) }}건</span></div>
                @php $number = 0; @endphp
                @foreach ($entries as $doc)
                    @php $number++; @endphp
                    @include('entry', array('lang' => $lang, 'module_info' => $module_info, 'doc' => $doc, 'featured' => false, 'number' => $number))
                @endforeach
                @if (!$entries)
                    <p class="xt-empty">{{ $lang->no_documents }}</p>
                @endif
            </div>
        </div>
        @include('pagination')
    @endif
    @if (!empty($module_info->footer_text))
        {!! $module_info->footer_text !!}
    @endif
</section>
