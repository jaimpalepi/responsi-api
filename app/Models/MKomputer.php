<?php

namespace App\Models;
use CodeIgniter\Model;

class MKomputer extends Model{
    protected $table = 'komputer';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'harga', 'jumlah', 'tanggal_masuk'];
}