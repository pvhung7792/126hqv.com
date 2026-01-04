<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    function edit_settings()
    {
        $settings = $this->input->post();
        foreach($settings as $name => $value){
            $data['value'] = $value;
            $this->db->where('name', $name);
            $this->db->update('settings', $data);
        }
    }

    function get_all_room()
    {
        return $this->db->get('rooms');
    }

    function add_room()
    {
        $data['name'] = $this->input->post('name');
        $this->db->insert('rooms', $data);
    }

    function delete_room($room_id)
    {
        $this->db->where('id', $room_id);
        $this->db->delete('rooms');
    }

    function edit_room($room_id)
    {
        $data['name'] = $this->input->post('name');
        $data['status'] = $this->input->post('status');
        $this->db->where('id', $room_id);
        $this->db->update('rooms', $data);
    }

    function get_room_by_id($room_id)
    {
        $this->db->where('id', $room_id);
        return $this->db->get('rooms');
    }

    function get_all_user_with_room()
    {   
        $this->db->select('users.*, rooms.name as room_name')->from('users')->join('rooms', 'users.room_id = rooms.id');
        $this->db->where('users.role_id', 2);
        $this->db->where('users.is_delete', 0);
        return $this->db->get();
    }

    function add_user()
    {
        $validate = $this->check_duplicate();
        if(!$validate){
            $this->session->set_flashdata('error', 'số điện thoại đã tồn tại');
            redirect('admin/user_form/create', 'refresh');
        }
        $data['name'] = $this->input->post('name');
        $data['phone'] = $this->input->post('phone');
        $data['role_id'] = 2;
        $data['room_id'] = $this->input->post('room_id');
        $data['password'] = sha1(html_escape($this->input->post('password')));

        $this->db->insert('users', $data);
        $this->session->set_flashdata('success', 'thêm mới thành công!');
    }

    function edit_user($user_id)
    {
        $validate = $this->check_duplicate($user_id);
        if(!$validate){
            $this->session->set_flashdata('error', 'số điện thoại đã tồn tại');
            redirect('admin/user_form/update/'.$user_id, 'refresh');
        }
        $data['name'] = html_escape($this->input->post('name'));
        $data['email'] = html_escape($this->input->post('email'));
        $data['id_number'] = html_escape($this->input->post('id_number'));
        $data['phone'] = html_escape($this->input->post('phone'));
        $data['room_id'] = $this->input->post('room_id');

        $this->db->where('id', $user_id);
        $this->db->update('users', $data);
        $this->session->set_flashdata('success', 'cập nhật thành công!');
    }

    function delete_user($user_id)
    {
        $this->db->where('id', $user_id);
        $this->db->update('users', array('is_delete' => 1));
    }

    function change_password($user_id)
    {
        $data['password'] = sha1(html_escape($this->input->post('password')));
        $this->db->where('id', $user_id);
        $this->db->update('users', $data);
    }

    function get_user_by_id($user_id)
    {
        $this->db->where('role_id', 2);
        $this->db->where('id', $user_id);
        return $this->db->get('users');
    }

    function check_duplicate($user_id = '')
    {
        $data = array(
            'phone' => html_escape($this->input->post('phone'))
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

    function get_all_admin()
    {   
        $this->db->where('role_id', 1);
        $this->db->where('is_delete', 0);
        $this->db->where('id !=', 1);
        return $this->db->get('users');
    }

    function add_admin()
    {
        $validate = $this->check_duplicate();
        if(!$validate){
            $this->session->set_flashdata('error', 'số điện thoại đã tồn tại');
            redirect('admin/admin_form/create', 'refresh');
        }
        $data['name'] = html_escape($this->input->post('name'));
        $data['email'] = html_escape($this->input->post('email'));
        $data['phone'] = html_escape($this->input->post('phone'));
        $data['role_id'] = 1;
        $data['password'] = sha1(html_escape($this->input->post('password')));

        $this->db->insert('users', $data);
        $this->session->set_flashdata('success', 'thêm mới thành công!');
    }

    function edit_admin($admin_id)
    {
        $validate = $this->check_duplicate($admin_id);
        if(!$validate){
            $this->session->set_flashdata('error', 'số điện thoại đã tồn tại');
            redirect('admin/admin_form/update/'.$admin_id, 'refresh');
        }
        $data['name'] = html_escape($this->input->post('name'));
        $data['email'] = html_escape($this->input->post('email'));
        $data['phone'] = html_escape($this->input->post('phone'));

        $this->db->where('id', $admin_id);
        $this->db->update('users', $data);
        $this->session->set_flashdata('success', 'cập nhật thành công!');
    }

    function delete_admin($admin_id)
    {
        $this->db->where('id', $admin_id);
        $this->db->update('users', array('is_delete' => 1));
    }

    function get_admin_by_id($admin_id)
    {
        $this->db->where('role_id', 1);
        $this->db->where('id', $admin_id);
        return $this->db->get('users');
    }

    function get_all_contract()
    {
        $this->db->select('contracts.*, rooms.name as room_name')
        ->from('contracts')
        ->join('rooms', 'rooms.id = contracts.room_id')
        ->where('contracts.status', 1)
        ->order_by('room_name ASC');
        return $this->db->get();
    }

    function add_contract()
    {
        $valid = $this->check_duplicate_room();
        if(!$valid){
            $this->session->set_flashdata('error', 'tạo hợp đồng thất bại!');
            return;
        }
        $data = $this->input->post();
        $this->db->insert('contracts', $data);

        $room_id = $this->input->post('room_id');
        $this->db->where('id', $room_id);
        $this->db->update('rooms', array('status' => 1));
    }

    function delete_contract($contract_id)
    {
        $this->db->where('id', $contract_id);
        $this->db->update('contracts', array('status' => 0));

        $room_id = $this->get_contract_by_id($contract_id)->row('room_id');
        $this->db->where('id', $room_id);
        $this->db->update('rooms', array('status' => 0));
    }

    function edit_contract($contract_id)
    {
        $valid = $this->check_duplicate_room(true ,$contract_id);
        if(!$valid){
            $this->session->set_flashdata('error', 'cập nhật thất bại!');
            return;
        }
        $data = $this->input->post();
        $this->db->where('id', $contract_id);
        $this->db->update('contracts', $data);
    }

    function get_contract_by_id($contract_id)
    {
        $this->db->where('id', $contract_id);
        return $this->db->get('contracts');
    }

    function check_duplicate_room($update = false, $contract_id = '')
    {
        $room_id = $this->input->post('room_id');
        $this->db->where('status', 1)
        ->where('room_id', $room_id);
        if($update){
            $this->db->where('id !=', $contract_id);
        }
        $contract = $this->db->get('contracts');
        if($contract->num_rows() > 0){
            return false;
        }
        return true;
    }

    function get_electrical_month()
    {
        $this->db->select('month, year');
        $this->db->group_by('month'); 
        $this->db->group_by('year'); 
        $this->db->order_by('year', 'desc');
        $this->db->order_by('month', 'desc');
        return $this->db->get('electrical');
    }

    function add_electrical()
    {
        $valid = $this->check_duplicate_electrical();
        // echo "<pre>";
        // print_r($this->input->post());die;
        if(!$valid){
            return;
        }
        $data['month'] = $this->input->post('month');
        $data['year'] = $this->input->post('year'); 
        foreach($this->input->post('value') as $room_id => $value){
            $data['room_id'] = $room_id;
            $data['value'] = $value;
            $this->db->insert('electrical', $data);
        }
    }

    function edit_electrical()
    {
        foreach($this->input->post('value') as $id => $value){
            $data['value'] = $value;
            $this->db->where('id', $id);
            $this->db->update('electrical', $data);
        }
    }

    function check_duplicate_electrical()
    {
        $month = $this->input->post('month');
        $year = $this->input->post('year');
        $electrical = $this->db->where('month', $month)->where('year', $year)->get('electrical');
        if($electrical->num_rows() > 0){
            return false;
        }
        return true;
    }

    function get_room_electrical($month = '', $year = '')
    {
        $this->db->select('electrical.*, rooms.name')
        ->from('electrical')
        ->join('rooms', 'rooms.id = electrical.room_id');
        $this->db->where('month', $month)->where('year', $year);
        return $this->db->get();
    }

    function get_water_month()
    {
        $this->db->select('month, year');
        $this->db->group_by('month'); 
        $this->db->group_by('year'); 
        $this->db->order_by('year', 'desc');
        $this->db->order_by('month', 'desc');
        return $this->db->get('water');
    }

    function add_water()
    {
        $valid = $this->check_duplicate_water();
        // echo "<pre>";
        // print_r($this->input->post());die;
        if(!$valid){
            return;
        }
        $data['month'] = $this->input->post('month');
        $data['year'] = $this->input->post('year'); 
        foreach($this->input->post('value') as $room_id => $value){
            $data['room_id'] = $room_id;
            $data['value'] = $value;
            $this->db->insert('water', $data);
        }
    }

    function edit_water()
    {
        foreach($this->input->post('value') as $id => $value){
            $data['value'] = $value;
            $this->db->where('id', $id);
            $this->db->update('water', $data);
        }
    }

    function check_duplicate_water()
    {
        $month = $this->input->post('month');
        $year = $this->input->post('year');
        $water = $this->db->where('month', $month)->where('year', $year)->get('water');
        if($water->num_rows() > 0){
            return false;
        }
        return true;
    }

    function get_room_water($month = '', $year = '')
    {
        $this->db->select('water.*, rooms.name')
        ->from('water')
        ->join('rooms', 'rooms.id = water.room_id');
        $this->db->where('month', $month)->where('year', $year);
        return $this->db->get();
    }

    function preview_invoice($contract_id)
    {   
        $month = $this->input->post('month');
        $year = $this->input->post('year');
        if(!$this->check_duplicate_invoice($month, $year, $contract_id)){
            $this->session->set_flashdata('error', 'Hóa đơn đã tồn tại ! Không thể tạo thêm');
            redirect('admin/invoice_form/create/'.$contract_id, 'refresh');
        }
        $room_id = $this->input->post('room_id');
        if(!$this->check_water_electrical($month, $year, $room_id)){
            $this->session->set_flashdata('error', 'Chưa có thông tin điện/nước !');
            redirect('admin/invoice_form/create/'.$contract_id, 'refresh');
        }
        $contract = $this->get_contract_by_id($contract_id)->row_array();
        $start_date = $contract['date_start'];
        $dateValue = strtotime($start_date);
        $contract_year = date("Y", $dateValue); 
        $contract_month = date("n", $dateValue);
        if($year < $contract_year){
            $this->session->set_flashdata('error', 'Thời gian không phù hợp!');
            redirect('admin/invoice_form/create/'.$contract_id, 'refresh');
        }
        if($year == $contract_year){
            if($month < $contract_month){
                $this->session->set_flashdata('error', 'Thời gian không phù hợp!');
                redirect('admin/invoice_form/create/'.$contract_id, 'refresh');
            }
        }
        $invoice_nums = $this->db->where('contract_id', $contract_id)->get('invoices')->num_rows();
        if($invoice_nums ==  0){
            $last_month_elec = $contract['electrical'];
            $last_month_water = $contract['water'];
        }else{
            $args = array(
                'month' => $month - 1,
                'year' => $year,
                'room_id' => $contract['room_id']
            );

            if($month == 1){
                $args['month'] = 12;
                $args['year'] = $year - 1;
            }
            $last_month_elec = $this->db->get_where('electrical', $args)->row('value');
            $last_month_water = $this->db->get_where('water', $args)->row('value');
        }
        $this_month_elec = $this->get_electrical_by_date_and_room($month, $year, $room_id)->row('value');
        $this_month_water = $this->get_water_by_date_and_room($month, $year, $room_id)->row('value');
        $invoice_data = array(
            'month' => $month,
            'year' => $year,
            'room_id' => $room_id,
            'contract_id' => $contract_id,
            'room' => $contract['price'],
            'last_month_elec' => $last_month_elec,
            'last_month_water' => $last_month_water,
            'this_month_elec' => $this_month_elec,
            'this_month_water' => $this_month_water,
            'electrical' => ($this_month_elec - $last_month_elec) * get_setting('electrical_price'),
            'water' => ($this_month_water - $last_month_water) * get_setting('water_price')
        );
        return $invoice_data;
    }

    function add_invoice($contract_id, $data)
    {
        $data['contract_id'] = $contract_id;
        if (isset($data['submit'])) {
            unset($data['submit']);
        }
        $data['total'] = $data['room'] + $data['electrical'] + $data['water'] - ($data['discount'] ?? 0) + ($data['add'] ?? 0);
        $this->db->insert('invoices', $data);
        $invoice_id = $this->db->insert_id();
        $token = base64_encode(json_encode(array('invoice_id' => $invoice_id, 'key' => time())));
        $this->db->where('id', $invoice_id);
        $this->db->update('invoices', array('token' => $token));
    }

    function get_invoice($contract_id)
    {
        return $this->db->where('contract_id', $contract_id)->order_by('year DESC')->order_by('month DESC')->get('invoices');
    }

    function get_invoice_by_id($invoice_id)
    {
        return $this->db->where('id', $invoice_id)->get('invoices');
    }

    function edit_invoice($invoice_id)
    {
        $invoice = $this->get_invoice_by_id($invoice_id)->row_array();
        $data['note'] = $this->input->post('note');
        $data['discount'] = $this->input->post('discount');
        $data['add'] = $this->input->post('add');
        $data['total'] = $invoice['room'] + $invoice['electrical'] + $invoice['water'] - $data['discount'] + $data['add'];
        $this->db->where('id', $invoice_id);
        $this->db->update('invoices', $data);
    }

    function delete_invoice($invoice_id)
    {
        $this->db->where('id', $invoice_id)->delete('invoices');
    }

    function update_invoice_status($invoice_id, $status)
    {
        $this->db->where('id', $invoice_id)->update('invoices', array('status' => $status));
    }
    
    function check_duplicate_invoice($month, $year, $contract_id)
    {
        $args = array(
            'month' => $month,
            'year' => $year,
            'contract_id' => $contract_id
        );
        $num_row = $this->db->get_where('invoices', $args)->num_rows();
        if($num_row > 0){
            return false;
        }
        return true;
    }

    function check_water_electrical($month, $year, $room_id)
    {
        $args = array(
            'month' => $month,
            'year' => $year,
            'room_id' => $room_id
        );
        $num_electrical = $this->db->get_where('electrical', $args)->num_rows();
        $num_water = $this->db->get_where('water', $args)->num_rows();
        if($num_electrical > 0 && $num_water > 0){
            return true;
        }
        return false;
    }

    function get_electrical_by_date_and_room($month, $year, $room_id)
    {
        $args = array(
            'month' => $month,
            'year' => $year,
            'room_id' => $room_id
        );
        return $this->db->get_where('electrical', $args);
    }

    function get_water_by_date_and_room($month, $year, $room_id)
    {
        $args = array(
            'month' => $month,
            'year' => $year,
            'room_id' => $room_id
        );
        return $this->db->get_where('water', $args);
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

    function get_all_invoice()
    {
        $this->db->select('invoices.*, rooms.name as room_name')
        ->from('invoices')
        ->join('rooms', 'rooms.id = invoices.room_id')
        ->order_by('invoices.year DESC')->order_by('invoices.month DESC')->order_by('room_name ASC');
        return $this->db->get();
    }

    function get_invoice_data($contract, $data)
    {
        $month = $data['month'];
        $year = $data['year'];
        $contract_id = $contract['id'];
        $room_id = $contract['room_id'];
        if(!$this->check_duplicate_invoice($month, $year, $contract_id)){
            return false;
        }
        if(!$this->check_water_electrical($month, $year, $room_id)){
            return false;
        }
        $contract = $this->get_contract_by_id($contract_id)->row_array();
        $start_date = $contract['date_start'];
        $dateValue = strtotime($start_date);
        $contract_year = date("Y", $dateValue); 
        $contract_month = date("n", $dateValue);
        if($year < $contract_year){
            return false;
        }
        if($year == $contract_year){
            if($month < $contract_month){
                return false;
            }
        }
        $invoice_nums = $this->db->where('contract_id', $contract_id)->get('invoices')->num_rows();
        if($invoice_nums ==  0){
            $last_month_elec = $contract['electrical'];
            $last_month_water = $contract['water'];
        }else{
            $args = array(
                'month' => $month - 1,
                'year' => $year,
                'room_id' => $contract['room_id']
            );

            if($month == 1){
                $args['month'] = 12;
                $args['year'] = $year - 1;
            }
            $last_month_elec = $this->db->get_where('electrical', $args)->row('value');
            $last_month_water = $this->db->get_where('water', $args)->row('value');
        }
        $this_month_elec = $this->get_electrical_by_date_and_room($month, $year, $room_id)->row('value');
        $this_month_water = $this->get_water_by_date_and_room($month, $year, $room_id)->row('value');
        $invoice_data = array(
            'month' => $month,
            'year' => $year,
            'room_id' => $room_id,
            'contract_id' => $contract_id,
            'room' => $contract['price'],
            'pre_elec' => $last_month_elec,
            'pre_water' => $last_month_water,
            'this_elec' => $this_month_elec,
            'this_water' => $this_month_water,
            'electrical' => ($this_month_elec - $last_month_elec) * get_setting('electrical_price'),
            'water' => ($this_month_water - $last_month_water) * get_setting('water_price')
        );
        return $invoice_data;
    }
}