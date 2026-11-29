<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Settings Controller
 *
 * This class handles settings module functionality
 *
 * @package     classiebit
 * @author      prodpk
 */

class Settings extends Admin_Controller
{

    /**
     * Constructor
     */
    function __construct()
    {
        parent::__construct();

        /* Page Title */
        $this->set_title(lang('menu_settings'));
    }


    /**
     * Settings Editor
     */
    function index()
    {
        // get settings
        $settings = $this->settings_model->get_settings();
        $settings_2 = array();

        // form validations
        $this->form_validation->set_error_delimiters($this->config->item('error_delimeter_left'), $this->config->item('error_delimeter_right'));
        foreach ($settings as $key => $setting) {
            $settings_2[$setting['setting_type']][$key] = $setting;

            if ($setting['validation']) {
                if ($setting['translate']) {
                    // setup a validation for each translation
                    foreach ($this->session->languages as $language_key => $language_name) {
                        $this->form_validation->set_rules($setting['name'] . "[" . $language_key . "]", $setting['label'] . " [" . $language_name . "]", $setting['validation']);
                    }
                } else {
                    // single validation
                    if (isset($_POST['' . $setting['name'] . ''])) // set validation seperately for each tab
                        $this->form_validation->set_rules($setting['name'], $setting['label'], $setting['validation']);
                }
            }
        }

        if ($this->form_validation->run() == TRUE) {
            if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'settings', 'p_edit')) {
                $this->session->set_flashdata('error', sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit')));
                redirect(site_url('admin/settings'));
            }

            $user = $this->session->userdata('logged_in');

            if (!empty($_FILES['institute_logo']['name'])) // if institute logo
            {
                $file_image = array('folder' => 'institute', 'input_file' => 'institute_logo', 'filename' => 'logo', 'format' => 'png|PNG');

                $filename_image = $this->file_uploads->upload_file_custom($file_image);

                // through image upload error
                if (!empty($filename_image['error']))
                    $this->session->set_flashdata('error', $filename_image['error']);
            }

            if (!empty($_FILES['banner_image_1']['name'])) // if banner_image_1
            {
                $file_image = array('folder' => 'home', 'input_file' => 'banner_image_1', 'filename' => 'banner_image_1', 'format' => 'jpg|JPG');

                $filename_image = $this->file_uploads->upload_file_custom($file_image);

                // through image upload error
                if (!empty($filename_image['error']))
                    $this->session->set_flashdata('error', $filename_image['error']);
            }

            if (!empty($_FILES['banner_image_2']['name'])) // if banner_image_2
            {
                $file_image = array('folder' => 'home', 'input_file' => 'banner_image_2', 'filename' => 'banner_image_2', 'format' => 'jpg|JPG');

                $filename_image = $this->file_uploads->upload_file_custom($file_image);

                // through image upload error
                if (!empty($filename_image['error']))
                    $this->session->set_flashdata('error', $filename_image['error']);
            }

            if (!empty($_FILES['banner_image_3']['name'])) // if banner_image_3
            {
                $file_image = array('folder' => 'home', 'input_file' => 'banner_image_3', 'filename' => 'banner_image_3', 'format' => 'jpg|JPG');

                $filename_image = $this->file_uploads->upload_file_custom($file_image);

                // through image upload error
                if (!empty($filename_image['error']))
                    $this->session->set_flashdata('error', $filename_image['error']);
            }

            if (!empty($_FILES['banner_image_4']['name'])) // if banner_image_4
            {
                $file_image = array('folder' => 'home', 'input_file' => 'banner_image_4', 'filename' => 'banner_image_4', 'format' => 'jpg|JPG');

                $filename_image = $this->file_uploads->upload_file_custom($file_image);

                // through image upload error
                if (!empty($filename_image['error']))
                    $this->session->set_flashdata('error', $filename_image['error']);
            }

            if (!empty($_FILES['banner_image_5']['name'])) // if banner_image_5
            {
                $file_image = array('folder' => 'home', 'input_file' => 'banner_image_5', 'filename' => 'banner_image_5', 'format' => 'jpg|JPG');

                $filename_image = $this->file_uploads->upload_file_custom($file_image);

                // through image upload error
                if (!empty($filename_image['error']))
                    $this->session->set_flashdata('error', $filename_image['error']);
            }

            if (!empty($_FILES['promo_modal_image']['name'])) // if promo_modal_image
            {
                $file_image = array('folder' => 'home', 'input_file' => 'promo_modal_image', 'filename' => 'promo_modal_image', 'format' => 'jpg|JPG|png|PNG');

                $filename_image = $this->file_uploads->upload_file_custom($file_image);

                // through image upload error
                if (!empty($filename_image['error']))
                    $this->session->set_flashdata('error', $filename_image['error']);
            }

            // save the settings
            $saved = $this->settings_model->save_settings($this->input->post(), $user['id']);

            if ($saved) {
                $this->session->set_flashdata('message', lang('admin settings msg save_success'));

                // reload the new settings
                $settings = $this->settings_model->get_settings();
                foreach ($settings as $setting) {
                    $this->settings->{$setting['name']} = @unserialize($setting['value']);
                }
            } else {
                $this->session->set_flashdata('error', lang('admin settings error save_failed'));
            }

            // reload the page
            redirect('admin/settings');
        }

