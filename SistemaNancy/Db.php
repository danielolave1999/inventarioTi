<?php

class Db{
    private $host = '10.7.120.72';
    private $db = 'm_rim';
    private $user = 'rim';
    private $password = 'rim_7222';
    protected function pdo_Connect(){
        $dsn = "mysql:host=$this->host;dbname=$this->db;charset=UTF8";
        $pdo = new PDO($dsn, $user, $password);
        return $pdo;
    }
    protected function my_Connect(){
        $conn = new mysqli($this->host, $this->user, $this->password, $this->db);
        return $conn;
    }
}

class Test extends Db{
    public function conectar(){
        if($this->my_Connect()){
        }
    }
}

$miClase = new Test();
$miClase->conectar();