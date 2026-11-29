@load('theme.css')
@load('js/communication.js')
<section class="xt-helpdesk xt-account-page">
    @include('account-nav')
    <div class="xt-panel xt-mailbox">
        <h1>{{ $lang->cmd_view_message_box }}</h1>
        <nav class="xt-tabs" aria-label="쪽지함">
            @foreach ($lang->message_box as $key => $label)
                <a href="{{ getNotEncodedUrl('message_type',$key,'message_srl','','page','') }}" @if ($key === $message_type) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        @if ($XE_VALIDATOR_MESSAGE)
            <p class="xt-alert" role="status">{{ $XE_VALIDATOR_MESSAGE }}</p>
        @endif
        @if (!empty($message))
            <article class="xt-letter">
                <h2>{{ $message->title }}</h2><p class="xt-byline">{{ $message->nick_name }} · {{ zdate($message->regdate,'Y.m.d H:i') }}</p>
                <div class="xe_content">{!! $message->content !!}</div>
                <div class="xt-tools">
                    @if ($message->message_type !== 'S' && $message->member_srl != $logged_info->member_srl)
                        <a class="xt-action" href="{{ getNotEncodedUrl('','module','communication','act','dispCommunicationSendMessage','receiver_srl',$message->sender_srl,'message_srl',$message->message_srl) }}" onclick="popopen(this.href);return false">{{ $lang->cmd_reply_message }}</a>
                    @endif
                    @if ($message->message_type === 'R')
                        <button type="button" onclick="doStoreMessage({{ (int)$message->message_srl }})">{{ $lang->cmd_store }}</button>
                    @endif
                    <button type="button" onclick="doDeleteMessage({{ (int)$message->message_srl }})">{{ $lang->cmd_delete }}</button>
                </div>
            </article>
        @endif
        @if (!empty($message_list))
            <form action="{{ getNotEncodedUrl('') }}" method="post" id="fo_message_list">
                @csrf
                <input type="hidden" name="module" value="communication"><input type="hidden" name="act" value="procCommunicationDeleteMessages"><input type="hidden" name="message_type" value="{{ $message_type }}">
                @foreach ($message_list as $letter)
                    <div class="xt-mail">
                        <a href="{{ getNotEncodedUrl('message_srl',$letter->message_srl) }}" class="@if ($letter->readed !== 'Y') xt-unread @endif">{{ $letter->title }}</a>
                        <span>{{ $letter->nick_name }}</span><time>{{ zdate($letter->regdate,'Y.m.d') }}</time>
                        <input type="checkbox" name="message_srl_list[]" value="{{ (int)$letter->message_srl }}" aria-label="{{ $letter->title }} 선택">
                    </div>
                @endforeach
                <button type="submit">{{ $lang->cmd_delete }}</button>
            </form>
        @else
            <p class="xt-empty">이 쪽지함에 쪽지가 없습니다.</p>
        @endif
        @include('pagination')
        <form class="xt-tools" action="{{ getNotEncodedUrl('') }}" method="post">
            @csrf
            <input type="hidden" name="module" value="communication"><input type="hidden" name="act" value="procCommunicationUpdateAllowMessage"><input type="hidden" name="message_type" value="{{ $message_type }}">
            <label>쪽지 수신 <select name="allow_message">
                @foreach ($lang->allow_message_type as $key => $label)
                    <option value="{{ $key }}" @if ($logged_info->allow_message === $key) selected @endif>{{ $label }}</option>
                @endforeach
            </select></label><button type="submit">{{ $lang->cmd_save }}</button>
        </form>
    </div>
</section>
