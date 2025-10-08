<div class="page-inner">
					<div class="page-header">
						<h4 class="page-title">Kelas</h4>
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
								<a href="#">Daftar Kelas</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">
										 <a href="" class="btn btn-primary btn-sm text-white" data-toggle="modal" data-target="#addKelas"><i class="fa fa-plus"></i> Tambah</a>
									</div>
								</div>
								<div class="card-body">
									
									<table class="table table-sm">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Kode Kelas</th>
												<th scope="col">Nama Kelas</th>
												<th scope="col">Opsi</th>
											</tr>
										</thead>
										<tbody>
                        <?php 
                        $no=1;
                        $kelas = mysqli_query($con,"SELECT * FROM tb_mkelas");
                        foreach ($kelas as $k) {?>
                        <tr>
                            <td><b><?=$no++;?>.</b></td>                            
                            <td><?=$k['kd_kelas'];?></td>
                            <td><?=$k['nama_kelas'];?></td>
                            <td>
                                
                            <a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit<?=$k['id_mkelas'] ?>"><i class="far fa-edit"></i> Ubah</a>
                            <a class="btn btn-danger btn-sm" onclick href="?page=master&act=delkelas&id=<?=$k['id_mkelas'] ?>"><i class="fas fa-trash"></i> Hapus</a>

                            <!-- Modal -->
                        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="edit<?=$k['id_mkelas'] ?>" class="modal fade" style="display: none;">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                              <h4 id="exampleModalLabel" class="modal-title">Ubah Kelas</h4>
                              <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                            </div>
                            <div class="modal-body">
    <form action="" method="post">
        <div class="row">
            <div class="col-md-10">
                <div class="form-group">
                    <label>Kode Kelas</label>
                    <input name="id" type="hidden" value="<?=$k['id_mkelas'] ?>">
                    <input name="kd_kelas" type="text" value="<?=$k['kd_kelas'] ?>" class="form-control">
                    
                    <label>Nama Kelas</label>
                    <input name="nama_kelas" type="text" value="<?=$k['nama_kelas'] ?>" class="form-control">
                </div>

                <div class="form-group">                    
                    <button name="edit" class="btn btn-primary" type="submit">Ubah</button>
                </div>                        
            </div>                      
        </div>
    </form>
    <?php 
if (isset($_POST['edit'])) {
    // Mengambil data dari form dan menghilangkan spasi berlebih
    $kd_kelas = trim($_POST['kd_kelas']);
    $nama_kelas = trim($_POST['nama_kelas']);
    $id = $_POST['id'];

    // Validasi apakah semua field sudah diisi
    if (empty($kd_kelas) || empty($nama_kelas)) {
        // Jika ada field kosong, tampilkan SweetAlert error
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Peringatan!',
                text: 'Semua kolom wajib diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        // Jika semua field terisi, lanjutkan proses update
        $save = mysqli_query($con, "UPDATE tb_mkelas 
                                    SET kd_kelas='$kd_kelas', 
                                        nama_kelas='$nama_kelas' 
                                    WHERE id_mkelas='$id'");

        if ($save) {
            // Jika berhasil diupdate, tampilkan SweetAlert sukses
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
                        window.location.href = '?page=master&act=kelas';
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
                    text: 'Data gagal diperbarui. Silakan coba lagi!',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
            </script>";
        }
    }
}
?>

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



							<!-- Modal -->
<div id="addKelas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                        <div role="document" class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 id="exampleModalLabel" class="modal-title">Tambah Kelas</h4>
                              <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                            </div>
                            <div class="modal-body">
                <form action="" method="post" class="form-horizontal">
                    <div class="form-group">
                        <label>Kode Kelas</label>
                        <input name="kode" type="text" placeholder="Kode Kelas" class="form-control">
                    <div class="form-group">
                        <label>Nama Kelas</label>
                        <input name="kelas" type="text" placeholder="Nama kelas" class="form-control">
                    </div>
                   
                    <div class="form-group">                     
                            <button name="save" class="btn btn-primary" type="submit">Simpan</button>
                            <button type="button" data-dismiss="modal" class="btn btn-secondary">Batal</button>
                    </div>
                </form>
                <!-- Tambahkan ini di bagian <head> atau sebelum </body> -->
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                <?php 
if (isset($_POST['save'])) {
    // Validasi apakah semua field terisi
    if (empty($_POST['kode']) || empty($_POST['kelas'])) {
        echo "
        <script>
            Swal.fire({
                title: 'Peringatan!',
                text: 'Semua kolom wajib diisi!',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        // Jika semua field terisi, lakukan penyimpanan data
        $save = mysqli_query($con, "INSERT INTO tb_mkelas VALUES(NULL, '$_POST[kode]', '$_POST[kelas]') ");
        
        if ($save) {
            echo "
            <script>
                Swal.fire({
                    title: '$_POST[kelas]',
                    text: 'Data berhasil disimpan!',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '?page=master&act=kelas';
                    }
                });
            </script>";
        } else {
            echo "
            <script>
                Swal.fire({
                    title: 'Error!',
                    text: 'Gagal menyimpan data, coba lagi!',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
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

				</div>
			</div>
		</div>

	</div>
</div>
</div>
</div>
</div>
</div>
</div>
