<?php 
// Tampilkan data mengajar
$kelasMengajar = mysqli_query($con, "
    SELECT * 
    FROM tb_mengajar
    INNER JOIN tb_master_mapel ON tb_mengajar.id_mapel = tb_master_mapel.id_mapel
    INNER JOIN tb_mkelas ON tb_mengajar.id_mkelas = tb_mkelas.id_mkelas
    INNER JOIN tb_dosen ON tb_mengajar.id_dosen = tb_dosen.id_dosen
    INNER JOIN tb_semester ON tb_mengajar.id_semester = tb_semester.id_semester
    INNER JOIN tb_thajaran ON tb_mengajar.id_thajaran = tb_thajaran.id_thajaran
    WHERE tb_mengajar.id_mkelas = '$_GET[kelas]' 
    AND tb_thajaran.status = 1 
    AND tb_semester.id_semester = 1
");

// Query untuk mendapatkan nama kelas berdasarkan ID kelas (jika diperlukan)
$kelasId = isset($_GET['kelas']) ? $_GET['kelas'] : null;
$queryKelas = mysqli_query($con, "SELECT nama_kelas FROM tb_mkelas WHERE id_mkelas = '$kelasId'");
$kelasData = mysqli_fetch_assoc($queryKelas);
$namaKelas = $kelasData['nama_kelas'] ?? 'Kelas Tidak Ditemukan'; // Default jika kelas tidak ditemukan

foreach ($kelasMengajar as $d);
?>

<!-- Header Halaman -->
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Rekap Absen</h4> 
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
                <a href="#">Rekap Absen</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <!-- Menampilkan kelas yang dipilih -->
            <li class="nav-item">
                <a href="#">Kelas <?= $namaKelas; ?></a>
            </li>
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="row">
        <div class="col-md-12 col-xs-12">  
            <div class="card">
                <div class="card-body">
                    <table class="table table-head-bg-danger table-xs">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th>Kode Pelajaran</th>
                                <th scope="col">Mata Pelajaran</th>
                                <th scope="col">Absensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach ($kelasMengajar as $mp) { ?>
                                <tr>
                                    <td><?= $no++; ?>.</td>
                                    <td><?= $mp['kode_pelajaran']; ?></td>
                                    <td>
                                        <b><?= $mp['mapel']; ?></b><br>
                                        <code><?= $mp['nama_dosen']; ?></code>
                                    </td>
                                    <td>
                                        <a href="?page=rekap&act=rekap-perbulan&pelajaran=<?= $mp['id_mengajar']; ?>&kelas=<?= $_GET['kelas']; ?>" class="btn btn-default">
                                            <span class="btn-label">
                                                <i class="fas fa-clipboard"></i>
                                            </span>
                                            Rekap Absen
                                        </a>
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