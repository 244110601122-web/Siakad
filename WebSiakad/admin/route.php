<?php

$p=$_GET['p']; //get itu sebuah method untuk mengambil sebuah link
               //p itu hrs sama dengan yg ada di index jika tdk sama maka tdk akan berjalan di web

switch ($p) {
    
    case 'dashboard.php':
        require_once "dashboard.php";
        break;
    case 'dosen.php':
        require_once "dosen.php";
        break;
    case 'mahasiswa.php':
        require_once "mahasiswa.php";
        break;
    case 'gantipwd.php':
        require_once "gantipwd.php";
        break;
    case 'tambahmhs.php':
        require_once "tambahmhs.php";
        break;
    case 'pegawai.php':
        require_once "pegawai.php";
        break;
    case 'detail':
        require_once "detail.php";
        break;
    case 'edit':
        require_once "edit.php";
        break;
    case 'delete':
        require_once "delete.php";
        break;


    default:
        require_once "dashboard.php";
        break;
       
        

}