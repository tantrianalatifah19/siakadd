<?php
error_reporting(0);
session_start();
$APP_NAME="SIAKAD";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIAKAD</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="Assets/css/adminlte.min.css?v=3.2.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="../../index2.html" class="h1"><b>SIAKAD</b></a>
    </div>
    <div class="card-body">

          <?php

      if($_POST['btnLogin']) {
        $tuser=$_POST['tuser'];
        $tpass=$_POST['tpass'];
        require_once "config.php";
        $sql="select * from users where username='$tuser' and password=md5('$tpass')";
        $hasil=$db->query($sql);
        $jml=$hasil->num_rows;
        $data=$hasil->fetch_array();
        $level=$data['level'];
        if($jml>0){
            $_SESSION['isLogin']=true;
            $_SESSION['level']=$level;
            $_SESSION['user']=$tuser;
            echo"<div class='alert alert-success alert-dismissible'>Berhasil!</div>";
            if($level=="admin"){
                header("location:Admin/");
            }elseif($level=="dosen"){
                header("location:Dosen/");
            }elseif($level=="mhs"){
                header("location:Mahasiswa/");
            }elseif($level=="pegawai"){
                header("location:Pegawai/");
            }

        }else{
            $_SESSION['isLogin']=false;
            echo"<div class='alert alert-danger alert-dismissible'>Username atau Pasword salah</div>";
        }
      }
      ?>

      <form action="#" method="post">
      <div class="input-group mb-1">
        <div class="form-floating">
            <input id="loginEmail"type="text" class="form-control" value="" placeholder="" name="tuser" required/>
            <label for="loginEmail">Username</label>
        </div>
        <div class="input-group-text"><span class="bi-person"></span></div>
      </div>
      <div class="input-group mb-1">
        <div class="form-floating">
            <input id="loginPassword"type="password" class="form-control" placeholder="" name="tpass" required/>
            <label for="loginPassword">Password</label>
        </div>
        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
      </div>
      
      <div class="row">
        <div class="col-8 d-inline-flex align-items-center">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault"/>
                <label class="form-check-label" for="flexCheckDefault">Remember Me</label>
            </div>
        </div>
        
        <div class="col-4">
            <div class="d-grid gap-2">
                <input type="submit" class="btn btn-primary" value="Login" name="btnLogin"/>
            </div>
        </div>
      </div>
      </form><hr>
      <center><small>Copyright by Tantriana</small></center>
      


    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="Assets/js/adminlte.min.js?v=3.2.0"></script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"2437d112162f4ec4b63c3ca0eb38fb20","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>
</html>