<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddResolvedByToDefects extends Migration
{
    public function up()
    {
        $this->forge->addColumn('defects', [
            'resolved_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('defects', 'resolved_by');
    }
}
