<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToDefectAssignment extends Migration
{
    public function up()
    {
     $this->forge->addColumn('defect_assignments', [
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('defect_assignments', 'deleted_at');
    }
}
