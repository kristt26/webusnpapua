<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Decode;
use App\Models\TentangModel;

class Tentang extends BaseController
{
    protected $code;
    protected $tentang;

    public function __construct()
    {
        $this->code = new Decode();
        $this->tentang = new TentangModel();
    }
    public function index()
    {
        $item['title'] = "Tentang";
        return view('admin/tentang', $item);
    }

    public function read() 
    {
        $data = $this->tentang->first();
        return $this->respond(is_null($data) ? false: $data);
    }

    public function post() 
    {
        $param = $this->request->getJSON();
        $item = [
            'sejarah'=>$param->sejarah,
            'visi'=>$param->visi,
            'misi'=>$param->misi,
        ];
        $this->tentang->insert($item);
        $item['id'] = $this->tentang->getInsertID();
        return $this->respondCreated($item);
    }

    public function put() 
    {
        $param = $this->request->getJSON();
        $item = [
            'id'=>$param->id,
            'sejarah'=>$param->sejarah,
            'visi'=>$param->visi,
            'misi'=>$param->misi,
        ];
        $this->tentang->update($param->id, $item);
        return $this->respondUpdated($item);
    }
}
