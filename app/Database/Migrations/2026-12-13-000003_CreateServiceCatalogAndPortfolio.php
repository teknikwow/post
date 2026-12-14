<?php

namespace App\Database\Migrations;

use App\Libraries\ServiceCatalog;
use CodeIgniter\Database\Migration;

class CreateServiceCatalogAndPortfolio extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'slug'              => ['type' => 'VARCHAR', 'constraint' => 120],
            'name'              => ['type' => 'VARCHAR', 'constraint' => 100],
            'short_description' => ['type' => 'VARCHAR', 'constraint' => 500],
            'description'       => ['type' => 'TEXT'],
            'icon'              => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'network'],
            'sort_order'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('sort_order');
        $this->forge->createTable('service_categories', true);

        $catalog = ServiceCatalog::all();
        $order = 0;
        foreach ($catalog as $slug => $service) {
            $this->db->table('service_categories')->insert([
                'slug'              => $slug,
                'name'              => $service['name'],
                'short_description' => $service['short'],
                'description'       => $service['description'],
                'icon'              => $service['icon'],
                'sort_order'        => $order,
            ]);
            $order += 10;
        }

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'  => ['type' => 'TEXT'],
            'location'     => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'completed_at' => ['type' => 'DATE', 'null' => true],
            'image_path'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('category_id');
        $this->forge->addForeignKey('category_id', 'service_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('portfolio_projects', true);
    }

    public function down()
    {
        $this->forge->dropTable('portfolio_projects', true);
        $this->forge->dropTable('service_categories', true);
    }
}
