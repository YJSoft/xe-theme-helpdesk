@if (!empty($category_list) && $module_info->use_category === 'Y')
<nav class="xt-categories" aria-label="{{ $lang->category }}">
    <a href="{{ getNotEncodedUrl('category','','document_srl','','page','') }}" @if (!$category) aria-current="page" @endif>{{ $lang->total }}</a>
    @foreach ($category_list as $item)
        <a href="{{ getNotEncodedUrl('category',$item->category_srl,'document_srl','','page','') }}" @if ($category == $item->category_srl) aria-current="page" @endif>
            @if (!empty($item->depth)) <span aria-hidden="true">↳</span> @endif
            {{ $item->title }}
        </a>
    @endforeach
</nav>
@endif
