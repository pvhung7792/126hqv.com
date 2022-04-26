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

    function get_all_user()
    {   
        $this->db->select('users.*, rooms.name as room_name')->from('users')->join('rooms', 'users.room_id = rooms.id');
        $this->db->where('users.role_id', 2);
        return $this->db->get();
    }

    function add_user()
    {
        $data['name'] = html_escape($this->input->post('name'));
        $data['email'] = html_escape($this->input->post('email'));
        $data['id_number'] = html_escape($this->input->post('id_number'));
        $data['phone'] = html_escape($this->input->post('phone'));
        $data['role_id'] = 2;
        $data['room_id'] = $this->input->post('room_id');
        $data['password'] = sha1(html_escape($this->input->post('password')));

        $this->db->insert('users', $data);
    }

    function edit_user($user_id)
    {
        $data['name'] = html_escape($this->input->post('name'));
        $data['email'] = html_escape($this->input->post('email'));
        $data['id_number'] = html_escape($this->input->post('id_number'));
        $data['phone'] = html_escape($this->input->post('phone'));
        $data['room_id'] = $this->input->post('room_id');

        $this->db->where('id', $user_id);
        $this->db->update('users', $data);
    }

    function delete_user($user_id)
    {
        $this->db->where('id', $user_id);
        $this->db->delete('users');
    }

    function get_user_by_id($user_id)
    {
        $this->db->where('role_id', 2);
        $this->db->where('id', $user_id);
        return $this->db->get('users');
    }
}