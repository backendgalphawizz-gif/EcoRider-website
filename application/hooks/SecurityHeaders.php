<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SecurityHeaders {
    public function setHeaders() {
        $CI =& get_instance();

        $CI->output->set_header("X-Frame-Options: SAMEORIGIN");
        $CI->output->set_header("X-Content-Type-Options: nosniff");
        $CI->output->set_header("X-XSS-Protection: 1; mode=block");
        $CI->output->set_header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
        $CI->output->set_header("Referrer-Policy: strict-origin-when-cross-origin");
        $CI->output->set_header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
        $CI->output->set_header("Content-Security-Policy: default-src 'self';");
    }
}