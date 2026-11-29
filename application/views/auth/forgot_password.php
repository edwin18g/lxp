<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('auth/_reset_style');
$field_error = form_error('identity') ? strip_tags(form_error('identity')) : '';
$error_msg = !empty($error) ? strip_tags($error) : $field_error;
?>
<div class="rp-wrap">
    <div class="rp-card">
        <a href="<?php echo site_url(); ?>" class="rp-logo"><img src="<?php echo base_url('upload/institute/logo.png'); ?>" alt="<?php echo htmlspecialchars($this->settings->site_name); ?>"></a>

        <?php if (!empty($sent_to)) { ?>
            <div class="rp-icon is-ok"><i class="fa fa-envelope-open-o"></i></div>
            <h1>Check your email</h1>
            <p class="rp-sub">We sent a password reset link to<br><strong><?php echo htmlspecialchars($sent_to); ?></strong><br>Open it to choose a new password. If you don't see it in a few minutes, check your spam folder.</p>
            <a href="<?php echo site_url('auth/login'); ?>" class="rp-btn"><i class="fa fa-sign-in"></i> Back to login</a>
            <a href="<?php echo site_url('auth/forgot_password'); ?>" class="rp-btn is-ghost">Use a different email</a>
        <?php } else { ?>
            <div class="rp-icon"><i class="fa fa-lock"></i></div>
            <h1>Forgot your password?</h1>
            <p class="rp-sub">Enter the email you signed up with and we'll send you a link to reset it.</p>

            <?php if ($error_msg) { ?>
                <div class="rp-alert" role="alert"><i class="fa fa-exclamation-circle"></i><span><?php echo htmlspecialchars($error_msg); ?></span></div>
            <?php } ?>

            <?php echo form_open('auth/forgot_password', array('id' => 'rp_form', 'novalidate' => 'novalidate')); ?>
                <div class="rp-field">
                    <label for="identity">Email address</label>
                    <div class="rp-input">
                        <input type="email" name="identity" id="identity" value="<?php echo htmlspecialchars(set_value('identity')); ?>" placeholder="you@example.com" autocomplete="email" required autofocus>
                    </div>
                </div>
                <button type="submit" class="rp-btn" id="rp_submit"><i class="fa fa-paper-plane"></i> Send reset link</button>
            <?php echo form_close(); ?>

            <p class="rp-foot">Remembered it? <a href="<?php echo site_url('auth/login'); ?>">Back to login</a></p>
        <?php } ?>
    </div>
</div>
<script>
(function () {
    var f = document.getElementById('rp_form');
    if (!f) return;
    f.addEventListener('submit', function () {
        var b = document.getElementById('rp_submit');
        b.disabled = true; b.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending…';
    });
})();
</script>
