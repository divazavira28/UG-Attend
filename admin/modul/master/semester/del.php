<?php 
$del = mysqli_query($con,"DELETE FROM tb_semester WHERE id_semester=".intval($_GET['id']));
if ($del) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data telah dihapus!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href='?page=master&act=semester';
                }
            });
        });
    </script>";	
} else {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Gagal!',
                text: 'Data gagal dihapus!',
                icon: 'error',
                confirmButtonText: 'Coba Lagi'
            });
        });
    </script>";
}
?>
