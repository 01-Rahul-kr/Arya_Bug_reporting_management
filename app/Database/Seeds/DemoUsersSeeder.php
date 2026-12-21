<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'user_name'     => 'Test Engineer',
                'user_email'    => 'tester@bugtrack.com',
                'user_password' => password_hash('Test@123', PASSWORD_DEFAULT),
                'user_role'     => 'tester'
            ],
            [
                'user_name'     => 'Developer',
                'user_email'    => 'developer@bugtrack.com',
                'user_password' => password_hash('Dev@123', PASSWORD_DEFAULT),
                'user_role'     => 'developer'
            ],
            [
                'user_name'     => 'Team Lead',
                'user_email'    => 'lead@bugtrack.com',
                'user_password' => password_hash('Lead@123', PASSWORD_DEFAULT),
                'user_role'     => 'lead'
            ]
        ];

        foreach ($users as $user) {

            $existingUser = $this->db->table('users')
                ->where('user_email', $user['user_email'])
                ->countAllResults();

            if ($existingUser == 0) {
                $this->db->table('users')->insert($user);
            }
        }

        echo "Demo users created successfully!";
    }
}
