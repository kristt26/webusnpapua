<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Decode;
use App\Models\SambutanModel;

class Sambutan extends BaseController
{
    protected $code;
    protected $sambutan;

    public function __construct()
    {
        $this->code = new Decode();
        $this->sambutan = new SambutanModel();
    }
    public function index()
    {
        $item['title'] = "Sambutan Rektor";
        return view('admin/sambutan', $item);
    }

    public function read() 
    {
        $data = $this->sambutan->first();
        return $this->respond(is_null($data) ? false: $data);
    }

    public function post() 
    {
        $param = $this->request->getJSON();
        $item = [
            'short_text'=>$param->short_text,
            'isi'=>$param->isi,
            'gambar'=>$this->code->decodebase64($param->berkas->base64,'pengajar')
        ];
        $this->sambutan->insert($item);
        $item['id'] = $this->sambutan->getInsertID();
        return $this->respondCreated($item);
    }

    public function put() 
    {
        $param = $this->request->getJSON();
        $item = [
            'id'=>$param->id,
            'short_text'=>$param->short_text,
            'isi'=>$param->isi,
        ];
        if(isset($param->berkas)){
            unlink('assets/berkas/pengajar/'.$param->gambar);
            $item['gambar'] = $this->code->decodebase64($param->berkas->base64,'pengajar');
        }
        $this->sambutan->update($param->id, $item);
        return $this->respondUpdated($item);
    }

    public function delete($id) 
    {
        $item = $this->pengajar->where('id', $id)->first();
        $this->pengajar->delete($id);
        unlink('assets/berkas/pengajar/'.$item->gambar);
        return $this->respondDeleted(true);
    }
}
