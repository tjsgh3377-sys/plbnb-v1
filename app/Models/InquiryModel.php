<?php

namespace App\Models;

use CodeIgniter\Model;

class InquiryModel extends Model
{
    protected $table          = 'inquiries';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = ['company', 'name', 'phone', 'email', 'type', 'subject', 'message', 'file_path', 'file_name',
        'agreed_at', 'status', 'memo', 'ip_address'];
}
