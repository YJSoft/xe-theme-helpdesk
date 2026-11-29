@if ($is_logged && !empty($logged_info->menu_list) && (!$member_srl || $member_srl == $logged_info->member_srl))
<nav class="xt-account-nav" aria-label="회원 서비스">
    @foreach ($logged_info->menu_list as $action => $label)
        <a href="{{ getNotEncodedUrl('','mid',$mid,'vid',$vid,'act',$action) }}" @if ($action === $act) aria-current="page" @endif>{{ Context::getLang($label) }}</a>
    @endforeach
</nav>
@endif
