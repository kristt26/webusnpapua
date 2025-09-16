<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Decode;
use App\Models\TestimoniModel;

class Testimoni extends BaseController
{
    protected $code;
    protected $testimoni;

    public function __construct()
    {
        $this->code = new Decode();
        $this->testimoni = new TestimoniModel();
    }
    public function index()
    {
        $item['title'] = "Testimoni";
        return view('admin/testimoni', $item);
    }

    public function read() 
    {
        $data = $this->testimoni->findAll();
        foreach ($data as $key => $value) {
            $value->tampil = $value->tampil == '1' ? true : false; 
        }
        return $this->respond($data);
    }

    public function post() 
    {
        $param = $this->request->getJSON();
        $item = [
            'npm'=>$param->npm,
            'nama'=>$param->nama,
            'pekerjaan'=>$param->pekerjaan,
            'testimoni'=>$param->testimoni,
            'gambar'=>$this->code->decodebase64($param->berkas->base64,'prodi'),
            'tampil'=>false,
        ];
        $this->testimoni->insert($item);
        $item['id'] = $this->testimoni->getInsertID();
        return $this->respondCreated($item);
    }

    public function put() 
    {
        $param = $this->request->getJSON();
        $item = [
            'id'=>$param->id,
            'npm'=>$param->npm,
            'nama'=>$param->nama,
            'pekerjaan'=>$param->pekerjaan,
            'testimoni'=>$param->testimoni,
            'gambar'=>$param->gambar,
            'tampil'=>$param->tampil,
        ];
        if(isset($param->berkas)){
            if(!is_null($param->gambar)) unlink('assets/berkas/mahasiswa/'.$param->gambar);
            $item['gambar'] = $this->code->decodebase64($param->berkas->base64,'prodi');
        }
        $this->testimoni->update($param->id, $item);
        return $this->respondUpdated($item);
    }

    public function delete($id) 
    {
        $item = $this->testimoni->where('id', $id)->first();
        $this->testimoni->delete($id);
        if(!is_null($item->gambar)) unlink('assets/berkas/mahasiswa/'.$item->gambar);
        return $this->respondDeleted(true);
    }
}
