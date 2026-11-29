<div style="max-width:36em;margin:auto;padding:24px;color:#262723;font:16px/1.7 sans-serif">
    <h1 style="font-size:22px">{{ $lang->msg_find_account_info }}</h1>
    <p>{{ $lang->site }} <a href="{{ Context::getDefaultUrl() }}">{{ Context::getDefaultUrl() }}</a></p>
    <dl>
        @foreach ((array)$memberInfo as $field => $value)
            @if (is_scalar($value) && (string)$value !== '')
                <dt>{{ $field }}</dt><dd>{{ $value }}</dd>
            @endif
        @endforeach
    </dl>
    <p>{{ $lang->password }} <strong>{{ $auth_args->new_password }}</strong></p>
    <p>{{ $lang->msg_find_account_comment }}</p>
    <p><a href="{{ $find_url }}">{{ $find_url }}</a></p>
</div>
