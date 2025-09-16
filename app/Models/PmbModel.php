<?php

namespace App\Models;

use CodeIgniter\Model;

class PmbModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'pmb';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['gambar', 'tampil'];
    
}
