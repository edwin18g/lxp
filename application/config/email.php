<?php defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Email defaults. The SMTP server/login from Admin → Settings → Email is applied
| at send time by application/libraries/MY_Email.php.
*/
$config['mailtype'] = 'html';
$config['charset']  = 'utf-8';
$config['newline']  = "\r\n";
$config['crlf']     = "\r\n";
$config['wordwrap'] = TRUE;
