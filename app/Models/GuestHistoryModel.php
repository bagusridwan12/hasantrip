<?php

namespace App\Models;

use CodeIgniter\Model;

class GuestHistoryModel extends Model
{
    protected $table            = 'guest_histories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'image', 'description'
    ];
}
