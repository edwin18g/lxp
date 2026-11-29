<?php defined('BASEPATH') OR exit('No direct script access allowed');
$list_url = site_url('admin/faqs');
$is_edit = !empty($id);
?>
<div class="cl-page cf-page">
    <div class="cf-head">
        <a href="<?php echo $list_url; ?>" class="cl-btn cl-btn-icon" title="Back to FAQs"><i class="material-icons">arrow_back</i></a>
        <div class="cf-head-text">
            <h1><?php echo $is_edit ? 'Edit question' : 'New question'; ?></h1>
            <p>Shown on the website’s FAQ page.</p>
        </div>
        <div class="cf-head-actions">
            <a href="<?php echo site_url('cms/faq'); ?>" target="_blank" rel="noopener" class="cl-btn"><i class="material-icons">open_in_new</i><span>View FAQ page</span></a>
            <button type="submit" form="form-create" class="cl-btn cl-btn-primary" data-cms-save><i class="material-icons">save</i><span>Save question</span></button>
        </div>
    </div>

    <?php echo form_open(site_url('admin/faqs/save'), array('id' => 'form-create', 'class' => 'cf-grid', 'novalidate' => 'novalidate')); ?>
        <?php if ($is_edit) { ?><input type="hidden" name="id" value="<?php echo (int) $id; ?>"><?php } ?>

        <div class="cf-main">
            <div class="cf-alert" id="cms-form-error" hidden>
                <i class="material-icons">error_outline</i><div class="cf-alert-body"></div>
            </div>

            <div class="cf-card">
                <div class="cf-field">
                    <label for="question">Question <span class="cf-req">*</span></label>
                    <?php echo form_input(array_merge($question, array('placeholder' => 'e.g. Do I get a certificate after the course?', 'maxlength' => 256))); ?>
                </div>
                <div class="cf-field">
                    <label for="answer">Answer <span class="cf-req">*</span></label>
                    <?php echo form_textarea($answer); ?>
                </div>
            </div>
        </div>

        <aside class="cf-side">
            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">tune</i> Publish</div>
                <div class="cf-field">
                    <label for="status">Status</label>
                    <?php echo form_dropdown('status', $status['options'], $status['selected'], 'id="status" class="form-control ms"'); ?>
                    <div class="cf-help">Only active questions are shown on the website.</div>
                </div>
                <button type="submit" class="cl-btn cl-btn-primary cf-block" data-cms-save><i class="material-icons">save</i><span>Save question</span></button>
            </div>
        </aside>
    <?php echo form_close(); ?>
</div>

<?php $this->load->view('admin/cms/_form_script', array('back_url' => $list_url, 'editor_height' => 320)); ?>
