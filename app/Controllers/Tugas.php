<?php

namespace App\Controllers;

use App\Models\TugasModel;

class Tugas extends BaseController
{
    public function index()
    {
        $model = new TugasModel();

        $data['tugas'] = $model->findAll();

        return view('tugas', $data);
    }

    public function simpan()
    {
        $model = new TugasModel();

        $data = [
            'urutan'       => $this->request->getPost('urutan'),
            'mata_kuliah'  => $this->request->getPost('mata_kuliah'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
        ];

        $model->insert($data);

        return redirect()->to('/tugas');
    }

    public function hapus($id)
    {
        $model = new TugasModel();

        $model->delete($id);

        return redirect()->to('/tugas');
    }
}