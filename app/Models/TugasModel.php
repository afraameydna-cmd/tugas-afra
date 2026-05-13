<?php

namespace App\Models;

use CodeIgniter\Model;

class TugasModel extends Model
{
    protected $table = 'tugas';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'urutan',
        'mata_kuliah',
        'deskripsi'
    ];
}