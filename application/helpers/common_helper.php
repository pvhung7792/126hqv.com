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

if(!function_exists('format_price')){
    function format_price($priceFloat) {
        $symbol = 'đ';
        $symbol_thousand = '.';
        $decimal_place = 0;
        $price = number_format($priceFloat, $decimal_place, '', $symbol_thousand);
        return $price.$symbol;
    }
}

if(!function_exists('dd')){
    function dd($value) {
        echo "<pre>";
        print_r($value);
        die;
    }
}