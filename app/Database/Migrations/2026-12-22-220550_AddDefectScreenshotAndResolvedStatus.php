<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDefectScreenshotAndResolvedStatus extends Migration
{
    public function up()
    {
        $this->forge->addColumn('defects', [
            'screenshot_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ]);

        $this->forge->modifyColumn('defects', [
            'defect_status' => [
                'type' => 'ENUM',
                'constraint' => [
                    'New',
                    'Assigned',
                    'In Progress',
                    'Fixed',
                    'Resolved',
                    'Closed',
                    'Reopened',
                    'Duplicate',
                    'Deferred',
                    'Rejected',
                ],
                'default' => 'New',
            ],
        ]);
    }

    public function down()
    {
        $this->db->table('defects')
            ->where('defect_status', 'Resolved')
            ->update(['defect_status' => 'Fixed']);

        $this->forge->modifyColumn('defects', [
            'defect_status' => [
                'type' => 'ENUM',
                'constraint' => [
                    'New',
                    'Assigned',
                    'In Progress',
                    'Fixed',
                    'Closed',
                    'Reopened',
                    'Duplicate',
                    'Deferred',
                    'Rejected',
                ],
                'default' => 'New',
            ],
        ]);

        $this->forge->dropColumn('defects', 'screenshot_path');
    }
}
