<?php

class Database {

    public $conn;

    public function connect(){

        $this->conn = new mysqli(
            "localhost",
            "root",
            "",
            "sekolah"
        );

        if($this->conn->connect_error){
            die("Koneksi gagal");
        }

        return $this->conn;
    }
}

?>