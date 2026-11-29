@load('theme.css')
<section class="xt-helpdesk xt-account-page">
    @include('account-nav')
    <div class="xt-panel xt-legacy">
        <h1>{{ $lang->member_info }}</h1>
        @if ($XE_VALIDATOR_MESSAGE)
            <p class="xt-alert" role="status">{{ $XE_VALIDATOR_MESSAGE }}</p>
        @endif
        <dl class="xt-details">
            @foreach ((array)$displayDatas as $item)
                <dt>{{ $item->title }}</dt><dd>{!! $item->value !!}</dd>
            @endforeach
            <dt>{{ $lang->member_group }}</dt><dd>{{ implode(', ', (array)$memberInfo['group_list']) }}</dd>
            <dt>{{ $lang->signup_date }}</dt><dd>{{ zdate($memberInfo['regdate'],'Y.m.d') }}</dd>
            @if ($is_logged && ($memberInfo['member_srl'] == $logged_info->member_srl || $logged_info->is_admin === 'Y'))
                <dt>{{ $lang->last_login }}</dt><dd>{{ zdate($memberInfo['last_login'],'Y.m.d') }}</dd>
            @endif
        </dl>
        @if ($is_logged && $memberInfo['member_srl'] == $logged_info->member_srl)
            <nav class="xt-tools" aria-label="계정 설정">
                @if ($member_config->identifier === 'email_address')
                    <a href="{{ getNotEncodedUrl('act','dispMemberModifyEmailAddress') }}">{{ $lang->cmd_modify_member_email_address }}</a>
                @endif
                <a href="{{ getNotEncodedUrl('act','dispMemberModifyInfo','member_srl','') }}">{{ $lang->cmd_modify_member_info }}</a>
                <a href="{{ getNotEncodedUrl('act','dispMemberModifyPassword','member_srl','') }}">{{ $lang->cmd_modify_member_password }}</a>
                <a href="{{ getNotEncodedUrl('act','dispMemberLeave','member_srl','') }}">{{ $lang->cmd_leave }}</a>
            </nav>
        @endif
    </div>
</section>
