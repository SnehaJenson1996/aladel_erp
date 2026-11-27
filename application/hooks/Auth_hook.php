<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Runs before every controller method: blocks browser caching of protected
 * pages, requires a login and ends sessions that have been idle too long.
 */
class Auth_hook
{
    // Reachable without a login ("controller" => methods)
    private $public = array(
        'welcome' => array('index'),
        'login'   => array('index', 'validate_credentials', 'logout'),
    );

    public function check()
    {
        $CI =& get_instance();
        if (is_cli()) {
            return;
        }

        $class  = strtolower($CI->router->class);
        $method = strtolower($CI->router->method);

        // Never let the Back button show a stored copy of a page
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        if (isset($this->public[$class]) && in_array($method, $this->public[$class], true)) {
            return;
        }

        if (!$CI->session->userdata('is_logged_in')) {
            $this->deny($CI, null);
        }

        $last = (int) $CI->session->userdata('last_activity');
        if ($last && time() - $last > (int) $CI->config->item('idle_timeout')) {
            $CI->session->unset_userdata(array('is_logged_in', 'user_id', 'user_name', 'employee_id', 'dashboard_id', 'last_activity'));
            $this->deny($CI, 'Your session expired due to inactivity. Please log in again.');
        }

        $CI->session->set_userdata('last_activity', time());
    }

    private function deny($CI, $message)
    {
        if ($message) {
            $CI->session->set_flashdata('login_error', $message);
        }
        if ($CI->input->is_ajax_request()) {
            set_status_header(401);
            exit;
        }
        redirect('Welcome');
    }
}
