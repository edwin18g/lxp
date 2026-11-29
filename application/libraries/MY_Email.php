<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Email library extension
 *
 * The email library is autoloaded before the site settings are read, so the SMTP details
 * from Admin → Settings → Email are applied right before each send. Every email on the
 * site (forgot password, account emails, notifications, contact form) uses them.
 *
 * Gmail: server smtp.gmail.com, port 587, username = full Gmail address,
 * password = a 16-character Google App Password.
 */
class MY_Email extends CI_Email
{
    /** Set to FALSE to skip the site SMTP settings for one send (e.g. a custom config) */
    public $use_site_smtp = TRUE;

    /** Last error text from a failed send (plain text), for logging or showing to an admin */
    public $last_error = '';

    public function send($auto_clear = TRUE)
    {
        if ($this->use_site_smtp)
            $this->apply_site_smtp();

        $ok = parent::send(FALSE);
        $this->last_error = $ok ? '' : trim(strip_tags($this->print_debugger(array('headers'))));
        if (!$ok)
            log_message('error', 'Email send failed: ' . substr(preg_replace('/\s+/', ' ', $this->last_error), 0, 1000));

        if ($auto_clear)
            $this->clear();

        return $ok;
    }

    /**
     * Copy the SMTP settings onto this mailer without clearing the message being built.
     * Returns TRUE when SMTP settings are configured.
     */
    public function apply_site_smtp()
    {
        $CI =& get_instance();
        $s = (isset($CI->settings) && is_object($CI->settings)) ? $CI->settings : NULL;
        if (!$s)
            return FALSE;

        if (!empty($s->email_type) && in_array($s->email_type, array('html', 'text'), TRUE))
            $this->mailtype = $s->email_type;

        if (empty($s->smtp_server) || empty($s->smtp_username) || empty($s->smtp_password) || empty($s->smtp_port))
            return FALSE;

        $port = (int) $s->smtp_port;
        // Port 25 is blocked by most hosts, and Gmail needs encryption: use 587 instead
        if ($port === 25 && stripos($s->smtp_server, 'gmail') !== FALSE)
            $port = 587;

        $this->protocol = 'smtp';
        $this->smtp_host = trim($s->smtp_server);
        $this->smtp_port = $port;
        $this->smtp_user = trim($s->smtp_username);
        $this->smtp_pass = str_replace(' ', '', (string) $s->smtp_password); // Google shows app passwords with spaces
        $this->smtp_crypto = $port === 465 ? 'ssl' : ($port === 587 ? 'tls' : '');
        $this->smtp_timeout = 15;
        $this->set_newline("\r\n");
        $this->set_crlf("\r\n");
        $this->_smtp_auth = TRUE;

        return TRUE;
    }
}
