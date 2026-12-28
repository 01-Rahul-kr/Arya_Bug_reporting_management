<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AllowNullUserPassword extends Migration
{
    public function up()
    {
         $this->forge->modifyColumn('users', [
            'user_password' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
      $this->forge->modifyColumn('users', [
            'user_password' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
        ]);
    }
}