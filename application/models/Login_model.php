<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function validate_user()
    {
        $credentials = array(
            'phone' => html_escape($this->input->post('phone')),
            'password' => sha1(html_escape($this->input->post('password')))
        );
        $user = $this->db->get_where('users', $credentials);
        if($user->num_rows() > 0) {
            return $user->row_array();
        }else{
            return false;
        }
    }
}