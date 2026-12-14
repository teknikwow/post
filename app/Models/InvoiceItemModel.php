<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceItemModel extends Model
{
    protected $table         = 'invoice_items';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'invoice_id',
        'description',
        'quantity',
        'unit_price',
        'line_total',
        'sort_order',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    public function forInvoice(int $invoiceId): array
    {
        return $this->where('invoice_id', $invoiceId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
