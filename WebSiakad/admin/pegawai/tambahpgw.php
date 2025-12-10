<?php
if (isset($_POST['simpan'])) {
    $nip     = $_POST['nip'];
    $nama    = $_POST['nama'];
    $jk      = $_POST['jk'];
    $alamat  = $_POST['alamat'];
    $jabatan   = $_POST['jabatan'];
    $no_hp   = $_POST['no_hp'];
    $email   = $_POST['email'];

    require_once "../config.php";
    $waktu = date("Y-m-d H:i:s");

    $sql = "INSERT INTO pgw (nip, nama, gender, alamat, jabatan, no_hp, email)
            VALUES ('$nip', '$nama', '$jk', '$alamat', '$jabatan', '$no_hp', '$email')";

    if ($db->query($sql)){
      echo "<script>alert('Data berhasil disimpan!');window.location='?p=pegawai.php';</script>"; 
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
        <div class="col-sm-6"><h3 class="mb-0">Tambah Pegawai</h3></div>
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
                    <td>NIP</td>
                    <td><input type="number" name="nip" class="form-control"></td>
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
                   <td>Jabatan</td>
                   <td><input type="text" name="jabatan" class="form-control"></td>
                  </tr> 
                  <tr>
                    <td>No HP</td>
                    <td><input type="tel" name="no_hp" class="form-control"></td>
                  </tr>
                  <tr>
                    <td>Email</td>
                    <td><input type="email" name="email" class="form-control"></td>
                  </tr>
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
