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
}
