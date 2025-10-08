<?php 
$del = mysqli_query($con, "DELETE FROM tb_master_mapel WHERE id_mapel=$_GET[id]");
if ($del) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Data Dihapus!',
                text: 'Data berhasil dihapus dari database.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href='?page=master&act=mapel';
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
                text: 'Data gagal dihapus.',
                icon: 'error',
                confirmButtonText: 'Coba Lagi'
            });
        });
    </script>";
}
?>
