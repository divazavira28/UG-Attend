<?php
// tampilkan data mengajar
$kelasMengajar = mysqli_query($con, "
    SELECT * FROM tb_mengajar
    INNER JOIN tb_master_mapel ON tb_mengajar.id_mapel = tb_master_mapel.id_mapel
    INNER JOIN tb_mkelas ON tb_mengajar.id_mkelas = tb_mkelas.id_mkelas
    INNER JOIN tb_semester ON tb_mengajar.id_semester = tb_semester.id_semester
    WHERE tb_mengajar.id_dosen = '$data[id_dosen]' 
    AND tb_mengajar.id_mengajar = '$_GET[pelajaran]'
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
        <?php
        // dapatkan pertemuan terakhir di tb izin
        $last_pertemuan = mysqli_query($con, "
            SELECT * FROM _logabsensi 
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
                    <p>
                        <span class="badge badge-default" style="padding: 7px; font-size: 14px;"><b>Daftar Hadir Siswa</b></span>
                        <span class="badge badge-primary" style="padding: 7px; font-size: 14px;">
                            Pertemuan Ke : <b><?= $pertemuan; ?></b>
                        </span>
                    </p>

                    <div class="card-list">
                        <input type="date" name="tgl" class="form-control" value="<?= date('Y-m-d') ?>" style="background-color:rgb(208, 204, 204); color:rgb(0, 0, 0);">
                        <input type="hidden" name="pertemuan" class="form-control" value="<?= $pertemuan; ?>">

                        <?php
                        // tampilkan data siswa berdasarkan kelas yang dipilih
                        $siswa = mysqli_query($con, "
                            SELECT * FROM tb_mahasiswa 
                            WHERE id_mkelas = '$d[id_mkelas]' 
                            ORDER BY id_mahasiswa ASC
                        ");
                        $jumlahSiswa = mysqli_num_rows($siswa);
                        foreach ($siswa as $i => $s) {
                        ?>
                            <div class="item-list">
                                <div class="info-user">
                                    <div class="username">
                                        <b class="text-success"><?= $s['nama_mahasiswa'] ?></b>
                                        <input type="hidden" name="id_mahasiswa-<?= $i; ?>" value="<?= $s['id_mahasiswa'] ?>">
                                        <input type="hidden" name="pelajaran" value="<?= $_GET['pelajaran'] ?>">
                                    </div>
                                    <div class="status mt-0">
                                        <div class="form-check">
                                        <label class="form-check-label" style="margin-left: 35px; margin-right: 35px;">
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
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                    </div>

                    <center>
                        <button type="submit" name="absen" class="btn btn-success">
                            <i class="fa fa-check"></i> Selesai
                        </button>
                        <a href="?page=absen&act=update&pelajaran=<?= $_GET['pelajaran']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Update Absen
                        </a>
                    </center>
                </form>

                <?php
                if (isset($_POST['absen'])) {
                    $total = $jumlahSiswa - 1;
                    $today = $_POST['tgl'];
                    $pertemuan = $_POST['pertemuan'];

                    for ($i = 0; $i <= $total; $i++) {
                        $id_mahasiswa = $_POST['id_mahasiswa-' . $i];
                        $pelajaran = $_POST['pelajaran'];
                        $ket = $_POST['ket-' . $i];

                        // Cek absen hari ini
                        $cekAbsenHariIni = mysqli_num_rows(mysqli_query($con, "
                            SELECT * FROM _logabsensi 
                            WHERE tgl_absen = '$today' 
                            AND id_mengajar = '$pelajaran' 
                            AND id_mahasiswa = '$id_mahasiswa'
                        "));

                        if ($cekAbsenHariIni > 0) {
                            echo "
                                <script type='text/javascript'>
                                setTimeout(function () { 
                                    swal('Sorry!', 'Absen Hari ini sudah dilakukan', {
                                        icon: 'error',
                                        buttons: {
                                            confirm: {
                                                className: 'btn btn-danger'
                                            }
                                        }
                                    });
                                }, 10);
                                window.setTimeout(function(){
                                    window.location.replace('?page=absen&pelajaran=$_GET[pelajaran]');
                                }, 3000);
                                </script>
                            ";
                        } else {
                            $insert = mysqli_query($con, "
                                INSERT INTO _logabsensi 
                                VALUES (NULL, '$pelajaran', '$id_mahasiswa', '$today', '$ket', '$pertemuan')
                            ");

                            if ($insert) {
                                echo "
                                    <script type='text/javascript'>
                                    setTimeout(function () { 
                                        swal('Berhasil', 'Absen hari ini telah tersimpan!', {
                                            icon: 'success',
                                            buttons: {
                                                confirm: {
                                                    className: 'btn btn-success'
                                                }
                                            }
                                        });
                                    }, 10);
                                    window.setTimeout(function(){
                                        window.location.replace('?page=absen&pelajaran=$_GET[pelajaran]');
                                    }, 3000);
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

<?php
}
?>