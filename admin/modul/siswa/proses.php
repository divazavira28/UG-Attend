<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

<?php 
if (isset($_POST['saveSiswa'])) {

    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $tempat = $_POST['tempat'];
    $tgl = $_POST['tgl'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $th_masuk = $_POST['th_masuk'];
    $kelas = $_POST['kelas'];
    $pass = sha1($npm);
    $sumber = @$_FILES['foto']['tmp_name'];
    $target = '../assets/img/user/';
    $nama_gambar = @$_FILES['foto']['name'];

    // Validasi untuk memastikan semua field terisi
    if (empty($npm) || empty($nama) || empty($tempat) || empty($tgl) || empty($jk) || empty($alamat) || empty($th_masuk) || empty($kelas) || empty($nama_gambar)) {
        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: 'Semua field wajib diisi!',
            }).then(() => {
                window.location.href = '?page=siswa&act=add'; 
            });
        </script>";
        exit();
    }

    $pindah = move_uploaded_file($sumber, $target . $nama_gambar);

    if ($pindah) {
        $save = mysqli_query($con, "INSERT INTO tb_mahasiswa 
        VALUES(NULL, '$npm', '$nama', '$tempat', '$tgl', '$jk', '$alamat', '$pass', '$nama_gambar', '1', '$th_masuk', '$kelas')");
        
        if ($save) {
            echo "
            <script>
                setTimeout(function () { 
                    Swal.fire({
                        title: 'Berhasil Menambahkan Mahasiswa',
                        text: '($nama) berhasil ditambahkan!',
                        icon: 'success',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.replace('?page=siswa');
                        }
                    });
                }, 10);
            </script>";
        } else {
            echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menyimpan data: " . mysqli_error($con) . "',
                    confirmButtonColor: '#d33'
                });
            </script>";
        }
    } else {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Upload Gagal!',
                text: 'Upload foto gagal. Periksa kembali file dan folder tujuan!',
                confirmButtonColor: '#d33'
            });
        </script>";
    }

} elseif (isset($_POST['editSiswa'])) {

    $gambar = @$_FILES['foto']['name'];

    // Validasi untuk memastikan semua field terisi saat edit
    if (empty($_POST['npm']) || empty($_POST['nama']) || empty($_POST['tempat']) || 
        empty($_POST['tgl']) || empty($_POST['jk']) || empty($_POST['alamat']) || 
        empty($_POST['th_masuk']) || empty($_POST['kelas'])) {
        
        echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: 'Semua field wajib diisi!',
            }).then(() => {
                window.location.href = '?page=siswa&act=edit&id=" . $_POST['id'] . "';
            });
        </script>";
        exit();
    }

    if (!empty($gambar)) {
        move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/img/user/$gambar");
        $ganti = mysqli_query($con, "UPDATE tb_mahasiswa SET foto='$gambar' WHERE id_mahasiswa='$_POST[id]'");
    }

    $editSiswa = mysqli_query($con, "UPDATE tb_mahasiswa SET 
        nama_mahasiswa='$_POST[nama]', 
        tempat_lahir='$_POST[tempat]', 
        tgl_lahir='$_POST[tgl]', 
        jk='$_POST[jk]', 
        alamat='$_POST[alamat]', 
        id_mkelas='$_POST[kelas]', 
        th_angkatan='$_POST[th_masuk]' 
        WHERE id_mahasiswa='$_POST[id]'");

    if ($editSiswa) {
        echo "
        <script>
            setTimeout(function () { 
                Swal.fire({
                    title: 'Berhasil Mengubah Data Mahasiswa',
                    text: 'Data ($_POST[nama]) berhasil diubah!',
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.replace('?page=siswa');
                    }
                });
            }, 10);
        </script>";
    } else {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat memperbarui data: " . mysqli_error($con) . "',
                confirmButtonColor: '#d33'
            });
        </script>";
    }
}
?>
