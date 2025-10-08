<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
if (isset($_GET['id'])) {
    // Pastikan koneksi ke database sudah ada
    $id = intval($_GET['id']); // Menggunakan intval untuk menghindari SQL injection

    // Pastikan ID valid
    if ($id > 0) {
        // Menggunakan prepared statement untuk menghindari SQL injection
        $stmt = $con->prepare("DELETE FROM tb_mkelas WHERE id_mkelas = ?");
        $stmt->bind_param("i", $id); // Menyambungkan parameter dengan tipe integer
        $del = $stmt->execute();

        if ($del) {
            echo "
            <script type='text/javascript'>
            setTimeout(function () { 
                Swal.fire({
                    title: 'Data Dihapus!',
                    text: 'Data kelas berhasil dihapus.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745'
                });    
            }, 10);  
            window.setTimeout(function(){ 
                window.location.replace('?page=master&act=kelas');
            }, 3000);   
            </script>";
        } else {
            echo "
            <script type='text/javascript'>
            setTimeout(function () { 
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Data kelas gagal dihapus.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });    
            }, 10);  
            </script>";
        }
        $stmt->close();
    } else {
        echo "<script>
        Swal.fire({
            title: 'Error!',
            text: 'ID kelas tidak valid.',
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: '#dc3545'
        });
        </script>";
    }
}
?>
