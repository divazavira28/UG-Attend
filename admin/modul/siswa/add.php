<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Mahasiswa</h4>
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
                <a href="#">Data Mahasiswa</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">Tambah Mahasiswa</a>
            </li>
        </ul>
    </div>
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="h4">Tambah Data Mahasiswa</h3>
                </div>
                <div class="card-body">
                    <form action="?page=siswa&act=proses" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <table cellpadding="3" style="font-weight: bold;">
                            <tr>
                                <td>Nama Lengkap Mahasiswa</td>
                                <td>:</td>
                                <td><input type="text" class="form-control" name="nama" id="nama" placeholder="Nama lengkap"></td>
                            </tr>
                            <tr>
                                <td>NPM</td>
                                <td>:</td>
                                <td><input name="npm" type="text" class="form-control" id="npm" placeholder="NPM"></td>
                            </tr>
                            <tr>
                                <td>Tempat, Tanggal Lahir </td>
                                <td>:</td>
                                <td><input type="text" class="form-control" name="tempat" id="tempat" placeholder="Tempat Lahir"></td>
                                <td>/</td>
                                <td><input type="date" class="form-control" name="tgl" id="tgl"></td>
                            </tr>
                            <tr>
                                <td>Jenis Kelamin </td>
                                <td>:</td>
                                <td>
                                    <select name="jk" class="form-control" id="jk">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Kelas Mahasiswa</td>
                                <td>:</td>
                                <td>
                                    <select class="form-control" name="kelas" id="kelas">
                                        <option value="">Pilih Kelas</option>
                                        <?php
                                        $sqlKelas=mysqli_query($con, "SELECT * FROM tb_mkelas ORDER BY id_mkelas ASC");
                                        while($kelas=mysqli_fetch_array($sqlKelas)){
                                            echo "<option value='$kelas[id_mkelas]'>$kelas[nama_kelas]</option>";
                                        }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Pas Foto</td>
                                <td>:</td>
                                <td><input type="file" class="form-control" name="foto" id="foto"></td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <button name="saveSiswa" type="submit" class="btn btn-primary" onclick="return showSweetAlert()"><i class="fa fa-save"></i> Simpan</button>
                                    <a href="javascript:history.back()" class="btn btn-danger"><i class="fa fa-chevron-left"></i> Batal</a>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

