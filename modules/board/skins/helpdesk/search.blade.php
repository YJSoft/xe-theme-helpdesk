@if (!empty($search_option) && !empty($grant->list))
<form class="xt-search " action="{{ getNotEncodedUrl('') }}" method="get" role="search">
    <input type="hidden" name="mid" value="{{ $mid }}">
    @if ($vid)
        <input type="hidden" name="vid" value="{{ $vid }}">
    @endif
    @if ($category)
        <input type="hidden" name="category" value="{{ $category }}">
    @endif
    <select name="search_target" aria-label="검색 대상">
        @foreach ($search_option as $key => $label)
            <option value="{{ $key }}" @if ($key === $search_target) selected @endif>{{ $label }}</option>
        @endforeach
    </select>
    <input type="search" name="search_keyword" aria-label="{{ $lang->cmd_search }}" placeholder="게시글 검색" value="{{ $search_keyword }}">
    <button type="submit">{{ $lang->cmd_search }}</button>
</form>
@endif
@if ($search_keyword)
    <p class="xt-filter">{{ $search_keyword }} <a href="{{ getNotEncodedUrl('search_keyword','','search_target','','page','') }}">검색 해제 ×</a></p>
@endif
