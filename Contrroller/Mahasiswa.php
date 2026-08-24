<?php
require_once './config/Koneksi.php';

class Mahasiswa extends Koneksi {

    private $tabel = "mahasiswa";

    public function tambahMahasiswa($nim, $nama, $kode_jurusan, $gender, $tempat, $tanggal_lahir, $alamat, $email, $no_hp) {
        $querMaha = "INSERT INTO $this->tabel (nim, nama, kode_jurusan, gender, tempat, tanggal_lahir, alamat, email, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->koneksi->prepare($querMaha);
        $stmt->bind_param("issssssss", $nim, $nama, $kode_jurusan, $gender, $tempat, $tanggal_lahir, $alamat, $email, $no_hp);
        return $stmt->execute();
    }

    public function tampilMahasiswa() {
        $querMaha = "SELECT m.*, j.nama_jurusan FROM $this->tabel m JOIN jurusan j ON m.kode_jurusan = j.kode_jurusan";
        return $this->koneksi->query($querMaha);
    }

    public function deteksiId($nim) {
        $querMaha = "SELECT * FROM $this->tabel WHERE nim = ?";
        $stmt = $this->koneksi->prepare($querMaha);
        $stmt->bind_param("i", $nim);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function ubahMahasiswa($nim, $nama, $kode_jurusan, $gender, $tempat, $tanggal_lahir, $alamat, $email, $no_hp) {
        $querMaha = "UPDATE $this->tabel SET nama = ?, kode_jurusan = ?, gender = ?, tempat = ?, tanggal_lahir = ?, alamat = ?, email = ?, no_hp = ? WHERE nim = ?";
        $stmt = $this->koneksi->prepare($querMaha);
        $stmt->bind_param("ssssssssi", $nama, $kode_jurusan, $gender, $tempat, $tanggal_lahir, $alamat, $email, $no_hp, $nim);
        return $stmt->execute();
    }

    public function hapusMahasiswa($nim) {
        $querMaha = "DELETE FROM $this->tabel WHERE nim = ?";
        $stmt = $this->koneksi->prepare($querMaha);
        $stmt->bind_param("i", $nim);
        return $stmt->execute();
    }
}

?>