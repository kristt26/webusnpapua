<?php

namespace App\Controllers;

use App\Libraries\Rest;
use App\Models\ProdiModel;

class Pages extends BaseController
{
    function index() : string {
        $prodi = new ProdiModel();
        $rest = new Rest();
        $data['prodi'] = $prodi->where('link', $this->request->getVar('act'))->first() ;
        $data['kurikulum'] = $rest->getDetailKurikulum($data['prodi']->kurikulum);
        return view('pages');
    }
}
