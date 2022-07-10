<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Your own constructor code
        $this->load->database();
        $this->load->library('session');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

	public function index()
	{
		if($this->session->userdata('is_login') == 1){
			redirect('admin', 'refresh');

			if($this->session->userdata('user_role') == 1){
				redirect('admin', 'refresh');
			}
			if($this->session->userdata('user_role') == 2){
				redirect('user', 'refresh');
			}
		}
		$this->login();
	}

	public function not_found()
	{
		$this->load->view('errors/cli/error_404');
	}

	public function login()
	{
		$page_data['page_title'] = 'login';
		$this->load->view('login/login_page', $page_data);
	}

	public function logout()
	{
		$this->session->unset_userdata('user_role');
		$this->session->unset_userdata('is_login');
		$this->session->unset_userdata('user_id');
		$this->session->unset_userdata('room_id');
		redirect('home', 'refresh');
	}

	public function validate()
	{
		$user = $this->login_model->validate_user();
		if(!$user){
			$this->session->set_flashdata('error_message', 'tài khoản hoặc mật khẩu sai');
			redirect('home/login', 'refresh');
		}
		$this->session->set_flashdata('flash_message', 'đăng nhập thành công');
		$this->session->set_userdata('is_login', 1);
		$this->session->set_userdata('user_id', $user['id']);
		$this->session->set_userdata('user_role', $user['role_id']);
		$this->session->set_userdata('room_id', $user['room_id']);
		if($user['role_id'] == 1){
			redirect('admin', 'refresh');
		}elseif($user['role_id'] == 2){
			redirect('user', 'refresh');
		}
	}

	public function invoice_detail()
	{
		$token = $this->input->get('token');
		$data = json_decode(base64_decode($token), true);
		if ($data && $data['invoice_id']) {
			$invoice_id = $data['invoice_id'];
			$this->db->where('id', $invoice_id);
			$this->db->where('token', $token);
			$invoice_info = $this->db->get('invoices')->row_array();
			if ($invoice_info) {
				$room_name = $this->admin_model->get_room_by_id($invoice_info['room_id'])->row('name');
				$page_data['invoice'] = $invoice_info;
				$page_data['page_title'] = 'Hóa đơn phòng '.$room_name. ' tháng '.$invoice_info['month'].' năm '.$invoice_info['year'];
				$page_data['room_name'] = $room_name;
				$page_data['page_name'] = 'invoice_detail';
				$this->load->view('index', $page_data);
			}
		} else {
			redirect('home', 'refresh');
		}
	}

	public function confirm_payment()
    {
		$token = $this->input->get('token');
		$data = json_decode(base64_decode($token), true);
		if ($data && $data['invoice_id']) {
			$invoice_id = $data['invoice_id'];
			$this->db->where('id', $invoice_id);
			$this->db->where('token', $token);
			$invoice_info = $this->db->get('invoices')->row_array();
			if ($invoice_info) {
				$this->user_model->confirm_payment($invoice_id);
				$this->session->set_flashdata('success', 'Gửi yêu cầu thành công!');
				redirect(base_url('home/invoice_detail?token='.$token));
			} 
		}
		redirect('home', 'refresh');
    }

    public function cancel_confirm_payment()
    {
		$token = $this->input->get('token');
		$data = json_decode(base64_decode($token), true);
		if ($data && $data['invoice_id']) {
			$invoice_id = $data['invoice_id'];
			$this->db->where('id', $invoice_id);
			$this->db->where('token', $token);
			$invoice_info = $this->db->get('invoices')->row_array();
			if ($invoice_info) {
				$this->user_model->cancel_confirm_payment($invoice_id);
				$this->session->set_flashdata('success', 'Đã hủy yêu cầu!');
				redirect(base_url('home/invoice_detail?token='.$token));
			}
		}
		redirect('home', 'refresh');
    }
}
