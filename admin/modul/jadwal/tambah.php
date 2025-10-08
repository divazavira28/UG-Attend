<?php 
$taAktif = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM tb_semester WHERE status=1"));
$semAktif = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM tb_semester WHERE status=1"));
?>
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Jadwal</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="flaticon-home"></i></a></li>
            <li class="separator"><i class="flaticon-right-arrow"></i></li>
            <li class="nav-item"><a href="#">Jadwal Mengajar</a></li>
            <li class="separator"><i class="flaticon-right-arrow"></i></li>
            <li class="nav-item"><a href="#">Tambah Jadwal</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><div class="card-title">Tambah Jadwal Mengajar</div></div>
                <div class="card-body">
                    <form action="" method="post" id="jadwalForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kode_mapel">Kode Mata Kuliah</label>
                                    <input name="kode_mapel" type="text" class="form-control" id="kode_mapel" readonly>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tahun Ajaran</label>
                                    <input type="hidden" name="ta" value="<?=$taAktif['id_semester']?>">
                                    <input type="hidden" name="semester" value="<?=$semAktif['id_semester']?>">
                                    <input type="text" class="form-control" value="<?=$taAktif['tahun_ajaran']?>" readonly>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Semester</label>
                                    <input type="text" class="form-control" value="<?=$semAktif['semester']?>" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan Dosen dan Mata Kuliah -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Dosen Mata Kuliah</label>
                                    <select name="guru" id="guru" class="form-control">
                                        <option value="">- Pilih -</option>
                                        <?php 
                                        $guru = mysqli_query($con, "SELECT * FROM tb_dosen ORDER BY id_dosen ASC");
                                        foreach ($guru as $g) {
                                            echo "<option value='{$g['id_dosen']}'>{$g['nama_dosen']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Mata Kuliah</label>
                                    <select name="mapel" id="mapel" class="form-control">
                                        <option value="">- Pilih -</option>
                                        <?php 
                                        $mapel = mysqli_query($con, "SELECT * FROM tb_master_mapel ORDER BY id_mapel ASC");
                                        while ($m = mysqli_fetch_assoc($mapel)) {
                                            echo "<option value='{$m['id_mapel']}' data-kode='{$m['kode_mapel']}'>{$m['mapel']}</option>";
                                        }
                                        
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan Hari dan Kelas -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Hari</label><br>
                                    <?php 
                                    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
                                    foreach ($hariList as $hari) {
                                        echo "
                                        <label class='form-radio-label'>
                                            <input class='form-radio-input' type='radio' name='hari' value='$hari'>
                                            <span class='form-radio-sign'>$hari</span>
                                        </label>";
                                    }
                                    ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kelas</label>
                                    <select name="kelas" id="kelas" class="form-control">
                                        <option value="">- Pilih -</option>
                                        <?php 
                                        $kelas = mysqli_query($con, "SELECT * FROM tb_mkelas ORDER BY id_mkelas ASC");
                                        foreach ($kelas as $k) {
                                            echo "<option value='{$k['id_mkelas']}'>{$k['nama_kelas']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Input Waktu dan Jam Ke -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="waktu">Waktu</label>
                                    <input name="waktu" type="text" class="form-control" placeholder="00.00 - 00.00">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jamke">Jam Ke</label>
                                    <input name="jamke" type="number" class="form-control" placeholder="1 - 10">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" name="save" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                            <a href="javascript:history.back()" class="btn btn-danger"><i class="fa fa-chevron-left"></i> Batal</a>
                        </div>
                    </form>

                    <!-- Script untuk otomatis mengisi kode mata kuliah -->
                    <script>
                        document.getElementById('mapel').addEventListener('change', function () {
                            var selectedOption = this.options[this.selectedIndex];
                            var kodeMapel = selectedOption.getAttribute('data-kode');
                            document.getElementById('kode_mapel').value = kodeMapel;
                        });
                    </script>

                    <!-- PHP untuk Menyimpan Data -->
                    <?php 
                    if (isset($_POST['save'])) {
                        $kode = $_POST['kode_mapel'];
                        $ta = $_POST['ta'];
                        $semester = $_POST['semester'];
                        $guru = $_POST['guru'];
                        $mapel = $_POST['mapel'];
                        $hari = $_POST['hari'];
                        $kelas = $_POST['kelas'];
                        $waktu = $_POST['waktu'];
                        $jamke = $_POST['jamke'];

                        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";

                        if (!empty($guru) && !empty($mapel) && !empty($hari) && !empty($kelas) && !empty($waktu) && !empty($jamke)) {
                            $insert = mysqli_query($con, "INSERT INTO tb_mengajar VALUES (NULL, '$kode', '$hari', '$waktu', '$jamke', '$guru', '$mapel', '$kelas', '$semester', '$ta')");
                            if ($insert) {
                                echo "
                                <script>
                                    Swal.fire({
                                        title: 'Sukses!',
                                        text: 'Data berhasil disimpan!',
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href='?page=jadwal';
                                        }
                                    });
                                </script>";
                            } else {
                                echo "<script>Swal.fire('Gagal!', 'Terjadi kesalahan saat menyimpan data.', 'error');</script>";
                            }
                        } else {
                            echo "<script>Swal.fire('Peringatan!', 'Semua kolom wajib diisi!', 'warning');</script>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
