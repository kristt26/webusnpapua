<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimoniModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'testimoni';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['npm', 'nama', 'pekerjaan', 'testimoni', 'gambar', 'tampil', 'jurusan'];
    
}
