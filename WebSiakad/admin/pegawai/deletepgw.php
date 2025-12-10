<?php
$idx=$_GET['id'];
require_once "../config.php";
$sql="delete from pgw where id='$idx'";
if($db->query($sql)){
    echo"<scrip>alert('Data Berhasil Dihapus');
    window.location.href='./?p=pegawai';</script>";
}else{
    echo"<script>alert('Data Gagal Dihapus');
    window.location.href='./?p=pegawai';</script>";
}
?>