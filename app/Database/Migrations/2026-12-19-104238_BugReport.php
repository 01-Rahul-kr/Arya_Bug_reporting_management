<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BugReport extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'bug_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'bug_title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'severity' => [
                'type' => 'ENUM',
                'constraint' => ['low', 'medium', 'high'],
                'null' => false,
            ],
            'priority' => [
                'type' => 'ENUM',
                'constraint' => ['p1', 'p2', 'p3'],
                'null' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Open', 'Fixed', 'Closed', 'Reopened'],
                'null' => false,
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

        $this->forge->addPrimaryKey('bug_id');
        $this->forge->createTable('bug_reports');
    }

    public function down()
    {
        $this->forge->dropTable('bug_reports');
    }
}