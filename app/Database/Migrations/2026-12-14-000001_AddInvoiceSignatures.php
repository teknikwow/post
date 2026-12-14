<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddInvoiceSignatures extends Migration
{
    public function up()
    {
        $this->forge->addColumn('invoices', [
            'signature_data'      => ['type' => 'TEXT', 'null' => true],
            'signature_name'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'signature_statement' => ['type' => 'TEXT', 'null' => true],
            'signed_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('invoices', [
            'signature_data',
            'signature_name',
            'signature_statement',
            'signed_at',
        ]);
    }
}
