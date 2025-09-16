<?php

namespace App\Models;

use CodeIgniter\Model;

class TentangModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'tentang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['sejarah', 'visi', 'misi'];
    
}
