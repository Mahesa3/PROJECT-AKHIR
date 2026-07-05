<?php
#class APIHELPER
class APIhelper{
    public $hostname;
    public $username;
    public $code;
    #fungsi yang digunakan untuk menjalankan program awal(setup)
    function __construct($host,$user,$pass){
        $this->hostname = $host;
        $this->username = $user;
        $this->code = $pass;
        $this->SetUpDB([$host,$user,$pass]);#setup database Server
    }
    #fungsi koneksi utama
    function connectedDB(){
        return mysqli_connect($this->hostname,$this->username,$this->code,"CustomDatabase");
    }
    #fungsi buat DB auto
    function SetUpDB($Connections){
        if(mysqli_connect($Connections[0],$Connections[1],$Connections[2])){
            $connected = mysqli_connect($Connections[0],$Connections[1],$Connections[2]);
            $DbQuery = "CREATE DATABASE IF NOT EXISTS CustomDatabase"; #Kode Buat DB
            $DbTb = "CREATE TABLE IF NOT EXISTS CustomOne(id varchar(50) primary key,Name text)"; #buat tb query
            mysqli_query($connected,$DbQuery);#buat db dulu
            $connect_db = mysqli_connect($Connections[0],$Connections[1],$Connections[2],"CustomDatabase");
            mysqli_query($connect_db,$DbTb);#buat table
        }
        else{
            echo 'HOST TIDAK TERCAPAI';
        }
    }
    function ReadData($SQL){ 
        //test koneksi Database
        $conn = $this->connectedDB();
        if($conn){
            //$querySelect = "SELECT * FROM tb_One"; #Kode Buat DB
            $data = mysqli_query($conn,$SQL);#load
            $arr = [];
            while($row = mysqli_fetch_array($data)){
                //tambahkan data2 ke array  
                array_push($arr,"{'id':$row[0],'Nama':$row[1]}");
            }
            return json_encode($arr);
        }else{
            return "{'status':'Gagal Terhubung ke Database!'";
        }
    }
    function WriteData($SQL){
        //test koneksi Database
        $conn = $this->connectedDB();
        if($conn){
            try {
                $data = mysqli_query($conn,$SQL);#POST
                return "{'sttus':'ok'}";
            } catch (\Throwable $th) {
                //throw $th;
                echo $th->getMessage();
            }
        }
    }
}
#check requests dari App client(desktop,mobile,console,web)
if(isset($_POST['create'])){
    $host=$_POST['host'];
    $user=$_POST['user'];
    $password=$_POST['password'];
    $d = new APIhelper($host,$user,$password);
}
elseif(isset($_POST['insert'])){
    $host=$_POST['host'];
    $user=$_POST['user'];
    $password=$_POST['password'];
    $d = new APIhelper($host,$user,$password);
    $nama= $_POST['nama'];
    $data = $_POST['id'];
    $SQL = 'insert into CustomOne values("'.$data.'","'.$nama.'")';
    echo $d->WriteData($SQL);
}
elseif(isset($_POST['delete'])){
    $host=$_POST['host'];
    $user=$_POST['user'];
    $password=$_POST['password'];
    $d = new APIhelper($host,$user,$password);
    $nama= $_POST['id'];
    $data = date("c");
    $SQL = 'DELETE FROM tb_One WHERE id="'.$nama.'"';
    $d->WriteData($SQL);
}
elseif(isset($_POST['read'])){
    $host=$_POST['host'];
    $user=$_POST['user'];
    $password=$_POST['password'];
    $sql = $_POST['sql'];
    $d = new APIhelper($host,$user,$password);
    echo $d->ReadData($sql);#print out hasil
}
?>