<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php 
$del = mysqli_query($con,"DELETE FROM tb_mahasiswa WHERE id_mahasiswa='$_GET[id]'");
if ($del) {
    echo "
    <script>
        Swal.fire({
            title: 'Data Terhapus!',
            text: 'Data Mahasiswa berhasil dihapus.',
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?page=siswa';
            }
        });
    </script>";
} else {
    echo "
    <script>
        Swal.fire({
            title: 'Error!',
            text: 'Gagal menghapus data Mahasiswa.',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'Coba Lagi'
        });
    </script>";
}
?>
