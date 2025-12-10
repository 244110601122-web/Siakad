<?php

$p=$_GET['p']; //get itu sebuah method untuk mengambil sebuah link
               //p itu hrs sama dengan yg ada di index jika tdk sama maka tdk akan berjalan di web

switch ($p) {
    
    case 'dashboard.php':
        require_once "dashboard.php";
        break;
    case 'dosen.php':
        require_once "dosen/dosen.php";
        break;
    case 'mahasiswa.php':
        require_once "mahasiswa/mahasiswa.php";
        break;
    case 'gantipwd.php':
        require_once "gantipwd.php";
        break;
    case 'tambahmhs':
        require_once "mahasiswa/tambahmhs.php";
        break;
    case 'pegawai.php':
        require_once "pegawai/pegawai.php";
        break;
    case 'detailmhs':
        require_once "mahasiswa/detailmhs.php";
        break;
    case 'editmhs':
        require_once "mahasiswa/editmhs.php";
        break;
    case 'deletemhs':
        require_once "mahasiswa/deletemhs.php";
        break;
    case 'detaildsn':
        require_once "dosen/detaildsn.php";
        break;
    case 'editdsn':
        require_once "dosen/editdsn.php";
        break;
    case 'deletedsn':
        require_once "dosen/deletedsn.php";
        break;
    case 'tambahdosen':
        require_once "dosen/tambahdosen.php";
        break;
    case 'tambahpgw':
        require_once "pegawai/tambahpgw.php";
        break;
    case 'detailpgw':
        require_once "pegawai/detailpgw.php";
        break;
    case 'editpgw':
        require_once "pegawai/editpgw.php";
        break;
    case 'deletepgw':
        require_once "pegawai/deletepgw.php";
        break;
    


    default:
        require_once "dashboard.php";
        break;
       
        

}