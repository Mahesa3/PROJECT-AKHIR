<?php
    header('Content-Type: application/json');
    //class helper
    class APIhelper{
        public $hostname;
        public $username;
        public $code;
        public $db;
        #fungsi yang digunakan untuk menjalankan program awal(setup)
        function __construct($host,$user,$pass,$db){
            $this->hostname = $host;
            $this->username = $user;
            $this->code = $pass;
            $this->db = $db;
            $this->BuildDb();
        }
        #fungsi koneksi utama
        function connectedDB(){
            return mysqli_connect($this->hostname,$this->username,$this->code,$this->db,3306);
        }
        function BuildDb(){
            $this->Buildstruct();
        }
        function Buildstruct(){
            #tb
            mysqli_query($this->connectedDB(),"CREATE TABLE IF NOT EXISTS Dokumen(IDproduk int AUTO_INCREMENT PRIMARY KEY NOT NULL,Barang TEXT NOT NULL,Harga int,Jumlah int)");
        }
        //fungsi insert,update,delete(DML)
        function WriteData($SQL){
            //test koneksi Database
            $conn = $this->connectedDB();
            if($conn){
                try {
                    $data = mysqli_query($conn,$SQL);#POST
                    if (!$data) {
                        return "{'error': 'sudah ada'}";
                    }
                    else{
                        return "{'sttus':'ok'}";
                    }
                }catch (Throwable $th) {
                    //throw $th;
                    echo $th->getMessage();
                }
            }
        }
        function Readable($SQL){
             //test koneksi Database
             $conn = $this->connectedDB();
             if($conn){
                $ex = mysqli_query($conn,$SQL);
                $data=[];#buat nyimpen data dari db
                #melakukan pengisian data ke variable $data
                foreach(mysqli_fetch_assoc($ex) as $row){
                    array_push($data,$row);#push data db ke variable
                }
                return json_encode($data);#membuat variabel jadi json / archive untuk di kirim ke semua jenis app client
             }
        }
    }
    //reciver data
    if(isset($_POST['kunci'])==231){
        //ambil data dari JSON
        $id = $_POST['ID'];
        $barang = $_POST['Barang'];
        $harga = $_POST['Harga'];
        $jumlah = $_POST['Jumlah'];
        //test input
        $sql ="INSERT INTO Dokumen VALUES(".$id.",'".$barang."',".$harga.",".$jumlah.")";
        $insert = new APIhelper("153.92.15.82","u619135406_Adiwitya","Adiwitya123$","u619135406_db_adiwitya");
        $insert->WriteData($sql);
    }
    if(isset($_POST['sql'])==121){
        //ambil data dari JSON
        #ambil data dr 
        $nik = $_POST['NIK'];
        //test input
        $sql ="DELETE FROM Karyawan Where NIK=".$nik;
        $insert = new APIhelper("192.168.0.101","root","root","belajar");
        $insert->WriteData($SQL);
    }
    if (isset($_GET['kunci'])==111){
        #ambil data dr 
        echo "TEST SUKSES";
        $conn=mysqli_connect("153.92.15.82","u619135406_Adiwitya","Adiwitya123$","u619135406_db_adiwitya",3306);
        if($conn==true){
            echo "terhubung db";
            $insert = new APIhelper("153.92.15.82","u619135406_Adiwitya","Adiwitya123$","u619135406_db_adiwitya");

        }
        else{
            echo "gagal terhubung db";
        }
        echo $conn;
    }
    if (isset($_GET['upload-image'])==true){
        #ambil data dr app
        file_get_contents($_POST['']);
        $conn=mysqli_connect("153.92.15.82","u619135406_Adiwitya","Adiwitya123$","u619135406_db_adiwitya",3306);
        if($conn==true){
            $insert = new APIhelper("153.92.15.82","u619135406_Adiwitya","Adiwitya123$","u619135406_db_adiwitya");
            #upload

        }
        else{
            echo "gagal terhubung db";
        }
        echo $conn;
    }
?>