        /* Initialize assets */
        $this
            ->add_plugin_theme(array(
                "tinymce/tinymce.js",
            ), 'admin')
            ->add_js_theme("pages/settings/form_i18n.js", TRUE);
        $data = $this->includes;

        // set content data
        $data['settings'] = $settings_2;
        $data['cancel_url'] = "/admin";

        // load views
        $content['content'] = $this->load->view('admin/system/settings/form', $data, TRUE);
        $this->load->view($this->template, $content);
    }


    /**
     * Send a test email with the saved SMTP settings (Settings → Email)
     */
    public function test_email()
    {
        $this->output->set_content_type('application/json');
        $out = function ($ok, $msg, $detail = '') {
            echo json_encode(array('ok' => $ok, 'msg' => $msg, 'detail' => $detail));
            exit;
        };

        if (!$this->acl->get_method_permission($_SESSION['groups_id'], 'settings', 'p_edit'))
            $out(FALSE, sprintf(lang('manage_acl_permission_no'), lang('manage_acl_edit')));

        $to = trim((string) $this->input->post('to'));
        if (!filter_var($to, FILTER_VALIDATE_EMAIL))
            $out(FALSE, 'Enter a valid email address to send the test to.');

        $s = $this->settings;
        if (empty($s->smtp_server) || empty($s->smtp_username) || empty($s->smtp_password) || empty($s->smtp_port))
            $out(FALSE, 'SMTP server, port, username and password are required. Fill them in and save first.');

        $this->load->library('email');
        $this->email->clear(TRUE);
        $from = !empty($s->sender_email) ? $s->sender_email : $s->smtp_username;
        $this->email->from($from, !empty($s->sender_name) ? $s->sender_name : $s->site_name);
        $this->email->to($to);
        $this->email->subject($s->site_name . ' - test email');
        $this->email->message('<p>This is a test email from <strong>' . htmlspecialchars($s->site_name) . '</strong>.</p><p>Your email settings work: forgot password emails and notifications will be delivered.</p><p style="color:#64748b;font-size:12px">Sent ' . date('d M Y, g:i A') . ' via ' . htmlspecialchars($s->smtp_server) . '</p>');

        if ($this->email->send())
            $out(TRUE, 'Test email sent to ' . $to . '. Check the inbox (and the spam folder).');

        // Explain the most common Gmail problems in plain words
        $err = $this->email->last_error;
        $hint = 'Sending failed. Check the SMTP server, port, username and password.';
        if (stripos($err, '535') !== FALSE || stripos($err, 'BadCredentials') !== FALSE || stripos($err, 'Username and Password not accepted') !== FALSE)
            $hint = 'The SMTP server rejected the username or password. For Gmail, the username must be the full Gmail address and the password must be a 16-character Google App Password (not the normal Gmail password).';
        elseif (stripos($err, 'Unable to connect') !== FALSE || stripos($err, 'fsockopen') !== FALSE || stripos($err, 'timed out') !== FALSE)
            $hint = 'Could not connect to the SMTP server. Check the server name and use port 587 (or 465). Port 25 is blocked by most hosts.';
        elseif (stripos($err, '530') !== FALSE || stripos($err, 'STARTTLS') !== FALSE)
            $hint = 'The server requires an encrypted connection. Use port 587 (TLS) or 465 (SSL).';

        // Show the server's reply lines, not the message body
        $lines = array_filter(array_map('trim', preg_split('/\R/', $err)), function ($l) {
            return $l !== '' && preg_match('/^(\d{3}[ -]|Unable|Failed|The following SMTP|fsockopen|hello:|from:|to:)/i', $l);
        });
        $errors = array_values(array_filter($lines, function ($l) { return preg_match('/^[45]\d\d|^(Unable|Failed|fsockopen)/i', $l); }));
        $out(FALSE, $hint, implode("\n", array_slice($errors ? $errors : array_values($lines), 0, 6)));
    }
}

/* Settings controller ends */