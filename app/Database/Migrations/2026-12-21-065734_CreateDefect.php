<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDefect extends Migration
{
    public function up()
    {
        $this->forge->addfield([
            'defect_id' =>[
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'defect_title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'defect_description' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'severity' => [
                'type' => 'ENUM',
                'constraint' => ['blocker', 'critical', 'major', 'minor'],
                'null' => false,
            ],
            'priority' => [
                'type' => 'ENUM',
                'constraint' => ['high', 'medium', 'low'],
                'null' => false,
            ],
            'defect_status' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'New',
                    'Assigned',
                    'In Progress',
                    'Fixed',
                    'Closed',
                    'Reopened',
                    'Duplicate',
                    'Deferred',
                    'Rejected'
                ],
                'default' => 'New',
            ],
            'steps_to_reproduce' => [
                'type' => 'TEXT',
            ],
            'reported_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

        ]);
        $this->forge->addKey('defect_id', true);
         $this->forge->addForeignKey(
            'reported_by','users','user_id', 'CASCADE','RESTRICT'
        );
        $this->forge->createTable('defects');
    }


    public function down()
    {
        $this->forge->dropTable('defects');
    }
}
