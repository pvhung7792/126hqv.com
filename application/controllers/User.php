<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Your own constructor code
        $this->load->database();
        $this->load->library('session');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
		if($this->session->userdata('is_login') != 1){
			redirect('home');
		}
        if($this->session->userdata('user_role') != 2){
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

    public function general()
    {
		$this->dashboard();
    }

    public function guide()
    {
		$this->dashboard();
    }

    public function member()
    {
		$this->dashboard();
    }

    public function invoice()
    {
        $invoices = $this->user_model->get_my_invoice()->result_array();
        $this_month_invoice = $this->user_model->this_month_invoice()->row_array();
        $page_data['invoices'] = $invoices;
        $page_data['this_month_invoice'] = $this_month_invoice;
        $page_data['page_title'] = 'invoice';
        $page_data['page_name'] = 'invoice';
        $this->load->view('index', $page_data);
    }

    public function invoice_detail($invoice_id)
    {
        $is_viewable_invoice = $this->user_model->is_viewable_invoice($invoice_id);
        if(!$is_viewable_invoice){
            redirect('user/invoice');
        }
        $invoice = $this->user_model->get_invoice_by_id($invoice_id)->row_array();
        $room_name = $this->admin_model->get_room_by_id($invoice['room_id'])->row('name');
        $page_data['invoice'] = $invoice;
        $page_data['page_title'] = 'Hóa đơn phòng '.$room_name. ' tháng '.$invoice['month'].' năm '.$invoice['year'];
        $page_data['page_name'] = 'invoice_detail';
        $this->load->view('index', $page_data);
    }

    public function confirm_payment($invoice_id)
    {
        $is_viewable_invoice = $this->user_model->is_viewable_invoice($invoice_id);
        if(!$is_viewable_invoice){
            $this->session->set_flashdata('error', 'Có lỗi xảy ra, vui lòng thử lại!');
            redirect('user/invoice');
        }
        $this->session->set_flashdata('success', 'Gửi yêu cầu thành công!');
        $this->user_model->confirm_payment($invoice_id);
        redirect('user/invoice');
    }

    public function cancel_confirm_payment($invoice_id)
    {
        $is_viewable_invoice = $this->user_model->is_viewable_invoice($invoice_id);
        if(!$is_viewable_invoice){
            $this->session->set_flashdata('error', 'Có lỗi xảy ra, vui lòng thử lại!');
            redirect('user/invoice');
        }
        $this->session->set_flashdata('success', 'Đã hủy yêu cầu!');
        $this->user_model->cancel_confirm_payment($invoice_id);
        redirect('user/invoice');
    }

    public function contract()
    {
        $page_data['contract'] = $this->user_model->get_user_contract()->row_array();
        $page_data['page_title'] = 'contract_info';
        $page_data['page_name'] = 'contract_info';
        $this->load->view('index', $page_data);
    }

    public function account()
    {
        $page_data['user_info'] = $this->admin_model->get_user_by_id($this->session->userdata('user_id'))->row_array();
        $page_data['page_title'] = 'profile';
        $page_data['page_name'] = 'profile';
        $this->load->view('index', $page_data);
    }

    public function edit_profile()
    {
        $this->user_model->edit_profile();
        $this->session->set_flashdata('success', 'Cập nhât thông tin thành công!');
        redirect('user/account');
    }

    public function change_password()
    {
        $page_data['page_title'] = 'change_password';
        $page_data['page_name'] = 'change_password';
        $this->load->view('index', $page_data);
    }

    public function password_change()
    {
        $res = $this->user_model->password_change();
        if(!$res){
            redirect('user/change_password');
        }
        redirect('home/logout');
    }
}
