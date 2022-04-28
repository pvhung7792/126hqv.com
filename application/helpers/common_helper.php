<?php 
if (!function_exists('get_settings')) {
    function get_setting($name = '')
    {
        $CI    = &get_instance();
        $CI->load->database();

        $CI->db->where('name', $name);
        $result = $CI->db->get('settings')->row()->value;
        return $result;
    }
}