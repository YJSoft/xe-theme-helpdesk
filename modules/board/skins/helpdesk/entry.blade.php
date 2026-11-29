@php
    $visibleTitle = $doc->isAccessible(true);
    $publicPreview = $visibleTitle && !$doc->isSecret();
    $href = getNotEncodedUrl('document_srl',$doc->document_srl,'cpage','','act','');
@endphp
<article class="xt-entry @if ($featured) xt-feature @endif @if ($doc->isNotice()) xt-notice @endif">

    <div class="xt-caption">
        <span class="xt-reference">{{ $doc->isNotice() ? $lang->notice : sprintf("#%d", $doc->document_srl) }}</span>
        <h2><a href="{{ $href }}">{{ $visibleTitle ? $doc->get('title') : $lang->msg_is_secret }}</a></h2>

        <div class="xt-byline">
            @if (!isset($module_info->display_author) || $module_info->display_author !== 'N')
                <span>{{ $doc->get('nick_name') }}</span>
            @endif
            <time datetime="{{ $doc->getRegdate('Y-m-d') }}">{{ $doc->getRegdate('Y.m.d') }}</time>
            @if ($doc->getCommentCount())
                <a href="{{ $href }}#comment">{{ $lang->comment }} {{ $doc->getCommentCount() }}</a>
            @endif
        </div>
    </div>
</article>
