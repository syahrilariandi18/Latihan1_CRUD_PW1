<?php
namespace src\controller;
require_once __DIR__ .'/../model/MahasiswaModel.php';

use src\model\MahasiswaModel;

class MahasiswaController{
    private $model;
    
    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function ListMahasiswa() {
        $data = $this->model->getAll();
        include __DIR__ . '/../view/mahasiswa/list.php';
    }   

    public function FormTambah()
    {
        include __DIR__ . '/../view/mahasiswa/tambah.php';
    }

    public function InputData()
    {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nim = trim($_POST['nim']);
        $nama = trim($_POST['nama']);
        $tempat_lahir = trim($_POST['tempat_lahir']);
        $tgl_lahir = trim($_POST['tgl_lahir']);
        $jenis_kelamin = trim($_POST['jenis_kelamin']);
        $tlpn = trim($_POST['tlpn']);
        $alamat = trim($_POST['alamat']);

        if (
            empty($nim) || empty($nama) || empty($tempat_lahir) ||
            empty($tgl_lahir) || empty($jenis_kelamin) ||
            empty($tlpn) || empty($alamat)
        ) {
            header("Location: ?page=mahasiswa&action=tambah&status=input_error");
            exit;
        }

        $cek = $this->model->getByNim($nim);
        if ($cek) {
            header("Location: ?page=mahasiswa&action=tambah&status=input_duplicate");
            exit;
        }

        $insert = $this->model->insertData(
            $nim, $nama, $tempat_lahir, $tgl_lahir, $jenis_kelamin, $tlpn, $alamat
        );

        if ($insert) {
            header("Location: ?page=mahasiswa&action=list&status=input_success");
        } else {
            header("Location: ?page=mahasiswa&action=list&status=input_error");
        }
        exit;
    }
    }

    public function FormEdit($nim)
    {
        if (!$nim) {
            header("Location: ?page=mahasiswa&action=list");
            exit;
        }
        $data = $this->model->getByNim($nim);
        if (!$data) {
            header("Location: ?page=mahasiswa&action=list&status=edit_error");
            exit;
        }
        include __DIR__ . '/../view/mahasiswa/edit.php';
    }

    public function UpdateData()
    {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nim = trim($_POST['nim']);
        $nama = trim($_POST['nama']);
        $tempat_lahir = trim($_POST['tempat_lahir']);
        $tgl_lahir = trim($_POST['tgl_lahir']);
        $jenis_kelamin = trim($_POST['jenis_kelamin']);
        $tlpn = trim($_POST['tlpn']);
        $alamat = trim($_POST['alamat']);

        if (
            empty($nim) || empty($nama) || empty($tempat_lahir) ||
            empty($tgl_lahir) || empty($jenis_kelamin) ||
            empty($tlpn) || empty($alamat)
        ) {
            header("Location: ?page=mahasiswa&action=edit&nim={$nim}&status=edit_error");
            exit;
        }

        $update = $this->model->updateData($nim, $nama, $tempat_lahir, $tgl_lahir, $jenis_kelamin, $tlpn, $alamat);

        if ($update) {
           header("Location: ?page=mahasiswa&action=list&status=edit_success");
        } else {
            header("Location: ?page=mahasiswa&action=list&status=edit_error");
        }
        exit;
    }
    }

    public function HapusData($nim)
    {
    if (!$nim) {
        echo "NIM tidak ditemukan.";
        return;
    }

    $hapus = $this->model->deleteData($nim);

    if ($hapus) {
        header("Location: ?page=mahasiswa&action=list&status=delete_success");
    exit;
    } else {
        header("Location: ?page=mahasiswa&action=list&status=delete_error");
    }
    exit;
    }

}