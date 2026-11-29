@if (isset($page_navigation) && $page_navigation->last_page > 1)
<nav class="xt-pager" aria-label="페이지">
    <a href="{{ getNotEncodedUrl('page',1,'document_srl','','message_srl','') }}">{{ $lang->first_page }}</a>
    @while ($p = $page_navigation->getNextPage())
        <a href="{{ getNotEncodedUrl('page',$p,'document_srl','','message_srl','') }}" @if ($p == $page) aria-current="page" @endif>{{ $p }}</a>
    @endwhile
    <a href="{{ getNotEncodedUrl('page',$page_navigation->last_page,'document_srl','','message_srl','') }}">{{ $lang->last_page }}</a>
</nav>
@endif
