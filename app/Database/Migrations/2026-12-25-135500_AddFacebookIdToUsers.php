<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFacebookIdToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'facebook_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'unique'     => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'facebook_id');
    }
}
