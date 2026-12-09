<?php
class Database{
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $database = "trantruongminhhoa_mydb2";
    public function getConnection(){
        $conn = new mysqli(
            $this -> host,
            $this->username,
            $this->password,
            $this->database);
        if ($conn->connect_errno){
            die("Ket noi csdl that bai: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    }

}