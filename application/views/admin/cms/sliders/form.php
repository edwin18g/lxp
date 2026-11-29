<?php defined('BASEPATH') OR exit('No direct script access allowed');
$list_url = site_url('admin/sliders');
$is_edit = !empty($id);
$status_sel = $is_edit ? $status['selected'] : 1;
$img_src = !empty($c_image) ? base_url('upload/sliders/images/' . $c_image) : '';
?>
<div class="cl-page cf-page">
    <div class="cf-head">
        <a href="<?php echo $list_url; ?>" class="cl-btn cl-btn-icon" title="Back to sliders"><i class="material-icons">arrow_back</i></a>
        <div class="cf-head-text">
            <h1><?php echo $is_edit ? 'Edit slide' : 'New slide'; ?></h1>
            <p>Homepage banner: a large image with a headline, short text and an optional button.</p>
        </div>
        <div class="cf-head-actions">
            <button type="submit" form="form-create" class="cl-btn cl-btn-primary" data-cms-save><i class="material-icons">save</i><span>Save slide</span></button>
        </div>
    </div>

    <?php echo form_open_multipart(site_url('admin/sliders/save'), array('id' => 'form-create', 'class' => 'cf-grid', 'novalidate' => 'novalidate')); ?>
        <?php if ($is_edit) { ?><input type="hidden" name="id" value="<?php echo (int) $id; ?>"><?php } ?>

        <div class="cf-main">
            <div class="cf-alert" id="cms-form-error" hidden>
                <i class="material-icons">error_outline</i><div class="cf-alert-body"></div>
            </div>

            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">image</i> Slide image <span class="cf-req">*</span></div>
                <div class="cf-field">
                    <label class="cf-image is-wide<?php echo $img_src ? ' has-image' : ''; ?>">
                        <img id="c_image" src="<?php echo $img_src; ?>" alt="" onerror="this.removeAttribute('src');this.closest('.cf-image').classList.remove('has-image')">
                        <span class="cf-image-empty"><i class="material-icons">add_photo_alternate</i>Choose a wide image</span>
                        <span class="cf-image-name"><?php echo $img_src ? 'Click to replace' : ''; ?></span>
                        <input type="file" name="image" id="image" accept="image/*" data-preview="#c_image">
                    </label>
                    <div class="cf-help">Recommended 1920 × 600 px (JPG or PNG). Text is placed over the image, so darker images read best.</div>
                </div>
            </div>

            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">title</i> Text</div>
                <div class="cf-field">
                    <label for="title">Headline <span class="cf-req">*</span></label>
                    <?php echo form_input(array_merge($title, array('placeholder' => 'e.g. Become a Big Data engineer'))); ?>
                </div>
                <div class="cf-field">
                    <label for="subtitle">Subtitle <span class="cf-req">*</span></label>
                    <?php echo form_input(array_merge($subtitle, array('placeholder' => 'One short sentence under the headline'))); ?>
                </div>
                <div class="cf-row">
                    <div class="cf-field">
                        <label for="button_text">Button text</label>
                        <?php echo form_input(array_merge($button_text, array('placeholder' => 'e.g. Explore courses'))); ?>
                    </div>
                    <div class="cf-field">
                        <label for="button_link">Button link</label>
                        <?php echo form_input(array_merge($button_link, array('placeholder' => 'https://… or /courses'))); ?>
                    </div>
                </div>
                <div class="cf-help">Leave the button text empty to hide the button.</div>
            </div>
        </div>

        <aside class="cf-side">
            <div class="cf-card">
                <div class="cf-card-title"><i class="material-icons">tune</i> Publish</div>
                <div class="cf-field">
                    <label for="status">Status</label>
                    <?php echo form_dropdown('status', $status['options'], $status_sel, 'id="status" class="form-control ms"'); ?>
                </div>
                <div class="cf-field">
                    <label for="order_index">Display order</label>
                    <?php echo form_input(array_merge($order_index, array('type' => 'number', 'min' => 0, 'step' => 1, 'value' => (isset($order_index['value']) && $order_index['value'] !== '' ? $order_index['value'] : 0)))); ?>
                    <div class="cf-help">Lower numbers show first.</div>
                </div>
                <button type="submit" class="cl-btn cl-btn-primary cf-block" data-cms-save><i class="material-icons">save</i><span>Save slide</span></button>
            </div>
        </aside>
    <?php echo form_close(); ?>
</div>

<?php $this->load->view('admin/cms/_form_script', array('back_url' => $list_url)); ?>
