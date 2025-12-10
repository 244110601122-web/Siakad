<?php
$idx=$_GET['id'];
require_once "../config.php";

$sql="select * from pgw where id='$idx'";
$data=$db->query($sql);
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-sm-6"><h3 class="mb-0">Edit Pegawai</h3></div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="./?p=route.php">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard Admin</li>
                </ol>
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <!--begin::Card Header-->
                  <div class="card-header">
                    <!--begin::Card Title-->
                    <h3 class="card-title"></h3>
                    <!--end::Card Title-->
                    <!--begin::Card Toolbar-->
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        title="Remove"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                    <!--end::Card Toolbar-->
                  </div>
                  <!--end::Card Header-->
                     <!--begin::Card Header-->
                  <div class="card-header">
                    <!--begin::Card Title-->
                    
                    <!--end::Card Title-->
                      <!--begin::Col-->
                      <div class="col-md-6"><div id="sidebar-color-code" class="w-100"></div></div>
                      <!--end::Col-->
                      <form method="post" action="#">
<?php
if(isset($_POST['simpanEdit'])){
    $nip=$_POST['nip'];
    $nama=$_POST['nama'];
    $jk=$_POST['jk'];
    $alamat=$_POST['alamat'];
    $jabatan=$_POST['jabatan'];
    $no_hp=$_POST['no_hp'];
    $email=$_POST['email'];

    $sql="update pgw set nip='$nip',nama='$nama',gender='$jk',alamat='$alamat',jabatan='$jabatan',no_hp='$no_hp',email='$email' where id='$idx'";

    $hasil=$db->query($sql);

    if($hasil){
        echo"<div class='alert alert-success'>Data berhasil diedit!</div>. ";
    }else{
        echo"<div class='alert alert-success'>Data gagal diedit!</div>. ";
    }
}
?>
<table class="table table-bordered">
<?php
foreach($data as $d){
    if($d['gender']=="L"){
        $jkL="checked";
    }else{
        $jkP="checked";
    }
    
    echo"<tr><td>NIP</td><td><input type='number' name='nip' value='$d[nip]' class='form-control'></td></tr>";
    echo"<tr><td>NAMA</td><td><input type='text' name='nama' value='$d[nama]' class='form-control'></td></tr>";
    echo"<tr><td>JENIS KELAMIN</td><td><input type='radio' name='jk' value='L' $jkL> Laki-laki
    <input type='radio' name='jk' value='P' $jkP> Perempuan</td></tr>";
    echo"<tr><td>ALAMAT</td><td><textarea class='form-control' name='alamat'>$d[alamat]</textarea></td></tr>";
    echo"<tr><td>JABATAN</td><td><input type='text' name='jabatan' value='$d[jabatan]' class='form-control'></td></tr>";
    echo"<tr><td>NO_HP</td><td><input type='number' name='no_hp' value='$d[no_hp]' class='form-control'></td></tr>";
    echo"<tr><td>EMAIL</td><td><input type='text' name='email' value='$d[email]' class='form-control'></td></tr>";
    
    echo"<tr><td></td><td>
    <input type='submit' name='simpanEdit' value='Simpan Perubahan' class='btn btn-primary'>
    </td></tr>";
}
?>
</table>
</form>

<a href="./?p=pegawai.php" class="btn btn-secondary">Kembali</a>

</div>
                    
                  </div>
                  <!--end::Card Footer-->
                </div>
                <!--end::Card-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>