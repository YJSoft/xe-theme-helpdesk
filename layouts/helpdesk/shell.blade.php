@load('theme.css')
@php
    $header = preg_replace('~<!--.*?-->|<(script|style)\b[^>]*>.*?</\1\s*>~is', '', (string) Context::getHtmlHeader());
    $hasViewport = preg_match('~<meta\b[^>]*\sname\s*=\s*["\']?viewport(?=["\'\s/>])~i', $header);
    foreach (Context::getMetaTag() as $meta) {
        if (!$meta['is_http_equiv'] && strcasecmp($meta['name'], 'viewport') === 0) {
            $hasViewport = true;
            break;
        }
    }
    if (!$hasViewport) {
        Context::addMetaTag('viewport', 'width=device-width, initial-scale=1');
    }
    $brand = !empty($layout_info->site_name) ? $layout_info->site_name : 'Helpdesk';
    $links = !empty($GNB->list) ? $GNB->list : array();
@endphp
<div class="xt-helpdesk xt-site">
    <a class="xt-skip" href="#xt-content">본문으로 바로가기</a>
    <header class="xt-mast">
        <div class="xt-mast-inner">
            <a class="xt-brand" href="{{ getNotEncodedUrl('','vid',$vid) }}"><b aria-hidden="true">//</b><span>{{ $brand }}</span></a>
            <nav class="xt-account" aria-label="회원 메뉴">
                @if ($is_logged)
                    <a href="{{ getNotEncodedUrl('','mid',$mid,'vid',$vid,'act','dispCommunicationMessages') }}">{{ $lang->cmd_view_message_box }}</a>
                    <a href="{{ getNotEncodedUrl('','mid',$mid,'vid',$vid,'act','dispMemberInfo') }}">{{ $logged_info->nick_name }}</a>
                    <a href="{{ getNotEncodedUrl('','mid',$mid,'vid',$vid,'act','dispMemberLogout') }}">{{ $lang->cmd_logout }}</a>
                @else
                    <a href="{{ getNotEncodedUrl('','mid',$mid,'vid',$vid,'act','dispMemberLoginForm') }}">{{ $lang->cmd_login }}</a>
                    <a class="xt-join" href="{{ getNotEncodedUrl('','mid',$mid,'vid',$vid,'act','dispMemberSignUpForm') }}">{{ $lang->cmd_signup }}</a>
                @endif
            </nav>
        </div>
        @if ($links)
            <nav class="xt-site-menu" aria-label="사이트 메뉴">
                @foreach ($links as $item)
                    <div class="xt-menu-item">
                        <a href="{{ $item['href'] }}" @if (!empty($item['selected'])) aria-current="true" @endif>{{ $item['text'] }}</a>
                        @if (!empty($item['list']))
                            <details><summary aria-label="{{ $item['text'] }} 하위 메뉴">⌄</summary>
                                <ul>
                                    @foreach ($item['list'] as $child)
                                        <li><a href="{{ $child['href'] }}">{{ $child['text'] }}</a></li>
                                    @endforeach
                                </ul>
                            </details>
                        @endif
                    </div>
                @endforeach
            </nav>
        @endif
    </header>
    <main class="xt-stage" id="xt-content" tabindex="-1">{!! $content !!}</main>
    <footer class="xt-foot"><span>{{ $brand }}</span><a href="#xt-content">맨 위로 ↑</a></footer>
</div>
