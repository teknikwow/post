<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPurchasePriceToProductCatalog extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'purchase_price' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'purchase_price');
    }
}
