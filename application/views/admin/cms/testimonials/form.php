<?php defined('BASEPATH') OR exit('No direct script access allowed');
$list_url = site_url('admin/testimonials');
$is_edit = !empty($id);
$status_sel = $is_edit ? $status['selected'] : 1;
$img_src = !empty($c_image) ? base_url('upload/testimonials/images/' . $c_image) : '';
?>
<div class="cl-page cf-page">
    <div class="cf-head">
        <a href="<?php echo $list_url; ?>" class="cl-btn cl-btn-icon" title="Back to testimonials"><i class="material-icons">arrow_back</i></a>
        <div class="cf-head-text">
            <h1><?php echo $is_edit ? 'Edit testimonial' : 'New testimonial'; ?></h1>
            <p>A short quote from a learner or client, shown on the homepage.</p>
        </div>
        <div class="cf-head-actions">
            <button type="submit" form="form-create" class="cl-btn cl-btn-primary" data-cms-save><i class="material-icons">save</i><span>Save testimonial</span></button>
        </div>
    </div>

    <?php echo form_open_multipart(site_url('admin/testimonials/save'), array('id' => 'form-create', 'class' => 'cf-grid', 'novalidate' => 'novalidate')); ?>
        <?php if ($is_edit) { ?><input type="hidden" name="id" value="<?php echo (int) $id; ?>"><?php } ?>

        <div class="cf-main">
            <div class="cf-alert" id="cms-form-error" hidden>
                <i class="material-icons">error_outline</i><div class="cf-alert-body"></div>
            </div>

            <div class="cf-card">
                <div class="cf-row">
                    <div class="cf-field">
                        <label for="t_name">Name <span class="cf-req">*</span></label>
                        <?php echo form_input(array_merge($t_name, array('placeholder' => 'e.g. Aruna Kumar'))); ?>
                    </div>
                    <div class="cf-field">
                        <label for="t_type">Role or type <span class="cf-req">*</span></label>
                        <?php echo form_input(array_merge($t_type, array('placeholder' => 'e.g. Student, Data Engineer at Acme'))); ?>
                    </div>
                </div>
                <div class="cf-field">
                    <label for="t_feedback">Feedback <span class="cf-req">*</span></label>
                    <?php echo form_textarea(array_merge($t_feedback, array('rows' => 6, 'maxlength' => 256, 'placeholder' => 'What did they say about the course or the team?'))); ?>
                    <div class="cf-help"><span id="cf_fb_count">0</span> / 256 characters</div>
                </div>
            </div>
        </div>

        <aside class="cf-side">
            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">tune</i> Publish</div>
                <div class="cf-field">
                    <label for="status">Status</label>
                    <?php echo form_dropdown('status', $status['options'], $status_sel, 'id="status" class="form-control ms"'); ?>
                </div>
                <button type="submit" class="cl-btn cl-btn-primary cf-block" data-cms-save><i class="material-icons">save</i><span>Save testimonial</span></button>
            </div>

            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">account_circle</i> Photo</div>
                <div class="cf-field">
                    <label class="cf-image is-round<?php echo $img_src ? ' has-image' : ''; ?>">
                        <img id="c_image" src="<?php echo $img_src; ?>" alt="" onerror="this.removeAttribute('src');this.closest('.cf-image').classList.remove('has-image')">
                        <span class="cf-image-empty"><i class="material-icons">add_a_photo</i>Add a photo</span>
                        <span class="cf-image-name"><?php echo $img_src ? 'Click to replace' : ''; ?></span>
                        <input type="file" name="image" id="image" accept="image/*" data-preview="#c_image">
                    </label>
                    <div class="cf-help">Optional. A square photo works best.</div>
                </div>
            </div>
        </aside>
    <?php echo form_close(); ?>
</div>

<?php $this->load->view('admin/cms/_form_script', array('back_url' => $list_url)); ?>
<script type="text/javascript">
$(function () {
    var $fb = $('#t_feedback');
    function count() { $('#cf_fb_count').text($fb.val().length); }
    $fb.on('input', count); count();
});
</script>
