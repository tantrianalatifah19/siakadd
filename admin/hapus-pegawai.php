<?php
$id=$_GET['id'];

require_once "../config.php";
$sql="delete from pegawai where id='$id'";
$hasil=$db->query($sql);

if ($hasil) {
    echo "<script>window.location.href='index.php?p=pegawai';</script>";
} else {
    echo "<script>alert('Gagal menghapus data');
    window.location.href='index.php?p=pegawai';</script>";
}
?>