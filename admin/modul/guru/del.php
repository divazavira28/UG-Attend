<!-- Tambahkan pustaka SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
// Pastikan parameter id tersedia
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Menghindari SQL injection
    $del = mysqli_query($con, "DELETE FROM tb_dosen WHERE id_dosen=$id");

    if ($del) {
        // Jika berhasil dihapus, tampilkan alert sukses dengan SweetAlert2
        echo "
        <script>
            Swal.fire({
                title: 'Data Berhasil Dihapus!',
                text: 'Data dosen telah dihapus dari sistem.',
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?page=guru';
                }
            });
        </script>";
    } else {
        // Jika gagal dihapus, tampilkan alert error dengan SweetAlert2
        echo "
        <script>
            Swal.fire({
                title: 'Gagal Menghapus Data!',
                text: 'Terjadi kesalahan saat menghapus data.',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        </script>";
    }
}
?>
