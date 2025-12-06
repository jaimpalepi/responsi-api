<?php
namespace App\Controllers;
use App\Models\MKomputer;
use Config\Services;

class KomputerController extends RestfulController{
    public function create(){
        $request = Services::request();
        $data = [
        'nama' => $request->getVar('nama'),
        'harga' => $request->getVar('harga'),
        'jumlah' => $request->getVar('jumlah'),
        'tanggal_masuk' => $request->getVar('tanggal_masuk')
        ];
        $model = new MKomputer();
        $model->insert($data);
        $produk = $model->find($model->getInsertID());
        return $this->responseHasil(200, true, $produk);
    }
    public function list(){
        $model = new MKomputer();
        $produk = $model->findAll();
        return $this->responseHasil (200, true, $produk);
    }
    public function detail($id){
        $model = new MKomputer();
        $produk = $model->find($id);
        return $this->responseHasil(200, true, $produk);
    }
    public function ubah($id){
        $request = Services::request();
        $data = [
        'nama' => $request->getVar('nama'),
        'harga' => $request->getVar('harga'),
        'jumlah' => $request->getVar('jumlah'),
        'tanggal_masuk' => $request->getVar('tanggal_masuk')
        ];
        $model = new MKomputer();
        $model->update($id, $data);
        $produk = $model->find($id);
        return $this->responseHasil(200, true, $produk);
    }
    public function hapus($id){
        $model = new MKomputer();
        $produk = $model->delete($id);
        return $this->responseHasil(200, true, $produk);
    }
}