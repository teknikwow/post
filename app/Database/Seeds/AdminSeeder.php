<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('admin_users')->countAllResults() > 0) {
            return;
        }

        $email = trim((string) env('ADMIN_INITIAL_EMAIL', ENVIRONMENT === 'production' ? '' : 'admin@teknik.id'));
        $password = (string) env('ADMIN_INITIAL_PASSWORD', ENVIRONMENT === 'production' ? '' : 'ubah-segera-123');
        $name = trim((string) env('ADMIN_INITIAL_NAME', 'Administrator'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || $name === '') {
            throw new \RuntimeException('Set a valid ADMIN_INITIAL_EMAIL, ADMIN_INITIAL_PASSWORD, and ADMIN_INITIAL_NAME before seeding the first admin user.');
        }

        $this->db->table('admin_users')->insert([
            'name'                  => $name,
            'email'                 => $email,
            'password_hash'         => password_hash($password, PASSWORD_DEFAULT),
            'must_change_password'  => 1,
        ]);
    }
}
