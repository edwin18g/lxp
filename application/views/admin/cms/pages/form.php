<?php defined('BASEPATH') OR exit('No direct script access allowed');
$list_url = site_url('admin/pages');
$is_edit = !empty($id);
$slug_val = !empty($slug['value']) ? $slug['value'] : '';
?>
<div class="cl-page cf-page">
    <div class="cf-head">
        <a href="<?php echo $list_url; ?>" class="cl-btn cl-btn-icon" title="Back to pages"><i class="material-icons">arrow_back</i></a>
        <div class="cf-head-text">
            <h1><?php echo $is_edit ? 'Edit page' : 'New page'; ?></h1>
            <p><?php echo $is_edit ? htmlspecialchars($title['value']) : 'Write the content, then publish it to your website.'; ?></p>
        </div>
        <div class="cf-head-actions">
            <?php if ($is_edit && $slug_val) { ?>
                <a href="<?php echo site_url('cms/' . $slug_val); ?>" target="_blank" rel="noopener" class="cl-btn"><i class="material-icons">open_in_new</i><span>View page</span></a>
            <?php } ?>
            <button type="submit" form="form-create" class="cl-btn cl-btn-primary" data-cms-save><i class="material-icons">save</i><span>Save page</span></button>
        </div>
    </div>

    <?php echo form_open_multipart(site_url('admin/pages/save'), array('id' => 'form-create', 'class' => 'cf-grid', 'novalidate' => 'novalidate')); ?>
        <?php if ($is_edit) { ?><input type="hidden" name="id" value="<?php echo (int) $id; ?>"><?php } ?>

        <div class="cf-main">
            <div class="cf-alert" id="cms-form-error" hidden>
                <i class="material-icons">error_outline</i><div class="cf-alert-body"></div>
            </div>

            <div class="cf-card">
                <div class="cf-field">
                    <label for="title">Page title <span class="cf-req">*</span></label>
                    <?php echo form_input(array_merge($title, array('placeholder' => 'e.g. About Us', 'autocomplete' => 'off'))); ?>
                    <div class="cf-help">Page address: <code><?php echo site_url('cms/'); ?><span id="cf_slug_preview"><?php echo htmlspecialchars($slug_val ?: 'page-title'); ?></span></code></div>
                </div>
                <div class="cf-field">
                    <label for="content">Content</label>
                    <?php echo form_textarea($content); ?>
                </div>
            </div>

            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">travel_explore</i> Search engine (SEO)</div>
                <div class="cf-field">
                    <label for="meta_title">Meta title</label>
                    <?php echo form_input(array_merge($meta_title, array('placeholder' => 'Shown as the title in Google results'))); ?>
                </div>
                <div class="cf-field">
                    <label for="meta_tags">Keywords</label>
                    <?php echo form_input(array_merge($meta_tags, array('placeholder' => 'Comma separated, e.g. big data, spark, training'))); ?>
                </div>
                <div class="cf-field">
                    <label for="meta_description">Meta description</label>
                    <?php echo form_textarea(array_merge($meta_description, array('rows' => 3, 'placeholder' => 'One or two sentences that describe the page'))); ?>
                </div>
            </div>
        </div>

        <aside class="cf-side">
            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">tune</i> Publish</div>
                <div class="cf-field">
                    <label for="status">Status</label>
                    <?php echo form_dropdown($status['name'], $status['options'], $is_edit ? $status['selected'] : 1, 'id="status" class="form-control ms"'); ?>
                    <div class="cf-help">Only published pages can be opened on the website.</div>
                </div>
                <button type="submit" class="cl-btn cl-btn-primary cf-block" data-cms-save><i class="material-icons">save</i><span>Save page</span></button>
            </div>

            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">image</i> Cover image</div>
                <div class="cf-field">
                    <label class="cf-image<?php echo !empty($c_image) ? ' has-image' : ''; ?>">
                        <img id="c_image" src="<?php echo !empty($c_image) ? base_url('upload/pages/images/' . image_to_thumb($c_image)) : ''; ?>" alt="" onerror="this.removeAttribute('src');this.closest('.cf-image').classList.remove('has-image')">
                        <span class="cf-image-empty"><i class="material-icons">add_photo_alternate</i>Choose an image</span>
                        <span class="cf-image-name"><?php echo !empty($c_image) ? 'Click to replace' : ''; ?></span>
                        <input type="file" name="image" id="image" accept="image/*" data-preview="#c_image">
                    </label>
                    <div class="cf-help">Also used when the page is shared on social media.</div>
                </div>
            </div>
        </aside>
    <?php echo form_close(); ?>
</div>

<?php $this->load->view('admin/cms/_form_script', array('back_url' => $list_url)); ?>
<script type="text/javascript">
$(function () {
    $('#title').on('input', function () {
        var s = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/[\s-]+/g, '-');
        $('#cf_slug_preview').text(s || 'page-title');
    });
});
</script>
