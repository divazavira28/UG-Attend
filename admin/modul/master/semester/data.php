<div class="page-inner">
          <div class="page-header">
            <h4 class="page-title">Semester</h4>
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
                <a href="#">Daftar Semester</a>
              </li>
            </ul>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">
                     <a href="" class="btn btn-primary btn-sm text-white" data-toggle="modal" data-target="#addSemester"><i class="fa fa-plus"></i> Tambah</a>
                  </div>
                </div>
                    <div class="card-body">
                      <div class="table-responsive">
                 <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>  
                    <tbody>
                        <?php 
                        $no=1;
			$semester = mysqli_query($con,"SELECT * FROM tb_semester");
                        foreach ($semester as $k) {?>
                        <tr>
                            <td><?=$no++;?>.</td>
                            <td><?=$k['semester'];?></td>
                            <td><?=$k['tahun_ajaran'];?></td>
                            <td><?php 
                            if ($k['status']==0) {
                              echo "<span class='badge badge-danger'>Tidak Aktif</span>";
                              
                            }else{
                              echo "<span class='badge badge-success'>Aktif</span>";
                            }

                            ?></td>
                            <td>
                            <?php 
if ($k['status'] == 0) { 
?>
    <a href="#" 
       onclick="konfirmasiAktifkan(<?=$k['id_semester']?>)" 
       class="btn btn-success btn-sm">
        <i class="fas fa-check-circle"></i> Aktifkan
    </a>
<?php 
} else { 
?>
    <a href="#" 
       onclick="konfirmasiNonAktifkan(<?=$k['id_semester']?>)" 
       class="btn btn-danger btn-sm">
        <i class="far fa-times-circle"></i> Nonaktif
    </a>
<?php 
} 
?>

<!-- Tambahkan SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// SweetAlert untuk mengaktifkan semester
function konfirmasiAktifkan(id_semester) {
    Swal.fire({
        title: 'Apakah Anda Yakin?',
        text: "Semester ini akan diaktifkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Aktifkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?page=master&act=set_semester&id=" + id_semester + "&status=1";
        }
    })
}

// SweetAlert untuk menonaktifkan semester
function konfirmasiNonAktifkan(id_semester) {
    Swal.fire({
        title: 'Apakah Anda Yakin?',
        text: "Semester ini akan dinonaktifkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Nonaktifkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?page=master&act=set_semester&id=" + id_semester + "&status=0";
        }
    })
}
</script>

                               
                                
                            <a href="" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit<?=$k['id_semester'] ?>"><i class="far fa-edit"></i> Ubah</a>
                            <a class="btn btn-danger btn-sm" onclick href="?page=master&act=delsemester&id=<?=$k['id_semester'] ?>"><i class="fas fa-trash"></i> Hapus</a>

                            <!-- Modal -->
<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="edit<?=$k['id_semester'] ?>" class="modal fade" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
           <div class="modal-header">
                              <h4 id="exampleModalLabel" class="modal-title">Ubah Semester</h4>
                              <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                            </div>
            <div class="modal-body">
                <form action="" method="post">
                <input type="hidden" name="id" value="<?= $k['id_semester'] ?>">
                <div class="form-group">
            <label>Semester</label>
            <select name="semester" class="form-control" id="semester">
        <option value="">Pilih Jenis Semester</option>
        <option value="Ganjil" <?= $k['semester'] == 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
        <option value="Genap" <?= $k['semester'] == 'Genap' ? 'selected' : '' ?>>Genap</option>
    </select>
          </div>
          <div class="form-group">
            <label>Tahun Ajaran</label>
            <input name="tahun_ajaran" type="text"  value="<?=$k['tahun_ajaran'] ?>" class="form-control">
          </div>
          <div class="form-group">                     
            <button name="edit" class="btn btn-primary" type="submit">Simpan</button>
            <button type="button" data-dismiss="modal" class="btn btn-secondary">Batal</button>
          </div>
                </form>
                <?php 
if (isset($_POST['edit'])) {
    // Validasi apakah semua field terisi
    $semester = trim($_POST['semester']);
    $tahun_ajaran = trim($_POST['tahun_ajaran']);

    if (empty($semester) || empty($tahun_ajaran)) {
        // Jika ada field kosong, tampilkan pesan error dengan SweetAlert
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Peringatan!',
                text: 'Harap isi semua kolom sebelum melakukan perubahan!',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        // Jika semua field terisi, lanjutkan proses update
        $save = mysqli_query($con, "UPDATE tb_semester 
                            SET semester='$semester', 
                                tahun_ajaran='$tahun_ajaran' 
                            WHERE id_semester='$_POST[id]'");

        if ($save) {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data berhasil diupdate!',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '?page=master&act=semester';
                    }
                });
            </script>";
        } else {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    title: 'Error!',
                    text: 'Gagal mengupdate data, coba lagi!',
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
<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="addSemester" class="modal fade" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">           
            <div class="modal-header">
                              <h4 id="exampleModalLabel" class="modal-title">Tambah semester</h4>
                              <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                            </div>
            <div class="modal-body">
                <form action="" method="post" class="form-horizontal">
                    <div class="form-group">
                        <label>Semester</label>
                        <!--<input name="semester" type="text" placeholder="Nama semester .." class="form-control">-->
                        <select name="semester" class="form-control" id="semester">
                                        <option value="">Pilih Jenis Semester</option>
                                        <option value="Ganjil">Ganjil</option>
                                        <option value="Genap">Genap</option>
                                    </select>
                    </div>
                    <div class="form-group">
                <label>Tahun Ajaran</label>
                <input name="tahun_ajaran" type="text" placeholder="Tahun Ajaran" class="form-control">
              </div>
                    <div class="form-group">                     
                            <button name="save" class="btn btn-primary" type="submit">Simpan</button>
                            <button type="button" data-dismiss="modal" class="btn btn-secondary">Batal</button>
                    </div>
                </form>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if (isset($_POST['save'])) {
    // Mengambil data dari form
    $semester = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];

    // Validasi input
    if (empty($semester) || empty($tahun_ajaran)) {
        echo "<script>
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Semua kolom wajib diisi!',
        });
        </script>";
    } else {
        // Menyimpan data ke database
        $save = mysqli_query($con, "INSERT INTO tb_semester (semester, tahun_ajaran, status) VALUES ('$semester', '$tahun_ajaran', 1)");

        if ($save) {
            echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Data Tersimpan!',
                text: 'Data semester berhasil disimpan.',
            }).then(() => {
                window.location='?page=master&act=semester';
            });
            </script>";
        } else {
            echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal menyimpan data.',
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


