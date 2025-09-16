<?php

namespace App\Models;

use CodeIgniter\Model;

class SambutanModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'sambutan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['short_text', 'isi', 'gambar'];
    
}
