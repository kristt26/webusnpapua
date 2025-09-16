<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Decode;
use App\Models\PmbModel;

class Pmb extends BaseController
{
    protected $code;
    protected $pmb;

    public function __construct()
    {
        $this->code = new Decode();
        $this->pmb = new PmbModel();
    }
    public function index()
    {
        $item['title'] = "PMB";
        return view('admin/pmb', $item);
    }

    public function read() 
    {
        $data = $this->pmb->findAll();
        foreach ($data as $key => $value) {
            $value->tampil = $value->tampil == '1' ? true : false; 
        }
        return $this->respond($data);
    }

    public function post() 
    {
        $param = $this->request->getJSON();
        $item = [
            'gambar'=>$this->code->decodebase64($param->berkas->base64,'pmb'),
            'tampil'=>false,
        ];
        $this->pmb->insert($item);
        $item['id'] = $this->pmb->getInsertID();
        return $this->respondCreated($item);
    }

    public function put() 
    {
        $param = $this->request->getJSON();
        $item = [
            'id'=>$param->id,
            'gambar'=>$param->gambar,
            'tampil'=>$param->tampil,
        ];
        if(isset($param->berkas)){
            if(!is_null($param->gambar)) unlink('assets/berkas/pmb/'.$param->gambar);
            $item['gambar'] = $this->code->decodebase64($param->berkas->base64,'pmb');
        }
        $this->pmb->update($param->id, $item);
        return $this->respondUpdated($item);
    }

    public function delete($id) 
    {
        $item = $this->pmb->where('id', $id)->first();
        $this->pmb->delete($id);
        unlink('assets/berkas/pmb/'.$item->gambar);
        return $this->respondDeleted(true);
    }
}
