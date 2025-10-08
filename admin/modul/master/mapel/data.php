<div class="page-inner">
          <div class="page-header">
            <h4 class="page-title">Mata Kuliah</h4>
            <ul class="breadcrumbs">
              <li class="nav-home">
                <a href="#">
                  <i class="flaticon-home"></i>
                </a>
              </li>
              <li class="separator">
                <i class="flaticon-right-arrow"></i>
              </li>
              <li class="nav-item">
                <a href="#">Data Umum</a>
              </li>
              <li class="separator">
                <i class="flaticon-right-arrow"></i>
              </li>
              <li class="nav-item">
                <a href="#">Daftar Mata Kuliah</a>
              </li>
            </ul>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">
                     <a href="" class="btn btn-primary btn-sm text-white" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> Tambah</a>
                  </div>
                </div>
                <div class="card-body">
                      <div class="table-responsive">

               

                 <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>  
                    <tbody>
                        <?php 
                        $no=1;
			$mapel = mysqli_query($con,"SELECT * FROM tb_master_mapel");
                        foreach ($mapel as $k) {?>
                        <tr>
                            <td><?=$no++;?>.</td>
                            
                            <td><?=$k['kode_mapel'];?></td>
                            <td><?=$k['mapel'];?></td>
                            <td>
                                
                            <a href="" class="btn btn-info btn-sm" data-toggle="modal" data-target="#edit<?=$k['id_mapel'] ?>"><i class="far fa-edit"></i> Ubah</a>
                            <a class="btn btn-danger btn-sm" onclick href="?page=master&act=delmapel&id=<?=$k['id_mapel'] ?>"><i class="fas fa-trash"></i> Hapus</a>

                            <!-- Modal -->
<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="edit<?=$k['id_mapel'] ?>" class="modal fade" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                              <h4 id="exampleModalLabel" class="modal-title">Ubah Mata Kuliah</h4>
                              <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                            </div>
                            <div class="modal-body">
    <form action="" method="post">
        <div class="row">
            <div class="col-md-10">
                <div class="form-group">
                    <label>Kode Mata Kuliah</label>
                    <input name="id" type="hidden" value="<?=$k['id_mapel'] ?>">
                    <input name="kode_mapel" type="text" value="<?=$k['kode_mapel'] ?>" class="form-control">
                    
                    <label>Nama Mata Kuliah</label>
                    <input name="mapel" type="text" value="<?=$k['mapel'] ?>" class="form-control">
                </div>

                <div class="form-group">                    
                    <button name="edit" class="btn btn-primary" type="submit">Simpan</button>
                    <button type="button" data-dismiss="modal" class="btn btn-secondary">Batal</button>
                </div>                        
            </div>                      
        </div>
    </form>
    <?php 
if (isset($_POST['edit'])) {
    // Mengambil data dari form dan membersihkan spasi berlebih
    $kode_mapel = trim($_POST['kode_mapel']);
    $mapel = trim($_POST['mapel']);
    $id = $_POST['id'];

    // Validasi apakah semua field diisi
    if (empty($kode_mapel) || empty($mapel)) {
        // Jika ada field kosong, tampilkan SweetAlert error
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Peringatan!',
                text: 'Semua kolom wajib diisi!',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        // Jika semua field terisi, lakukan proses update
        $save = mysqli_query($con, "UPDATE tb_master_mapel 
                                    SET kode_mapel='$kode_mapel', mapel='$mapel' 
                                    WHERE id_mapel='$id'");

        if ($save) {
            // Jika update berhasil, tampilkan SweetAlert sukses
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data berhasil diperbarui!',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href='?page=master&act=mapel';
                    }
                });
            </script>";
        } else {
            // Jika gagal update, tampilkan SweetAlert error
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat memperbarui data!',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Coba Lagi'
                });
            </script>";
        }
    }
}
?>



            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->



                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>                        
                </table>




</div>
</div>
</div>
</div>
</div>
</div>

<!-- Modal -->
<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="myModal" class="modal fade" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
           <div class="modal-header">
                              <h4 id="exampleModalLabel" class="modal-title">Tambah Mata Kuliah</h4>
                              <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                            </div>
            <div class="modal-body">
                <form action="" method="post" class="form-horizontal">
                     <div class="form-group">
                        <label>Kode Mata Kuliah</label>
                        <input name="kode" type="text" placeholder="Kode Mata Kuliah" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nama Mata Kuliah</label>
                        <input name="mapel" type="text" placeholder="Nama Mata Kuliah" class="form-control">
                    </div>

                   
                    <div class="form-group">                     
                            <button name="save" class="btn btn-primary" type="submit">Simpan</button>
                            <button type="button" data-dismiss="modal" class="btn btn-secondary">Batal</button>
                    </div>
                </form>
                <?php 
if (isset($_POST['save'])) {
    // Mengambil data dari form dan menghilangkan spasi berlebih
    $kode = trim($_POST['kode']);
    $mapel = trim($_POST['mapel']);

    // Validasi apakah semua field sudah diisi
    if (empty($kode) || empty($mapel)) {
        // Jika ada field kosong, tampilkan SweetAlert error
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Peringatan!',
                text: 'Semua kolom wajib diisi!',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        // Jika semua field terisi, lanjutkan proses penyimpanan
        $save = mysqli_query($con, "INSERT INTO tb_master_mapel VALUES(NULL,'$kode','$mapel')");

        if ($save) {
            // Jika penyimpanan berhasil, tampilkan SweetAlert sukses
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data berhasil disimpan!',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href='?page=master&act=mapel';
                    }
                });
            </script>";
        } else {
            // Jika penyimpanan gagal, tampilkan SweetAlert error
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan, data gagal disimpan!',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Coba Lagi'
                });
            </script>";
        }
    }
}
?>



            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->



