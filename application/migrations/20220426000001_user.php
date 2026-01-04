<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_User extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'int',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ),
            'user_id' => array(
                'type' => 'int',
                'constraint' => 11,
                'unsigned' => true,
            ),
            'room_id' => array(
                'type' => 'int',
                'constraint' => 11,
                'unsigned' => true,
            ),
            'note' => array(
                'type' => 'text'
            ),
            'note' => array(
                'type' => 'text'
            ),
            'date_start' => array(
                'type' => 'datetime',
                'null' => TRUE
            ),
            'date_end' => array(
                'type' => 'datetime',
                'null' => TRUE
            ),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('contracts');

        $this->dbforge->add_column('users', array('is_delete' => array('type' => 'int', 'default' => 0)));
    }

    public function down()
    {
    }
}
