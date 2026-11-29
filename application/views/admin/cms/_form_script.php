<?php defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * Shared save logic for the Website (CMS) forms.
 * Expects: <form id="form-create">, an error box #cms-form-error, submit buttons [data-cms-save].
 * $back_url : where to go after a successful save
 */
?>
<script type="text/javascript">
$(function () {
    var $form = $('#form-create'), busy = false;
    var backUrl = <?php echo json_encode($back_url); ?>;

    function toast(ok, msg) {
        msg = $('<div>').html(msg || '').text();
        if (ok && typeof show_success === 'function') return show_success(msg);
        if (!ok && typeof show_danger === 'function') return show_danger(msg);
    }
    function showErrors(html, fields) {
        var $box = $('#cms-form-error');
        $box.find('.cf-alert-body').html(html || 'Please check the highlighted fields.');
        $box.prop('hidden', false);
        $.each(fields || [], function (i, name) {
            $form.find('[name="' + name + '"]').closest('.cf-field').addClass('has-error');
        });
        var $first = $form.find('.cf-field.has-error').first();
        ($first.length ? $first : $box)[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    $form.on('input change', '.cf-field.has-error :input', function () { $(this).closest('.cf-field').removeClass('has-error'); });

    // Image preview + file name
    $form.on('change', 'input[type=file][data-preview]', function () {
        var input = this, $img = $($(input).data('preview'));
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) { $img.attr('src', e.target.result).closest('.cf-image').addClass('has-image'); };
            reader.readAsDataURL(input.files[0]);
            $(input).closest('.cf-image').find('.cf-image-name').text(input.files[0].name);
        }
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        if (busy) return false;
        if (window.tinymce) tinymce.triggerSave();
        busy = true;
        $('#cms-form-error').prop('hidden', true);
        $form.find('.cf-field').removeClass('has-error');
        var $btns = $('[data-cms-save]').prop('disabled', true).addClass('is-busy');

        var fd = new FormData($form[0]);
        fd.append(csrf_name, csrf_token);
        $.ajax({ url: $form.attr('action'), type: 'POST', data: fd, processData: false, contentType: false, dataType: 'text' })
            .done(function (txt) {
                var res;
                try { res = JSON.parse(txt); } catch (err) {
                    // PHP notices printed before the JSON shouldn't hide a successful save
                    var m = /\{"flag"[\s\S]*\}\s*$/.exec(txt || '');
                    try { res = JSON.parse(m ? m[0] : ''); } catch (err2) { res = { flag: 0, msg: 'Unexpected server response. Please try again.' }; }
                }
                if (res.flag == 1) {
                    // Show the confirmation on the list page we go back to
                    try { sessionStorage.setItem('cms_flash', $('<div>').html(res.msg || 'Saved.').text()); } catch (err) {}
                    window.location.href = backUrl;
                    return;
                }
                var fields = [];
                try { fields = typeof res.error_fields === 'string' ? JSON.parse(res.error_fields) : (res.error_fields || []); } catch (err) {}
                showErrors(res.msg, fields);
                busy = false; $btns.prop('disabled', false).removeClass('is-busy');
            })
            .fail(function (xhr) {
                showErrors('Could not save (server error HTTP ' + xhr.status + '). Please try again.');
                busy = false; $btns.prop('disabled', false).removeClass('is-busy');
            });
        return false;
    });

    // Rich text editor
    if (window.tinymce && $form.find('textarea.tinymce').length) {
        tinymce.suffix = '.min';
        tinymce.baseURL = base_url + 'themes/admin/plugins/tinymce';
        tinymce.init({
            selector: '#form-create textarea.tinymce',
            theme: 'modern',
            height: <?php echo isset($editor_height) ? (int) $editor_height : 380; ?>,
            menubar: false,
            branding: false,
            plugins: [
                'advlist autolink lists link image charmap preview hr anchor',
                'searchreplace wordcount visualblocks code fullscreen',
                'media table contextmenu paste textcolor colorpicker textpattern imagetools'
            ],
            toolbar1: 'undo redo | styleselect | bold italic underline | forecolor | alignleft aligncenter alignright | bullist numlist outdent indent | link image media table | code fullscreen',
            image_advtab: true,
            setup: function (editor) { editor.on('change', function () { editor.save(); }); }
        });
    }
});
</script>
