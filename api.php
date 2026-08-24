<?php

header("Content-Type: application/json; charset=UTF-8");
include "./controllers/Jurusan.php";
include "./controllers/Mahasiswa.php";
$jrs = new Jurusan();
$mhs = new Mahasiswa();

$method = $_SERVER['REQUEST_METHOD'];

function sendResponse($status, $data = NULL){
    http_response_code($status);
    echo json_encode($data);
}

if($method == "GET"){
    $datamhs = $mhs->tampilMahasiswa()->fetch_all(MYSQLI_ASSOC);
    sendResponse(200, $datamhs);
}elseif($method == "POST"){
    $data = json_decode(file_get_contents("php://input"), true);
    $tambah = $mhs->tambahMahasiswa($data['nim'], $data['nama'], $data['kode_jurusan'], $data['gender'], $data['tempat'], $data['tanggal_lahir'], $data['alamat'], $data['email'], $data['no_hp']);
    if($tambah){
        $hasil = "Data berhasil ditambahkan";
        sendResponse(201, $hasil);
    }else{
        $hasil = "Data gagal ditambahkan";
        sendResponse(400, $hasil);
    }
}elseif($method == "PUT"){
    $data = json_decode(file_get_contents("php://input"), true);
    $ubah = $mhs->ubahMahasiswa($data['nim'], $data['nama'], $data['kode_jurusan'], $data['gender'], $data['tempat'], $data['tanggal_lahir'], $data['alamat'], $data['email'], $data['no_hp']);
    if($ubah){
        $hasil = $data['nim'] . " berhasil diubah";
        sendResponse(200, $hasil);
    }else{
        $hasil = $data['nim'] . " gagal diubah";
        sendResponse(400, $hasil);
    }
}elseif($method == "DELETE"){
    $data = json_decode(file_get_contents("php://input"), true);
    $hapus = $mhs->hapusMahasiswa($data['nim']);
    if($hapus){
        $hasil = $data['nim'] . " berhasil dihapus";
        sendResponse(200, $hasil);
    }else{
        $hasil = $data['nim'] . " gagal dihapus";
        sendResponse(400, $hasil);
    }
}else{
    sendResponse(405, "Metode salah.");
}

?>