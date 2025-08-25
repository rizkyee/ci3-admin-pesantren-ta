<?php defined('BASEPATH') or exit('No direct script access allowed');

// hellep sidebar active 
if (!function_exists('is_active_menu')) {
    function is_active_menu($uri)
    {
        $CI = &get_instance();

        // Get the current URI
        $current_uri = $CI->uri->uri_string();

        // Check if the current URI starts with the specified URI
        return (strpos($current_uri, $uri) === 0) ? 'active' : '';
    }
}
