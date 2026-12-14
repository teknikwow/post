<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhoneToAdminUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('admin_users', [
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 25,
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('admin_users', 'phone');
    }
}
