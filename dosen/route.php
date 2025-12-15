<?php

$p=$_GET['p'];

switch ($p) {
    // case 'hapus-mhs': require_once "hapus-mahasiswa.php"; break;
    // case 'edit-mhs': require_once "edit-mahasisiswa.php"; break;
    // case 'detail-mhs': require_once "detail-mahasiswa.php"; break;
    // case 'add-mhs': require_once "tambah-mahasiswa.php"; break;
    // case 'mahasiswa': require_once "mahasiswa.php"; break;
    case 'dosen':
        require_once "dosen.php";
        break;
    case 'tambahdosen':
        require_once "tambahdosen.php"; 
        break;
    case 'detail-dosen':
        require_once "detail-dosen.php";
        break;        
    case 'hapus-dosen':
        require_once "hapus-dosen.php";
        break;
    case 'edit-dosen':
        require_once "edit-dosen.php";  
        break;
    



    case 'mahasiswa':
        require_once "mahasiswa.php";
        break;
     
    case 'tambahmahasiswa':
        require_once "tambahmahasiswa.php";
        break;
    case 'detail-mhs':
        require_once "detail-mahasiswa.php";
        break;
    case 'hapus-mhs':
        require_once "hapus-mahasiswa.php";
        break;

    case 'edit-mhs':
        require_once "edit-mahasiswa.php";
        break;



    case 'pegawai':
        require_once "pegawai.php";
        break;
    case 'tambahpegawai':
        require_once "tambahpegawai.php";
        break;
    case 'detail-pegawai':
        require_once "detail-pegawai.php";      
        break;
    case 'edit-pegawai':
        require_once "edit-pegawai.php";   
        break;  
    case 'hapus-pegawai':
        require_once "hapus-pegawai.php";   
        break;


    case 'gantipwd':
        require_once "gantipassword.php";
        break;
        
        
    default:
        require_once "dashboard.php";
        break;
}