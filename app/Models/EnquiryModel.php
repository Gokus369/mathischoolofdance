<?php

namespace App\Models;

use CodeIgniter\Model;

class EnquiryModel extends Model
{
    protected $table         = 'enquiries';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'email', 'phone', 'dance_style', 'age_group', 'message', 'is_read', 'ip_address'];

    public function unreadCount(): int
    {
        return $this->where('is_read', 0)->countAllResults();
    }
}
