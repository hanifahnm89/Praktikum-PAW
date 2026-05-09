<?php

class Mahasiswa {
    public $nim;
    public $nama;
    public $prodi;

    public function __construct($nim, $nama, $prodi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
    }

    public function kuliah() {
        echo "$this->nama sedang mengikuti perkuliahan.<br>";
    }

    public function ujian() {
        echo "$this->nama sedang menempuh ujian prodi $this->prodi.<br>";
    }

    public function praktikum() {
        echo "Mahasiswa dengan NIM $this->nim sedang praktikum.<br>";
    }
}

$mhs1 = new Mahasiswa ("1234", "Hanifah", "Teknik Informatika");
$mhs2 = new Mahasiswa ("4321", "Budi", "Sistem Informasi");

$mhs1->kuliah();
$mhs1->praktikum();
$mhs1->ujian();
echo "<br>";
$mhs2->kuliah();
$mhs2->praktikum();
$mhs2->ujian();
?>