@load('theme.css')
<section class="xt-helpdesk xt-account-page">
        <div class="xt-panel xt-legacy board">
        {!! $module_info->header_text !!}
@include('fields-input-password-form.html')
        {!! $module_info->footer_text !!}
    </div>
</section>
