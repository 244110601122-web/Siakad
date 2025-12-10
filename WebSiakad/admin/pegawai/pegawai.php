<?php
require_once "../config.php";

$keyword = $_POST['keyword'] ?? '';
$category = $_POST['category'] ?? '';

if (isset($_POST['cari'])) {
        $sql = "SELECT * FROM pgw WHERE $category LIKE '%$keyword%'";
    } else {
    $sql = "SELECT * FROM pgw";
}

$data = $db->query($sql);
$jml = $data->num_rows;

$kategoriLabel = ucfirst($category);

// Pesan jika pencarian dilakukan
if (isset($_POST['cari'])) {
    if ($jml > 0) {
        $pesan = "<span class='text-success'>Ditemukan <b>$jml</b> data dengan kata kunci <b>$keyword</b> pada kategori <b>$kategoriLabel</b>.</span>";
    } else {
        $pesan = "<span class='text-danger'>Tidak ditemukan data dengan kata kunci <b>$keyword</b> pada kategori <b>$kategoriLabel</b>.</span>";
    }
}
?>

<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Data Pegawai</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./?p=route.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Pegawai</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <!--begin::Card-->
          <div class="card">
            <!--begin::Card Header-->
            <div class="card-header">
              <table>
                <tr>
                  <td>
                    <a href="./?p=tambahpgw" class="btn btn-success" style="width: 150px">+ Pegawai</a>
                  </td>
                  <td width="50"></td>
                  <td>
                    <form method="post" action="#">
                      <input type="text" name="keyword" placeholder="Masukkan Kata Kunci"
                             value="<?= htmlspecialchars($keyword) ?>" 
                             style="background-color:white; color:black; padding:4px; border:1px solid #ccc; border-radius:4px;">
                      <select name="category" 
                              style="background-color:white; color:black; padding:4px; border:1px solid #ccc; border-radius:4px;">
                        <option value="nim" <?php if ($category == "nip") echo "selected"; ?>>NIP</option>
                        <option value="nama" <?php if ($category == "nama") echo "selected"; ?>>NAMA</option>
                        <option value="gender" <?php if ($category == "gender") echo "selected"; ?>>Jenis Kelamin</option>
                        <option value="alamat" <?php if ($category == "alamat") echo "selected"; ?>>Alamat</option>
                        <option value="jabatan" <?php if ($category == "jabatan") echo "selected"; ?>>Jabatan</option>
                        <option value="no_hp" <?php if ($category == "no_hp") echo "selected"; ?>>No HP</option>
                        <option value="email" <?php if ($category == "email") echo "selected"; ?>>Email</option>
                      </select>
                      <input type="submit" name="cari" value="Search" class="btn btn-default">
                    </form>
                  </td>
                </tr>
              </table>
            </div>
            <!--end::Card Header-->

            <!--begin::Card Body-->
            <div class="card-body">

              <?php if (isset($_POST['cari'])) { ?>
                <p class="mb-3" style="font-style: italic;"><?= $pesan; ?></p>
              <?php } ?>

              <table class="table table-striped table-hover">
                <thead class="table-primary text-left">
                  <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Alamat</th>
                    <th>Jabatan</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 0;
                  foreach ($data as $d) {
                    $no++;

                    echo "
                    <tr>
                      <td>$no</td>
                      <td>$d[nip]</td>
                      <td>$d[nama]</td>
                      <td>$d[gender]</td>
                      <td>$d[alamat]</td>
                      <td>$d[jabatan]</td>
                      <td>$d[no_hp]</td>
                      <td>$d[email]</td>
                      <td>
                        <a href='./?p=detailpgw&id=$d[id]' class='btn btn-sm me-1 btn-primary'>Detail</a>
                        <a href='./?p=editpgw&id=$d[id]' class='btn btn-sm me-1 btn-warning'>Edit</a>
                        <a href='./?p=deletepgw&id=$d[id]' class='btn btn-sm me-1 btn-danger'>Delete</a>
                      </td>
                    </tr>";
                  }

                  if ($no == 0) {
                    echo "<tr><td colspan='8' class='text-center text-muted'>Tidak ada data pegawai sesuai kriteria</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <!--end::Card Body-->

          </div>
          <!--end::Card-->
        </div>
      </div>
    </div>
  </div>
</main>
