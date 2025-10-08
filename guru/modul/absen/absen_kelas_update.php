<?php 
// Tampilkan data mengajar
$kelasMengajar = mysqli_query($con, "
    SELECT * 
    FROM tb_mengajar
    INNER JOIN tb_master_mapel ON tb_mengajar.id_mapel = tb_master_mapel.id_mapel
    INNER JOIN tb_mkelas ON tb_mengajar.id_mkelas = tb_mkelas.id_mkelas
    INNER JOIN tb_semester ON tb_mengajar.id_semester = tb_semester.id_semester
    WHERE tb_mengajar.id_dosen = '$data[id_dosen]' 
    AND tb_mengajar.id_mengajar = '$_GET[pelajaran]'  
    AND tb_semester.status = 1
");

foreach ($kelasMengajar as $d) {
?>

<div class="page-inner">
    <div class="page-header">
        <ul class="breadcrumbs" style="font-weight: bold;">
            <li class="nav-home">
                <a href="#">
                    <i class="flaticon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">KELAS (<?= strtoupper($d['nama_kelas']) ?>)</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#"><?= strtoupper($d['mapel']) ?></a>
            </li>
        </ul>
    </div>

    <div class="row">
    <!--    <div class="col-md-8 col-xs-12">
            <?php 
            // Tampilkan jika ada yang izin hari ini
            $today = date('Y-m-d'); // tanggal sekarang
            $queryIzin = mysqli_query($con, "
                SELECT * 
                FROM tb_mahasiswa
                WHERE tb_mahasiswa.id_mkelas = ".$d['id_mkelas']
            );
            
            foreach ($queryIzin as $si) { 
            ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
                <strong class="text-warning">( <?=$si['nama_mahasiswa']?> )</strong> Mengajukan permintaan izin pada hari ini 
                <b><a href="?page=absen&act=surat_view&izin=<?=$si['id_izin'];?>"> Lihat permintaan ?</a></b>
            </div>
            <?php } ?> -->

            <?php 
            // Dapatkan pertemuan terakhir di tb izin
            $last_pertemuan = mysqli_query($con, "
                SELECT * 
                FROM _logabsensi 
                WHERE id_mengajar = '$_GET[pelajaran]' 
                GROUP BY pertemuan_ke 
                ORDER BY pertemuan_ke DESC 
                LIMIT 1
            ");
            $cekPertemuan = mysqli_num_rows($last_pertemuan);
            $jml = mysqli_fetch_array($last_pertemuan);

            if ($cekPertemuan > 0) {
                $pertemuan = $jml['pertemuan_ke'] + 1;
            } else {
                $pertemuan = 1;
            }
            ?>

            <div class="card">
                <div class="card-body">
                    <form action="" method="post">
                        <input type="hidden" name="pelajaran" value="<?=$_GET['pelajaran']?>">

                        <!-- Input untuk memilih tanggal pertemuan -->
                        <div class="form-group">
                            <label for="tgl_pertemuan">Tanggal Pertemuan</label>
                            <input type="date" id="tgl_pertemuan" name="tgl_pertemuan" class="form-control" value="<?= isset($_POST['tgl_pertemuan']) ? $_POST['tgl_pertemuan'] : date('Y-m-d'); ?>" required>
                        </div>

                        <!-- Tombol Konfirmasi Tanggal -->
                        <center>
                            <button type="submit" name="konfirmasi_tanggal" class="btn btn-primary">
                                <i class="fa fa-calendar"></i> Konfirmasi Tanggal
                            </button>
                        </center>

                        <br>

                        <!-- Menampilkan daftar absensi berdasarkan tanggal yang dipilih -->
                        <?php 
                        if (isset($_POST['konfirmasi_tanggal']) || isset($_POST['tgl_pertemuan'])) {
                            $tgl_pertemuan = $_POST['tgl_pertemuan'];  // Ambil tanggal pertemuan yang dipilih
                        } else {
                            $tgl_pertemuan = date('Y-m-d'); // Default menggunakan tanggal hari ini
                        }

                        // Query untuk menampilkan absensi siswa berdasarkan tanggal pertemuan yang dipilih
                        $siswa = mysqli_query($con, "
                            SELECT * 
                            FROM _logabsensi 
                            INNER JOIN tb_mahasiswa ON _logabsensi.id_mahasiswa = tb_mahasiswa.id_mahasiswa 
                            WHERE _logabsensi.tgl_absen = '$tgl_pertemuan' 
                            AND _logabsensi.id_mengajar = '$_GET[pelajaran]' 
                            ORDER BY _logabsensi.id_mahasiswa ASC
                        ");
                        $jumlahSiswa = mysqli_num_rows($siswa);

                        // Menampilkan absensi untuk setiap mahasiswa
                        if ($jumlahSiswa > 0) {
                            echo '<table>';
                            foreach ($siswa as $i => $s) { 
                        ?>
                        <tr>
                            <td>
                                <b class="text-success"><?=$s['nama_mahasiswa'];?></b>
                                <?php 
                                    // Menampilkan status absensi jika belum absen
                                    if ($s['ket'] == '') {
                                        echo "<span class='text-danger'>Belum Absen</span>";
                                    }
                                ?>
                                <input type="hidden" name="id_mahasiswa-<?=$i;?>" value="<?=$s['id_mahasiswa']?>">

                                <div class="form-check">
                                    <label class="form-check-label" style="margin-right: 35px; margin-left: 35px;">
                                        <input name="ket-<?=$i;?>" class="form-check-input" type="radio" value="H" <?= ($s['ket'] == 'H') ? "checked" : ""; ?>>
                                        <span class="form-check-sign">Hadir</span>
                                    </label>

                                    <label class="form-check-label" style="margin-right: 35px;">
                                        <input name="ket-<?=$i;?>" class="form-check-input" type="radio" value="I" <?= ($s['ket'] == 'I') ? "checked" : ""; ?>>
                                        <span class="form-check-sign">Izin</span>
                                    </label>

                                    <label class="form-check-label" style="margin-right: 35px;">
                                        <input name="ket-<?=$i;?>" class="form-check-input" type="radio" value="S" <?= ($s['ket'] == 'S') ? "checked" : ""; ?>>
                                        <span class="form-check-sign">Sakit</span>
                                    </label>

                                    <label class="form-check-label" style="margin-right: 35px;">
                                        <input name="ket-<?=$i;?>" class="form-check-input" type="radio" value="A" <?= ($s['ket'] == 'A') ? "checked" : ""; ?>>
                                        <span class="form-check-sign">Alfa</span>
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            }
                            echo '</table>';
                        } else {
                            echo "<p class='text-danger'>Tidak ada data absensi untuk tanggal tersebut.</p>";
                        }
                        ?>

                        <center>
                            <button type="submit" name="update" class="btn btn-success">
                                <i class="fa fa-check"></i> Update Absensi
                            </button>
                            <a href="javascript:history.back()" class="btn btn-default"><i class="fas fa-arrow-circle-left"></i> Kembali</a>
                        </center>
                    </form>

                    <?php
                    // Proses pembaruan absensi ketika tombol update ditekan
                    if (isset($_POST['update'])) {
                        $total = $jumlahSiswa - 1;
                        $tgl_pertemuan = $_POST['tgl_pertemuan'];  // Ambil tanggal pertemuan yang dipilih
                        for ($i = 0; $i <= $total; $i++) {
                            $id_mahasiswa = $_POST['id_mahasiswa-'.$i];
                            $ket = $_POST['ket-'.$i]; // Ambil nilai dari radio button yang dipilih

                            // Periksa apakah nilai ket (absensi) ada dan tidak kosong
                            if ($ket !== '') {
                                // Update status absensi di log absensi
                                $update_absen = mysqli_query($con, "
                                    UPDATE _logabsensi 
                                    SET ket = '$ket' 
                                    WHERE id_mahasiswa = '$id_mahasiswa' 
                                    AND tgl_absen = '$tgl_pertemuan' 
                                    AND id_mengajar = '$_GET[pelajaran]'
                                ");

                                if ($update_absen) {
                                    echo "
                                        <script type='text/javascript'>
                                            setTimeout(function () { 
                                                swal('Berhasil', 'Absensi Telah diperbarui', {
                                                    icon : 'success',
                                                    buttons: {        			
                                                        confirm: { className : 'btn btn-success' }
                                                    },
                                                });    
                                            }, 10);  
                                            window.setTimeout(function(){ 
                                                window.location.replace('?page=absen&act=update&pelajaran=$_GET[pelajaran]');
                                            } , 3000);   
                                        </script>
                                    ";
                                }
                            }
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php } ?>