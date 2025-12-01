<?php
require_once "../config.php";
$data = $db->query("select * from dsn");
//var_dump($data);
?>

<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6">
          <h3 class="mb-0">Data Dosen</h3>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Dosen</li>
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
              <tr><td><a href="./?p=tambahmhs.php" class="btn btn-success">+ Dosen</a></td></tr>
              <!--begin::Card Title-->
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Alamat</th>
                    <th>Prodi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  foreach ($data as $d) {
                  $no++;

                    if ($d['prodi'] == 1) {
                      $prodi = "Informatika";
                    } elseif ($d['prodi'] == 2) {
                      $prodi = "Arsitektur";
                    } elseif ($d['prodi'] == 3) {
                      $prodi = "Ilmu Lingkungan";
                    } elseif ($d['prodi'] == 4) {
                      $prodi = "Perpustakaan Sains Informasi";
                    } else {
                      $prodi = "Tidak Diketahui";
                    }
                    echo "
                    <tr>
                      <td>$no</td>
                      <td>$d[nim]</td>
                      <td>$d[nama]</td>
                      <td>$d[gender]</td>
                      <td>$d[alamat]</td>
                      <td>$prodi</td>
                      <td>
                      <a href='./?p=detail&id=$d[id]' class='btn btn-sm me-1 btn-primary'>Detail</a>
                      <a href='./?p=edit&id=$d[id]' class='btn btn-sm me-1 btn-warning'>Edit</a>
                      <a href='./?p=delete&id.=$d[id]' class='btn btn-sm me-1 btn-danger'>Delete</a>
                    </td>
                  </tr>";
                  }
                  ?>
                </tbody>
              </table>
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
                  title="Remove">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
              <!--end::Card Toolbar-->
            </div>
            <!--end::Card Header-->
            <!--begin::Card Body-->
          </div>
          <!--end::Col-->
        </div>
        <!--end::Row-->
      </div>
      <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
