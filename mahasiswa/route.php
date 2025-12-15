<?php

$p=$_GET['p'];

switch ($p) {
    // case 'hapus-mhs': require_once "hapus-mahasiswa.php"; break;
    // case 'edit-mhs': require_once "edit-mahasisiswa.php"; break;
    // case 'detail-mhs': require_once "detail-mahasiswa.php"; break;
    // case 'add-mhs': require_once "tambah-mahasiswa.php"; break;
    // case 'mahasiswa': require_once "mahasiswa.php"; break;
    case 'profil.mhs':
        require_once "profil.mhs.php";
        break;
    case 'jadwal':
        require_once "jadwal.php";
        break;
    



  
        
        
    default:
        require_once "dashboard.php";
        break;
}