<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Library Make Mail
 *
 * This class handles mail related functionality
 *
 * @package     DA
 * @author      DK
**/

class Make_mail {
	
	public function send($recipient = NULL, $subject = NULL, $message = NULL, $attached_file = NULL)
	{
		$CI =& get_instance();
		$CI->load->library('email');

		// No SMTP configured in Admin → Settings → Email: nothing to send with
		if (empty($CI->settings->smtp_server) || empty($CI->settings->smtp_username) || empty($CI->settings->smtp_password) || empty($CI->settings->smtp_port))
			return FALSE;

		$CI->email->clear(TRUE);
		$CI->email->from(!empty($CI->settings->sender_email) ? $CI->settings->sender_email : $CI->settings->smtp_username,
			!empty($CI->settings->sender_name) ? $CI->settings->sender_name : $CI->settings->site_name);
		$CI->email->to($recipient);
		$CI->email->subject($subject);
		$CI->email->message($message);

		if (isset($attached_file))
			$CI->email->attach($attached_file);

		return $CI->email->send();
	}
}

/*End Make Mail*/