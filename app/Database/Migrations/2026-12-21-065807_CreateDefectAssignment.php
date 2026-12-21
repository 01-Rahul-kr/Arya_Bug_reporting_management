<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDefectAssignment extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'assignment_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'defect_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'developer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'assigned_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'assigned_at' => [
                'type' => 'DATETIME',
            ],
        ]);

        
        $this->forge->addKey('assignment_id', true);
        $this->forge->addForeignKey(
            'defect_id', 'defects', 'defect_id', 'RESTRICT', 'RESTRICT'
        );

        $this->forge->addForeignKey(
            'developer_id', 'users', 'user_id', 'RESTRICT', 'RESTRICT'
        );

        $this->forge->addForeignKey(
            'assigned_by', 'users', 'user_id', 'RESTRICT', 'RESTRICT'
        );

        
        $this->forge->createTable('defect_assignments');
    }
    

    public function down()
    {
        $this->forge->dropTable('defect_assignments');
    }
}
