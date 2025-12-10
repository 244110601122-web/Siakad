<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-sm-6"><h3 class="mb-0">Ganti Password</h3></div>

              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="./?p=route.php">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Ganti Password</li>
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
                  <!--begin::Card Body-->
                   <table>
                    <!--begin::Col-->
                    <form method="post" action="#">
                  <table>                
                        <tr><td>Password lama</td>
                        <td><input type="password" name="pwdlama" required class="form-control"></td></tr>
                        <tr><td>Password baru</td>
                        <td><input type="password" name="pwdbaru" required class="form-control"></td></tr>
                        <tr><td>Ulangi Password baru</td>
                        <td><input type="password" name="pwdbaru2" required class="form-control"></td></tr>
                        <tr><td></td><td><input type="submit" name="btnsimpan" class="btn btn-primary" value="simpan">
                          
                  </table>
                    </form>
                    </div>
                    <?php
if($_POST['btnsimpan']){

    $pwdbaru1=$_POST['pwdbaru'];
    $pwdbaru2=$_POST['pwdbaru2'];

    if($pwdbaru1!=$pwdbaru2){
        echo"<script>alert('Password baru tidak sama!');</script>";
    }else{
        echo"<script>alert('Password baru sama!');</script>";
        
    }
}
?>
                  
                    <!--end::Row-->
                  </div>
                  <!--end::Card Body-->
                </div>
                <!--end::Card-->
                <!--begin::Card-->
                
                  <!--end::Card Footer-->
                </div>
                <!--end::Card-->
                <!--begin::Card-->
                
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
