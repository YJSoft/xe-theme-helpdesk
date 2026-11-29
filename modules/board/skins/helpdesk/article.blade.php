<a class="xt-return" href="{{ getNotEncodedUrl('document_srl','','act','','cpage','') }}">← {{ $lang->cmd_list }}</a>
<article class="xt-article">
    @php
        $allowed = $oDocument->isAccessible(true);
    @endphp
    <header>
        @if ($oDocument->isNotice())
            <small class="xt-label">{{ $lang->notice }}</small>
        @endif
        <h1>{{ $allowed ? $oDocument->get('title') : $lang->msg_is_secret }}</h1>
        <p class="xt-byline">
            @if (!isset($module_info->display_author) || $module_info->display_author !== 'N')
                <a href="#popup_menu_area" class="member_{{ (int)$oDocument->get('member_srl') }}">{{ $oDocument->get('nick_name') }}</a>
            @endif
            <time>{{ $oDocument->getRegdate('Y.m.d H:i') }}</time>
        </p>
    </header>
    @if ($allowed)
        @if ($oDocument->isExtraVarsExists())
            <dl class="xt-details">
                @foreach ($oDocument->getExtraVars() as $field)
                    <dt>{{ $field->name }}</dt><dd>{!! $field->getValueHTML() !!}</dd>
                @endforeach
            </dl>
        @endif
        <div class="xt-prose">{!! $oDocument->getContent(false) !!}</div>
        @if ($oDocument->hasUploadedFiles())
            <details class="xt-files"><summary>{{ $lang->uploaded_file }} ({{ $oDocument->get('uploaded_count') }})</summary>
                <ul>
                    @foreach ($oDocument->getUploadedFiles() as $file)
                        <li><a href="{{ html_entity_decode($file->download_url, ENT_QUOTES, 'UTF-8') }}">{{ $file->source_filename }}</a></li>
                    @endforeach
                </ul>
            </details>
        @endif
    @else
        @if ($oDocument->isSecret())
            @include('password-fields.html')
        @endif
    @endif
    <nav class="xt-tools" aria-label="게시글 작업">
        @if ($oDocument->isEditable())
            <a href="{{ getNotEncodedUrl('act','dispBoardWrite','document_srl',$oDocument->document_srl) }}">{{ $lang->cmd_modify }}</a>
            <a href="{{ getNotEncodedUrl('act','dispBoardDelete','document_srl',$oDocument->document_srl) }}">{{ $lang->cmd_delete }}</a>
        @endif
        @if ($allowed && $is_logged)
            <a href="#popup_menu_area" class="document_{{ (int)$oDocument->document_srl }}">{{ $lang->cmd_document_do }}</a>
        @endif
    </nav>
</article>
@if ($allowed)
    @include('discussion.html')
@endif
<a class="xt-return" href="{{ getNotEncodedUrl('document_srl','','act','','cpage','') }}">← {{ $lang->cmd_list }}</a>
