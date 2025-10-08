<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Dosen</h4>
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
                <a href="#">Data Dosen</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">Tambah Dosen</a>
            </li>
        </ul>
    </div>
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="h4">Tambah Data Dosen</h3>
                </div>
                <div class="card-body">
                    <form id="dosenForm" action="?page=guru&act=proses" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>NIP/NUPTK</label>
                            <input name="nip" type="text" class="form-control" placeholder="NIP/NUPTK">
                        </div>

                        <div class="form-group">
                            <label>Nama Lengkap Dosen</label>
                            <input name="nama" type="text" class="form-control" placeholder="Nama Lengkap Dosen">
                        </div>

                        <div class="form-group">
                            <label>Email Dosen</label>
                            <input name="email" type="text" class="form-control" placeholder="Email Dosen">
                        </div>

                        <div class="form-group">
                            <p>
                                <img src="../assets/img/user/<?=$data['foto']; ?>" class="img-fluid rounded-circle kotak" style="height: 65px; width: 65px;">
                            </p>
                            <label>Foto</label>
                            <input type="file" name="foto">
                        </div>

                        <div class="form-group">
                            <button name="saveGuru" type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                            <a href="javascript:history.back()" class="btn btn-danger"><i class="fa fa-chevron-left"></i> Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Validasi -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('dosenForm').onsubmit = function(event) {
    var nip = document.querySelector('input[name="nip"]').value;
    var nama = document.querySelector('input[name="nama"]').value;
    var email = document.querySelector('input[name="email"]').value;
    var foto = document.querySelector('input[name="foto"]').value;

    if (nip === "" || nama === "" || email === "" || foto === "") {
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Semua kolom wajib diisi!',
        });
        event.preventDefault(); 
    }
};
</script>
