<?php
class Koneksi {
    protected $koneksi;

    public function __construct() {
        $this->koneksi();
    }

    protected function koneksi() {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db   = "uts_db";

        $this->koneksi = new mysqli($host, $user, $pass, $db);

        if ($this->koneksi->connect_error) {
            die("Koneksi gagal: " . $this->koneksi->connect_error);
        }
    }
}
?>