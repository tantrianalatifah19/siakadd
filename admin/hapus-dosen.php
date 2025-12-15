<?php
$id=$_GET['id'];

require_once "../config.php";
$sql="delete from dosen where id='$id'";
$hasil=$db->query($sql);

if ($hasil) {
    echo "<script>window.location.href='index.php?p=dosen';</script>";
} else {
    echo "<script>alert('Gagal menghapus data');
    window.location.href='index.php?p=dosen';</script>";
}
?>