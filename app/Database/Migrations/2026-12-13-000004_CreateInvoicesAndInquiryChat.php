<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInvoicesAndInquiryChat extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'inquiry_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'invoice_number'      => ['type' => 'VARCHAR', 'constraint' => 32],
            'quote_notes'         => ['type' => 'TEXT', 'null' => true],
            'quote_published_at'  => ['type' => 'DATETIME', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('inquiry_id');
        $this->forge->addUniqueKey('invoice_number');
        $this->forge->addForeignKey('inquiry_id', 'inquiries', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('invoices', true);

        foreach ($this->db->table('inquiries')->select('id, created_at')->get()->getResultArray() as $inquiry) {
            $createdAt = $inquiry['created_at'] ?: date('Y-m-d H:i:s');
            $datePart = date('Ymd', strtotime($createdAt) ?: time());
            do {
                $invoiceNumber = 'INV-' . $datePart . '-' . strtoupper(bin2hex(random_bytes(5)));
            } while ($this->db->table('invoices')->where('invoice_number', $invoiceNumber)->countAllResults() > 0);

            $this->db->table('invoices')->insert([
                'inquiry_id'     => $inquiry['id'],
                'invoice_number' => $invoiceNumber,
                'created_at'     => $createdAt,
                'updated_at'     => $createdAt,
            ]);
        }

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'invoice_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => 200],
            'quantity'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'unit_price'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'line_total'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'sort_order'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('invoice_id');
        $this->forge->addForeignKey('invoice_id', 'invoices', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('invoice_items', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'inquiry_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'sender'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'sender_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'message'    => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['inquiry_id', 'id']);
        $this->forge->addForeignKey('inquiry_id', 'inquiries', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('inquiry_messages', true);
    }

    public function down()
    {
        $this->forge->dropTable('inquiry_messages', true);
        $this->forge->dropTable('invoice_items', true);
        $this->forge->dropTable('invoices', true);
    }
}
