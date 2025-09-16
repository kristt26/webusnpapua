<?php

namespace App\Controllers;

use App\Models\BeritaModel;
use App\Models\ProdiModel;
use App\Models\TestimoniModel;
use CodeIgniter\Files\File;

class Testimoni extends BaseController
{
    protected $prodi;
    protected $testimoni;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->prodi = new ProdiModel();
        $this->testimoni = new TestimoniModel();
    }
    public function index(): string
    {
        $data['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $data['data'] = (object) ['judul' => 'Daftarkan Testimoni Disini'];
        $data['title'] = "Testimoni";
        $data['errors'] = [];
        return view('testimoni', $data);
    }

    public function simpan()
    {
        $param = $this->request->getPost();
        $validationRule = [
            'gambar' => [
                'label' => 'Image File',
                'rules' => [
                    'uploaded[gambar]',
                    'is_image[gambar]',
                    'mime_in[gambar,image/jpg,image/jpeg,image/gif,image/png,image/webp]',
                    'max_size[gambar,2000]'
                ],
            ],
        ];
        if (!$this->validate($validationRule)) {

            $data['prodi'] = $this->prodi->where('tampil', '1')->findAll();
            $data['data'] = (object) ['judul' => 'Daftarkan Testimoni Disini'];
            $data['title'] = "Testimoni";
            $data['errors'] = $this->validator->getErrors();
            return view('testimoni', $data);
        }
        $testimoni = $this->testimoni->where('npm', $param['npm'])->countAllResults();
        if($testimoni>0) {
            $data['prodi'] = $this->prodi->where('tampil', '1')->findAll();
            $data['data'] = (object) ['judul' => 'Daftarkan Testimoni Disini'];
            $data['title'] = "Testimoni";
            $set = $this->testimoni->where('npm', $param['npm'])->first();
            $data['errors'] = ['Anda telah mengisi testimoni: <strong>'.$set->testimoni.'</strong>'];
            return view('testimoni', $data);
        }else{
            $img = $this->request->getFile('gambar');
            if (!$img->hasMoved()) {
                $img->move('../'.WRITEPATH . '/assets/berkas/mahasiswa', $img->getRandomName(), true);
                $param['gambar'] = $img->getName();
                $param['tampil'] = false;
                $this->testimoni->insert($param);
                $data['prodi'] = $this->prodi->where('tampil', '1')->findAll();
                $data['data'] = (object) ['judul' => 'Daftarkan Testimoni Disini'];
                $data['title'] = "Testimoni";
                $data['uploaded_fileinfo'] = [
                    'name' =>  $img->getName(),
                    'type'  => $img->getClientMimeType()
                ];
                return view('testimoni', $data);
            }
        }

        $data = ['errors' => 'The file has already been moved.'];

        return view('upload_form', $data);
    }
}
