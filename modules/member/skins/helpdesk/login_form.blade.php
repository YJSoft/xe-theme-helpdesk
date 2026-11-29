@load('theme.css')
<section class="xt-helpdesk xt-account-page">
    @include('account-nav')
    <div class="xt-panel">
        <h1>{{ $lang->cmd_login }}</h1>
        @if ($XE_VALIDATOR_MESSAGE)
            <p class="xt-alert" role="alert">{{ $XE_VALIDATOR_MESSAGE }}</p>
        @endif
        <form id="fo_member_login" class="xt-fields" action="{{ getNotEncodedUrl('','act','procMemberLogin') }}" method="post">
            @csrf
            <input type="hidden" name="act" value="procMemberLogin">
            <input type="hidden" name="mid" value="{{ $mid }}">
            <input type="hidden" name="vid" value="{{ $vid }}">
            <input type="hidden" name="ruleset" value="@login">
            <input type="hidden" name="success_return_url" value="{{ $referer_url }}">
            <input type="hidden" name="xe_validator_id" value="modules/member/skins">
            <label>{{ $identifier === 'user_id' ? $lang->user_id : $lang->email_address }}
                <input type="{{ $identifier === 'user_id' ? 'text' : 'email' }}" name="user_id" autocomplete="username" required>
            </label>
            <label>{{ $lang->password }}<input type="password" name="password" autocomplete="current-password" required></label>
            <label class="xt-check"><input type="checkbox" name="keep_signed" value="Y"> {{ $lang->keep_signed }}</label>
            <p class="xt-keep">{{ $lang->about_keep_warning }}</p>
            @if (isset($spamfilter_captcha_actions['procMemberLogin']))
                <div data-xe-captcha-action="procMemberLogin"></div>
            @endif
            <button class="xt-action" type="submit">{{ $lang->cmd_login }}</button>
        </form>
        <nav class="xt-tools" aria-label="계정 도움말"><a href="{{ getNotEncodedUrl('act','dispMemberFindAccount') }}">{{ $lang->cmd_find_member_account }}</a><a href="{{ getNotEncodedUrl('act','dispMemberSignUpForm') }}">{{ $lang->cmd_signup }}</a></nav>
    </div>
</section>
