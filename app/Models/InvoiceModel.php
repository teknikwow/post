<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table         = 'invoices';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'inquiry_id',
        'invoice_number',
        'quote_notes',
        'quote_published_at',
        'signature_data',
        'signature_name',
        'signature_statement',
        'signed_at',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    public function byInquiry(int $inquiryId): ?array
    {
        return $this->where('inquiry_id', $inquiryId)->first();
    }

    public function withInquiryByNumber(string $invoiceNumber): ?array
    {
        return $this->select('invoices.*, inquiries.name, inquiries.email, inquiries.phone, inquiries.service, inquiries.message AS inquiry_message, inquiries.status AS inquiry_status, inquiries.created_at AS inquiry_created_at')
            ->join('inquiries', 'inquiries.id = invoices.inquiry_id')
            ->where('invoices.invoice_number', $invoiceNumber)
            ->first();
    }

    public function withInquiryById(int $invoiceId): ?array
    {
        return $this->select('invoices.*, inquiries.id AS inquiry_id, inquiries.name, inquiries.email, inquiries.phone, inquiries.service, inquiries.message AS inquiry_message, inquiries.status AS inquiry_status, inquiries.created_at AS inquiry_created_at')
            ->join('inquiries', 'inquiries.id = invoices.inquiry_id')
            ->find($invoiceId);
    }
}
