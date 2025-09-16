<?php

namespace App\Controllers;

use App\Libraries\Rest;
use App\Models\BeritaModel;
use App\Models\DosenModel;
use App\Models\GaleriModel;
use App\Models\KerjasamaModel;
use App\Models\PengumumanModel;
use App\Models\PmbModel;
use App\Models\ProdiModel;
use App\Models\SambutanModel;
use App\Models\SlideModel;
use App\Models\TentangModel;
use App\Models\TestimoniModel;
use App\Models\VideoModel;
use stdClass;

class Home extends BaseController
{
    protected $slide;
    protected $galeri;
    protected $berita;
    protected $kerjasama;
    protected $prodi;
    protected $pengumuman;
    protected $video;
    protected $pengajar;
    protected $sambutan;
    protected $pmb;
    protected $tentang;
    protected $testimoni;
    protected $conn;

    public function __construct()
    {
        $this->slide = new SlideModel();
        $this->galeri = new GaleriModel();
        $this->berita = new BeritaModel();
        $this->kerjasama = new KerjasamaModel();
        $this->prodi = new ProdiModel();
        $this->pengumuman = new PengumumanModel();
        $this->video = new VideoModel();
        $this->pengajar = new DosenModel();
        $this->sambutan = new SambutanModel();
        $this->pmb = new PmbModel();
        $this->tentang = new TentangModel();
        $this->testimoni = new TestimoniModel();
        $this->conn = \Config\Database::connect();
    }
    public function index(): string
    {
        $data['sambutan'] = $this->sambutan->first();
        // $data['testimoni'] = $this->testimoni->countAllResults() == null ? [] : $this->testimoni->where('tampil', '1')->findAll();
        $data['testimoni'] = $this->conn->query("SELECT * FROM testimoni WHERE tampil='1' order by rand() limit 10")->getResult();
        $data['pmb'] = $this->pmb->where('tampil', '1')->first();
        $data['slide'] = $this->slide->where('tampil', '1')->first();
        // $data['galeri'] = $this->galeri->where('tampil', '1')->findAll(6);
        $data['galeri'] = $this->conn->query("SELECT * FROM galeri order by rand() limit 12")->getResult();
        $data['berita'] = $this->berita->where('publish', '1')->orderBy('tanggal', 'desc')->findAll(3);
        $data['kerjasama'] = $this->kerjasama->where('tampil', '1')->findAll();
        $data['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $data['pengumuman'] = $this->pengumuman->where('tanggal>=', date("Y-m-d"))->orderBy('tanggal', 'desc')->findAll(3);
        $data['video'] = $this->video->where('tampil', '1')->findAll(3);
        $data['pengajar'] = $this->pengajar->select('dosen.*, prodi.prodi')->join('prodi', 'prodi.id=dosen.prodi_id', 'LEFT')->where('dosen.tampil', '1')->findAll();
        return view('home', $data);
    }
    public function page(): string
    {
        return view('home1');
    }

    public function berita(): string
    {
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $item['berita'] = $this->berita->select('judul, gambar, tanggal')->where('publish', '1')->orderBy('tanggal', 'desc')->findAll();
        $item['data'] = (object) ['judul' => 'Daftar Berita'];
        $item['title'] = "Berita";
        return view('berita', $item);
    }

    public function detail_berita($id): string
    {
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $item['data'] = $this->berita->where('id', $id)->first();
        $item['title'] = "Berita";
        return view('detail_berita', $item);
    }

    public function detail_pengumuman($id): string
    {
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $item['data'] = $this->pengumuman->where('id', $id)->first();
        $item['title'] = "Pengumuman";
        return view('detail_pengumuman', $item);
    }
    public function sambutan()
    {
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $item['data'] = (object) ['judul' => 'Sambutan Rektor'];
        $item['sambutan'] = $this->sambutan->first();
        $item['title'] = "Sambutan Rektor";
        return view('sambutan', $item);
    }

    public function sejarah()
    {
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $item['data'] = (object) ['judul' => 'Sejarah'];
        $item['sejarah'] = $this->tentang->first();
        $item['title'] = "Sambutan Rektor";
        return view('sejarah', $item);
    }

    public function pages()
    {
        $rest = new Rest();
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $item['itemProdi'] =$this->prodi->where('link', $this->request->getVar('act'))->first() ;
        $item['sejarah'] = $this->tentang->first();
        $item['title'] = $item['itemProdi']->prodi;
        $item['data'] = (object) ['judul' => "Profile Program Studi ".$item['itemProdi']->prodi];
        $item['kurikulum'] = $rest->getDetailKurikulum($item['itemProdi']->kurikulum);
        return view('pages', $item);
    }

    public function visi_misi()
    {
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $item['data'] = (object) ['judul' => 'Visi dan Misi'];
        $item['visi_misi'] = $this->tentang->first();
        $item['title'] = "Visi dan Misi";
        return view('visi_misi', $item);
    }

    public function contact(): string
    {
        $item['prodi'] = $this->prodi->where('tampil', '1')->findAll();
        $set = new stdClass();
        $set->judul = "CONTACT US";
        $item['data'] = $set;
        $item['title'] = "Contact Us";
        return view('contact', $item);
    }
}
