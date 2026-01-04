<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }
    
    function get_my_invoice()
    {
        $room_id = $this->session->userdata('room_id');
        $contract_id = $this->get_user_contract()->row('id');
        $this->db->where('room_id', $room_id)->where('contract_id', $contract_id)->order_by('year DESC')->order_by('month DESC');
        return $this->db->get('invoices');
    }

    function this_month_invoice()
    {
        $this_month = date("m");
        $this_year = date("Y");
        $room_id = $this->session->userdata('room_id');
        $contract_id = $this->get_user_contract()->row('id');
        $this->db->where('room_id', $room_id)->where('contract_id', $contract_id);
        $this->db->where('month', $this_month)->where('year', $this_year);
        return $this->db->get('invoices');
    }

    function is_viewable_invoice($invoice_id)
    {
        $contract_id = $this->get_user_contract()->row('id');
        $invoice_info = $this->get_invoice_by_id($invoice_id)->row_array();
        if($invoice_info && $invoice_info['contract_id'] == $contract_id){
            return true;
        }
        return false;
    }

    function get_invoice_by_id($invoice_id)
    {
        return $this->db->where('id', $invoice_id)->get('invoices');
    }

    function confirm_payment($invoice_id)
    {
        $invoice_status = $this->get_invoice_by_id($invoice_id)->row('status');
        if($invoice_status != 2){
            $this->db->where('id', $invoice_id)->update('invoices', array('status' => 1));
        }
    }

    function cancel_confirm_payment($invoice_id)
    {
        $invoice_status = $this->get_invoice_by_id($invoice_id)->row('status');
        if($invoice_status != 2){
            $this->db->where('id', $invoice_id)->update('invoices', array('status' => 0));
        }
    }

    function get_user_contract()
    {
        $room_id = $this->session->userdata('room_id');
        return $this->db->where('room_id', $room_id)->where('status', 1)->get('contracts');
    }

    function get_user_room()
    {
        $room_id = $this->session->userdata('room_id');
        return $this->db->where('id', $room_id)->get('rooms')->row('name');
    }

    function edit_profile()
    {
        $validate = $this->check_duplicate($this->session->userdata('user_id'));
        if(!$validate){
            $this->session->set_flashdata('error', 'Số điện thoại đã tồn tại!');
            redirect('user/account');
        }
        $data = $this->input->post();
        $this->db->where('id', $this->session->userdata('user_id'))->update('users', $data);
    }

    function check_duplicate($user_id = '')
    {
        $data = array(
            'phone' => $this->input->post('phone')
        );
        if($user_id){
            $this->db->where('id !=', $user_id);
        }
        $user = $this->db->get_where('users', $data);
        if($user->num_rows() > 0){
            return false;
        }
        return true;
    }

    function password_change()
    {
        $user_id = $this->session->userdata('user_id');
        $credentials = array(
            'id' => $user_id,
            'password' => sha1(html_escape($this->input->post('old_password')))
        );
        $user = $this->db->get_where('users', $credentials);
        if($user->num_rows() > 0) {
            $this->db->where('id', $user_id);
            $this->db->update('users', array('password' => sha1(html_escape($this->input->post('new_password')))));
            return true;
        }else{
            $this->session->set_flashdata('error', 'Mật khẩu cũ không chính xác!');
            return false;
        }
    }
}