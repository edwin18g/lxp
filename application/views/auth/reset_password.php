<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('auth/_reset_style');
$min = !empty($min_len) ? (int) $min_len : 8;
?>
<div class="rp-wrap">
    <div class="rp-card">
        <a href="<?php echo site_url(); ?>" class="rp-logo"><img src="<?php echo base_url('upload/institute/logo.png'); ?>" alt="<?php echo htmlspecialchars($this->settings->site_name); ?>"></a>
        <div class="rp-icon"><i class="fa fa-key"></i></div>
        <h1>Choose a new password</h1>
        <p class="rp-sub">Use at least <?php echo $min; ?> characters. You'll use it the next time you log in.</p>

        <?php if (!empty($error)) { ?>
            <div class="rp-alert" role="alert"><i class="fa fa-exclamation-circle"></i><span><?php echo nl2br(htmlspecialchars(trim($error))); ?></span></div>
        <?php } ?>

        <?php echo form_open('auth/reset_password/' . $code, array('id' => 'rp_form')); ?>
            <?php echo form_input($user_id); ?>
            <?php echo form_hidden($csrf); ?>

            <div class="rp-field">
                <label for="new">New password</label>
                <div class="rp-input">
                    <input type="password" name="new" id="new" minlength="<?php echo $min; ?>" autocomplete="new-password" required autofocus>
                    <button type="button" class="rp-eye" data-for="new" aria-label="Show password"><i class="fa fa-eye"></i></button>
                </div>
                <div class="rp-hint">At least <?php echo $min; ?> characters.</div>
            </div>
            <div class="rp-field">
                <label for="new_confirm">Confirm new password</label>
                <div class="rp-input">
                    <input type="password" name="new_confirm" id="new_confirm" autocomplete="new-password" required>
                    <button type="button" class="rp-eye" data-for="new_confirm" aria-label="Show password"><i class="fa fa-eye"></i></button>
                </div>
                <div class="rp-hint" id="rp_match" hidden style="color:#be123c">Passwords don't match.</div>
            </div>
            <button type="submit" class="rp-btn" id="rp_submit"><i class="fa fa-check"></i> Change password</button>
        <?php echo form_close(); ?>

        <p class="rp-foot"><a href="<?php echo site_url('auth/login'); ?>">Back to login</a></p>
    </div>
</div>
<script>
(function () {
    document.querySelectorAll('.rp-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var i = document.getElementById(btn.getAttribute('data-for')), show = i.type === 'password';
            i.type = show ? 'text' : 'password';
            btn.innerHTML = '<i class="fa fa-eye' + (show ? '-slash' : '') + '"></i>';
        });
    });
    var f = document.getElementById('rp_form'), a = document.getElementById('new'), b = document.getElementById('new_confirm'), m = document.getElementById('rp_match');
    function check() { m.hidden = !b.value || a.value === b.value; }
    a.addEventListener('input', check); b.addEventListener('input', check);
    f.addEventListener('submit', function (e) {
        if (a.value !== b.value) { e.preventDefault(); m.hidden = false; b.focus(); return; }
        var s = document.getElementById('rp_submit'); s.disabled = true; s.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving…';
    });
})();
</script>
