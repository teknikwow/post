<?php

namespace App\Models;

use CodeIgniter\Model;

class InquiryMessageModel extends Model
{
    protected $table         = 'inquiry_messages';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'inquiry_id',
        'sender',
        'sender_name',
        'message',
    ];
    protected $useTimestamps = true;
    protected $returnType    = 'array';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public function forInquiry(int $inquiryId): array
    {
        return $this->where('inquiry_id', $inquiryId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function afterId(int $inquiryId, int $messageId): array
    {
        return $this->where('inquiry_id', $inquiryId)
            ->where('id >', $messageId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
