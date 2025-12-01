<?php
if (isset($_POST['simpan'])) {
    $nim     = $_POST['nim'];
    $nama    = $_POST['nama'];
    $jk      = $_POST['jk'];
    $alamat  = $_POST['alamat'];
    $prodi   = $_POST['prodi'];

    require_once "../config.php";
    $waktu = date("Y-m-d H:i:s");

    // pastikan nama tabel sesuai dengan yang ada di phpMyAdmin
    $sql = "INSERT INTO mhs (nim, nama, gender, alamat, prodi, waktu)
            VALUES ('$nim', '$nama', '$jk', '$alamat', '$prodi', '$waktu')";

    if ($db->query($sql)){
      echo "<script>alert('Data berhasil disimpan!');window.location='?p=mahasiswa.php';</script>"; 
    } else {
      echo "<script>alert('Gagal menyimpan data: " . $db->error . "');</script>";
    }
}
?>


<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6"><h3 class="mb-0">Tambah Mahasiswa</h3></div>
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

            <div class="card-body">
              <form method="post" action="#">
                <table>
                  <tr>
                    <td>NIM</td>
                    <td><input type="number" name="nim" class="form-control"></td>
                  </tr>
                  <tr>
                    <td>Nama Lengkap</td>
                    <td><input type="text" name="nama" class="form-control"></td>
                  </tr>
                  <tr>
                    <td>Jenis Kelamin</td>
                    <td>
                      <input type="radio" name="jk" value="L" id="jkL">
                      <label for="jkL">Laki-laki</label>
                      <input type="radio" name="jk" value="P" id="jkP">
                      <label for="jkP">Perempuan</label>
                    </td>
                  </tr>
                  <tr>
                    <td valign="top">Alamat</td>
                    <td><textarea name="alamat" class="form-control"></textarea></td>
                  </tr>
                  <tr>
                   <td>Program Studi</td>
                  <td>
                 <select class="form-control" name="prodi" required>
                 <option value="">-- Pilih Prodi --</option>
                 <option value="1">Informatika</option>
                 <option value="2">Arsitektur</option>
                 <option value="3">Ilmu Lingkungan</option>
               </select>
                 </td>
                 </tr>
                    <td></td>
                    <td><input type="submit" name="simpan" value="Simpan" class="btn btn-primary"></td>
                  </tr>
                </table>
              </form>
            </div>
            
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
