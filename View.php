<?php
require_once 'CustomApi.php';
// Query
$sql = "SELECT id, barang, harga, jumlah FROM produk";
$read = new APIhelper("153.92.15.82","u619135406_Adiwitya","Adiwitya123$","u619135406_db_adiwitya");
$result=$read->Readable($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <style>
        table{
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td{
            border:1px solid #000;
            padding:10px;
            text-align:center;
        }
        th{
            background:#4CAF50;
            color:white;
        }
    </style>
</head>
<body>

<table>
    <tr>
        <th>ID</th>
        <th>Barang</th>
        <th>Harga</th>
        <th>Jumlah</th>
    </tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['barang']."</td>";
        echo "<td>Rp ".number_format($row['harga'],0,',','.')."</td>";
        echo "<td>".$row['jumlah']."</td>";
        echo "</tr>";
    }
}else{
    echo "<tr><td colspan='4'>Data tidak ditemukan</td></tr>";
}
?>

</table>

</body>
</html>
