<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToServiceCategories extends Migration
{
    public function up()
    {
        $this->forge->addColumn('service_categories', [
            'image_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('service_categories', 'image_path');
    }
}
