<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryItemModel extends Model
{
    protected $table          = 'history_items';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = ['kind', 'year', 'month', 'tag', 'text', 'sort_order'];
}
