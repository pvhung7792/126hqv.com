<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Your own constructor code
        $this->load->database();
        $this->load->library('session');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
		if($this->session->userdata('is_login') != 1 ){
			redirect('home');
		}
        if($this->session->userdata('user_role') != 1){
            redirect('home/logout');
        }
    }

	public function index()
	{
		$this->dashboard();
	}

    public function dashboard()
    {
        $page_data['page_title'] = 'dashboard';
        $page_data['page_name'] = 'dashboard';
        $this->load->view('index', $page_data);
    }

    public function settings($action = '')
    {
        if($action == 'edit'){
            $this->admin_model->edit_settings();
            redirect('admin/settings', 'refresh');
        }
        $page_data['page_title'] = 'settings';
        $page_data['page_name'] = 'settings';
        $this->load->view('index', $page_data);
    }

    public function user($action = '', $user_id = '')
    {   
        if($action == 'add'){
            $this->admin_model->add_user();
            redirect('admin/user', 'refresh');
        }elseif($action == 'edit'){
            $this->admin_model->edit_user($user_id);
            redirect('admin/user', 'refresh');
        }elseif($action == 'delete'){
            $this->admin_model->delete_user($user_id);
            $this->session->set_flashdata('success', 'xóa thành công!');
            redirect('admin/user', 'refresh');
        }elseif($action == 'password'){
            $this->admin_model->change_password($user_id);
            $this->session->set_flashdata('success', 'đổi mật khẩu thành công!');
            redirect('admin/user', 'refresh');
        }
        $users = $this->admin_model->get_all_user_with_room()->result_array();
        $page_data['users'] = $users;
        $page_data['page_title'] = 'user';
        $page_data['page_name'] = 'user';
        $this->load->view('index', $page_data);
    }

    public function user_form($action = '', $user_id = '')
    {
        if($action == 'create'){
            $page_data['page_name'] = 'user_add';
            $page_data['page_title'] = 'user_add';
            $this->load->view('index', $page_data);
        }elseif($action == 'update'){
            $page_data['user_info'] = $this->admin_model->get_user_by_id($user_id)->row_array();
            $page_data['page_name'] = 'user_edit';
            $page_data['page_title'] = 'user_edit';
            $this->load->view('index', $page_data);
        }elseif($action == 'profile'){
            $page_data['user_info'] = $this->admin_model->get_user_by_id($user_id)->row_array();
            $page_data['page_name'] = 'user_profile';
            $page_data['page_title'] = 'user_profile';
            $this->load->view('index', $page_data);
        }elseif($action == 'password'){
            $page_data['user_info'] = $this->admin_model->get_user_by_id($user_id)->row_array();
            $page_data['page_name'] = 'password';
            $page_data['page_title'] = 'password';
            $this->load->view('index', $page_data);
        }
    }

    public function admin($action = '', $admin_id = '')
    {   
        if($action == 'add'){
            $this->admin_model->add_admin();
            redirect('admin/admin', 'refresh');
        }elseif($action == 'edit'){
            $this->admin_model->edit_admin($admin_id);
            redirect('admin/admin', 'refresh');
        }elseif($action == 'delete'){
            $this->admin_model->delete_admin($admin_id);
            $this->session->set_flashdata('success', 'xóa thành công!');
            redirect('admin/admin', 'refresh');
        }elseif($action == 'password'){
            $this->admin_model->change_password($admin_id);
            $this->session->set_flashdata('success', 'đổi mật khẩu thành công!');
            redirect('admin/admin', 'refresh');
        }
        $admins = $this->admin_model->get_all_admin()->result_array();
        $page_data['admins'] = $admins;
        $page_data['page_title'] = 'admin';
        $page_data['page_name'] = 'admin';
        $this->load->view('index', $page_data);
    }

    public function admin_form($action = '', $admin_id = '')
    {
        if($action == 'create'){
            $page_data['page_name'] = 'admin_add';
            $page_data['page_title'] = 'admin_add';
            $this->load->view('index', $page_data);
        }elseif($action == 'update'){
            $page_data['admin_info'] = $this->admin_model->get_admin_by_id($admin_id)->row_array();
            $page_data['page_name'] = 'admin_edit';
            $page_data['page_title'] = 'admin_edit';
            $this->load->view('index', $page_data);
        }elseif($action == 'profile'){
            $page_data['admin_info'] = $this->admin_model->get_admin_by_id($admin_id)->row_array();
            $page_data['page_name'] = 'admin_profile';
            $page_data['page_title'] = 'admin_profile';
            $this->load->view('index', $page_data);
        }elseif($action == 'password'){
            $page_data['admin_info'] = $this->admin_model->get_admin_by_id($admin_id)->row_array();
            $page_data['page_name'] = 'admin_password';
            $page_data['page_title'] = 'admin_password';
            $this->load->view('index', $page_data);
        }
    }

    public function room($action = '', $room_id = '')
    {
        if($action == 'add'){
            $this->admin_model->add_room();
            redirect('admin/room', 'refresh');
        }elseif($action == 'edit'){
            $this->admin_model->edit_room($room_id);
            redirect('admin/room', 'refresh');
        }elseif($action == 'delete'){
            $this->admin_model->delete_room($room_id);
            redirect('admin/room', 'refresh');
        }
        $rooms = $this->admin_model->get_all_room()->result_array();
        $page_data['rooms'] = $rooms;
        $page_data['page_title'] = 'room';
        $page_data['page_name'] = 'room';
        $this->load->view('index', $page_data);
    }

    public function room_form($action = '', $room_id = '')
    {
        if($action == 'create'){
            $page_data['page_name'] = 'room_add';
            $page_data['page_title'] = 'room_add';
            $this->load->view('index', $page_data);
        }elseif($action == 'update'){
            $page_data['room'] = $this->admin_model->get_room_by_id($room_id)->row_array();
            $page_data['page_name'] = 'room_edit';
            $page_data['page_title'] = 'room_edit';
            $this->load->view('index', $page_data);
        }
    }

    public function contract($action = '', $contract_id = '')
    {
        if($action == 'add'){
            $this->admin_model->add_contract();
            redirect('admin/contract', 'refresh');
        }elseif($action == 'edit'){
            $this->admin_model->edit_contract($contract_id);
            redirect('admin/contract', 'refresh');
        }elseif($action == 'delete'){
            $this->admin_model->delete_contract($contract_id);
            redirect('admin/contract', 'refresh');
        }
        $contracts = $this->admin_model->get_all_contract()->result_array();
        $page_data['contracts'] = $contracts;
        $page_data['page_title'] = 'contract';
        $page_data['page_name'] = 'contract';
        $this->load->view('index', $page_data);
    }

    public function contract_form($action = '', $contract_id = '')
    {
        if($action == 'create'){
            $page_data['rooms'] = $this->admin_model->get_all_room()->result_array();
            $page_data['page_name'] = 'contract_add';
            $page_data['page_title'] = 'contract_add';
            $this->load->view('index', $page_data);
        }elseif($action == 'update'){
            $page_data['rooms'] = $this->admin_model->get_all_room()->result_array();
            $page_data['contract'] = $this->admin_model->get_contract_by_id($contract_id)->row_array();
            $page_data['page_name'] = 'contract_edit';
            $page_data['page_title'] = 'contract_edit';
            $this->load->view('index', $page_data);
        }
    }

    public function contract_and_invoice($contract_id)
    {
        $page_data['invoices'] = $this->admin_model->get_invoice($contract_id)->result_array();
        $page_data['contract'] = $this->admin_model->get_contract_by_id($contract_id)->row_array();
        $page_data['page_name'] = 'contract_info';
        $page_data['page_title'] = 'contract_info';
        $this->load->view('index', $page_data);
    }

    public function electrical($action = '')
    {
        if($action == 'add'){
            $this->admin_model->add_electrical();
            redirect('admin/electrical', 'refresh');
        }elseif($action == 'edit'){
            $this->admin_model->edit_electrical();
            redirect('admin/electrical', 'refresh');
        }
        $electrical_list = $this->admin_model->get_electrical_month()->result_array();
        // echo "<pre>";
        // print_r($electrical_list);die;
        $page_data['electrical_list'] = $electrical_list;
        $page_data['page_name'] = 'electrical';
        $page_data['page_title'] = 'electrical';
        $this->load->view('index', $page_data);
    }

    public function electrical_form($action = '', $month = '', $year = '')
    {
        if($action == 'create'){
            $page_data['rooms'] = $this->admin_model->get_all_room()->result_array();
            $page_data['page_name'] = 'electrical_add';
            $page_data['page_title'] = 'electrical_add';
            $this->load->view('index', $page_data);
        }elseif($action == 'update'){
            $page_data['month'] = $month;
            $page_data['year'] = $year;
            if ($month == 1) {
                $last_month = 12;
                $last_year = $year - 1;
            } else {
                $last_month = $month - 1;
                $last_year = $year;
            }
            $page_data['rooms'] = $this->admin_model->get_room_electrical($month, $year)->result_array();
            $page_data['last_month'] = $this->admin_model->get_room_electrical($last_month, $last_year)->result_array() ?? [];
            $page_data['page_name'] = 'electrical_edit';
            $page_data['page_title'] = 'electrical_edit';
            $this->load->view('index', $page_data);
        }
    }

    public function water($action = '')
    {
        if($action == 'add'){
            $this->admin_model->add_water();
            redirect('admin/water', 'refresh');
        }elseif($action == 'edit'){
            $this->admin_model->edit_water();
            redirect('admin/water', 'refresh');
        }
        $water_list = $this->admin_model->get_water_month()->result_array();
        // echo "<pre>";
        // print_r($water_list);die;
        $page_data['water_list'] = $water_list;
        $page_data['page_name'] = 'water';
        $page_data['page_title'] = 'water';
        $this->load->view('index', $page_data);
    }

    public function water_form($action = '', $month = '', $year = '')
    {
        if($action == 'create'){
            $page_data['rooms'] = $this->admin_model->get_all_room()->result_array();
            $page_data['page_name'] = 'water_add';
            $page_data['page_title'] = 'water_add';
            $this->load->view('index', $page_data);
        }elseif($action == 'update'){
            $page_data['month'] = $month;
            $page_data['year'] = $year;
            if ($month == 1) {
                $last_month = 12;
                $last_year = $year - 1;
            } else {
                $last_month = $month - 1;
                $last_year = $year;
            }
            $page_data['rooms'] = $this->admin_model->get_room_water($month, $year)->result_array();
            $page_data['last_month'] = $this->admin_model->get_room_water($last_month, $last_year)->result_array() ?? [];
            $page_data['page_name'] = 'water_edit';
            $page_data['page_title'] = 'water_edit';
            $this->load->view('index', $page_data);
        }
    }

    public function invoice_form($action = '', $param1 = '')
    {
        if($action == 'create'){
            $contract = $this->admin_model->get_contract_by_id($param1)->row_array();
            $page_data['room'] = $this->admin_model->get_room_by_id($contract['room_id'])->row_array();
            $page_data['rooms'] = $this->admin_model->get_all_room()->result_array();
            $page_data['contract'] = $contract;
            $page_data['page_name'] = 'invoice_add';
            $page_data['page_title'] = 'invoice_add';
            $this->load->view('index', $page_data);
        }elseif($action == 'update'){
            $invoice = $this->admin_model->get_invoice_by_id($param1)->row_array();
            $page_data['invoice'] = $invoice;
            $page_data['room'] = $this->admin_model->get_room_by_id($invoice['room_id'])->row_array();
            $page_data['page_name'] = 'invoice_update';
            $page_data['page_title'] = 'invoice_update';
            $this->load->view('index', $page_data);
        }elseif($action == 'info'){
            $page_data['rooms'] = $this->admin_model->get_room_water($month, $year)->result_array();
            $page_data['page_name'] = 'invoice_info';
            $page_data['page_title'] = 'invoice_info';
            $this->load->view('index', $page_data);
        }elseif($action == 'add'){
            $page_data['invoice_data'] = $this->admin_model->preview_invoice($param1);
            $page_data['page_name'] = 'invoice_preview';
            $page_data['page_title'] = 'invoice_preview';
            $this->load->view('index', $page_data);
        }
    }

    public function invoice($action = '', $param1 = '', $param2 = '')
    {
        if($action == 'add'){
            $data = $this->input->post();
            $this->admin_model->add_invoice($param1, $data);
            if (isset($data['submit']) && $data['submit'] == 'go_back') {
                redirect('admin/invoices', 'refresh');
            }
            redirect('admin/contract_and_invoice/'.$param1, 'refresh');
        }elseif($action == 'edit'){
            $this->admin_model->edit_invoice($param2);
            redirect('admin/contract_and_invoice/'.$param1, 'refresh');
        }elseif($action == 'delete'){
            $this->admin_model->delete_invoice($param2);
            redirect('admin/contract_and_invoice/'.$param1, 'refresh');
        }
    }

    public function invoice_status($contract_id, $invoice_id, $status)
    {
        $this->admin_model->update_invoice_status($invoice_id, $status);
        redirect('admin/contract_and_invoice/'.$contract_id, 'refresh');
    }

    public function invoice_status_update($invoice_id, $status)
    {
        $this->admin_model->update_invoice_status($invoice_id, $status);
        redirect('admin/invoices', 'refresh');
    }

    public function invoice_delete($invoice_id)
    {
        $this->admin_model->delete_invoice($invoice_id);
        redirect('admin/invoices', 'refresh');
    }

    public function profile()
    {
        $page_data['admin_info'] = $this->admin_model->get_admin_by_id($this->session->userdata('user_id'))->row_array();
        $page_data['page_name'] = 'profile';
        $page_data['page_title'] = 'profile';
        $this->load->view('index', $page_data);
    }

    public function change_password()
    {
        $page_data['page_name'] = 'change_password';
        $page_data['page_title'] = 'change_password';
        $this->load->view('index', $page_data);
    }

    public function password_change()
    {
        $res = $this->admin_model->password_change();
        if(!$res){
            redirect('admin/change_password');
        }
        redirect('home/logout');
    }

    public function invoices()
    {
        $page_data['invoices'] = $this->admin_model->get_all_invoice()->result_array();
        $page_data['page_name'] = 'invoices';
        $page_data['page_title'] = 'invoices';
        $this->load->view('index', $page_data);
    }

    public function create_invoice()
    {
        $page_data['rooms'] = $this->db->select('rooms.*')->join('contracts', 'rooms.id = contracts.room_id and contracts.status = 1')->order_by('rooms.name asc')->get('rooms')->result_array();
        $page_data['page_name'] = 'invoice_create';
        $page_data['page_title'] = 'invoice_create';
        $this->load->view('index', $page_data);
    }

    public function invoice_create()
    {
        $data = $this->input->post();
        $contract_id = $this->db->where('room_id', $data['room_id'])->where('status', 1)->get('contracts')->row('id');
        $page_data['invoice_data'] = $this->admin_model->preview_invoice($contract_id);
        $page_data['page_name'] = 'invoice_preview';
        $page_data['page_title'] = 'invoice_preview';
        $this->load->view('index', $page_data);
    }

    public function create_invoice_all()
    {
        $page_data['page_name'] = 'invoice_create_all';
        $page_data['page_title'] = 'invoice_create_all';
        $this->load->view('index', $page_data);
    }

    public function invoice_create_all()
    {
        $date_time = $this->input->post();
        $contract_list = $this->db->where('status', 1)->get('contracts')->result_array();
        foreach ($contract_list as $contract) {
            $data = $this->admin_model->get_invoice_data($contract, $date_time);
            // var_dump($data);
            if ($data != false) {
                $this->admin_model->add_invoice($contract['id'], $data);
            }
        }
        redirect('admin/invoices');
    }
}
