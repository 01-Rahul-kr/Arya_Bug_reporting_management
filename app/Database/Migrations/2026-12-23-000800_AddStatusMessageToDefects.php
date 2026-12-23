<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusMessageToDefects extends Migration
{
    public function up()
    {
        $this->forge->addColumn('defects', [
            'status_message' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('defects', 'status_message');
    }
}
