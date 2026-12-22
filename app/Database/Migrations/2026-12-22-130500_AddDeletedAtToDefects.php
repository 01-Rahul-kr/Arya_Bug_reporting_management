<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToDefects extends Migration
{
    public function up()
    {
        $this->forge->addColumn('defects', ['deleted_at' => ['type' => 'DATETIME','null' => true,],]);
    }

    public function down()
    {
        $this->forge->dropColumn('defects', 'deleted_at');
    }
}
