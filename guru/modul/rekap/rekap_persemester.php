 <?php
$time = time();
// Skrip berikut ini adalah skrip yang bertugas untuk meng-export data tadi ke excell
// header("Content-type: application/vnd-ms-excel");
// header("Content-Disposition: attachment; filename=DAFTAR-HADIR-$time.xls");
?>
<?php 
include '../../../config/db.php';
 ?>
<style>

	td.rotate{
		transform:
		/*nomor magic*/
		translate(1px,1px)
		rotate(270deg);
		/*width: 3px;*/
		padding: 0px;
		word-spacing:none;
		white-space: nowrap;
			/*	padding:0px;
		white-space: nowrap;
		position: absolute;
		height: 40px;
		-webkit-transform: rotate(270deg);
		-moz-transform: rotate(270deg);
		-ms-transform: rotate(270deg);
		-o-transform: rotate(270deg);
		transform: rotate(270deg);*/

		/*transform: 
		translate(0px,0px)
		rotate(270deg);
		padding: 0px;
		word-spacing:none;
		white-space: nowrap;*/
	}
</style>
<?php 
// tampilkan data mengajar
$kelasMengajar = mysqli_query($con,"SELECT * FROM tb_mengajar 
    INNER JOIN tb_dosen ON tb_mengajar.id_dosen=tb_dosen.id_dosen
    INNER JOIN tb_master_mapel ON tb_mengajar.id_mapel=tb_master_mapel.id_mapel
    INNER JOIN tb_mkelas ON tb_mengajar.id_mkelas=tb_mkelas.id_mkelas
    INNER JOIN tb_semester ON tb_mengajar.id_semester=tb_semester.id_semester
    WHERE tb_mengajar.id_mengajar = '$_GET[pelajaran]' 
    AND tb_mengajar.id_mkelas = '$_GET[kelas]'
");
foreach ($kelasMengajar as $d) 




	// tampilkan data absen

$qry = mysqli_query($con,"SELECT * FROM _logabsensi 
INNER JOIN tb_mahasiswa ON _logabsensi.id_mahasiswa=tb_mahasiswa.id_mahasiswa
INNER JOIN tb_mengajar ON _logabsensi.id_mengajar=tb_mengajar.id_mengajar
INNER JOIN tb_mkelas ON tb_mengajar.id_mkelas=tb_mkelas.id_mkelas
INNER JOIN tb_semester ON tb_mengajar.id_semester=tb_semester.id_semester
	 GROUP BY _logabsensi.id_mahasiswa  ORDER BY _logabsensi.id_mahasiswa ASC  ");




// $tglTerakhir = date('t',strtotime($tglBulan));
$tglTerakhir = 14;


 ?>
 <style>
 	body{
 		font-family: arial;
 	}
 </style>
 <table width="100%">
 	<tr>
 		<td>
 			<img src="../../../assets/img/LOGO1.png" width="130">
 		</td>
 		<td>
 			<center>
 				<h1>
 					ABSENSI MAHASISWA <br>
 					<small> UNIVERSITAS GUNADARMA</small>
 				</h1>
 				<hr>
 				<em>
				 Jl. Margonda Raya No.100 Kampus D, Pondok Cina, Kecamatan Beji<br> Kota Depok, Provinsi Jawa Barat Kode Pos 16431 <br>
 				<b>Email : mediacenter@gunadarma.ac.id Telp/WhatsApp+628-1212-9955-61</b> 
 				</em>
 	
 			</center>
 		</td>
 		<td>

 			<table width="100%">
  <tr>
    <td colspan="2"><b style="border: 2px solid;padding: 7px;">
    	KELAS ( <?=strtoupper($d['nama_kelas']) ?> )
    </b> </td>
    <td>
    	<b style="border: 2px solid;padding: 7px;">
    		<?=$d['semester'] ?> |
      <?=$d['tahun_ajaran'] ?>
  </b>
  </td>
    <td rowspan="5">
    	<ul>
    		<li>H= Hadir</li>
    		<li>S = Sakit</li>
    		<li>I = Izin</li>
    		<li>A = Absen</li>
    	</ul>
</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Mata Kuliah </td>
    <td>:</td>
    <td><?=$d['mapel'] ?></td>
  </tr>
  <tr>
    <td>Dosen </td>
    <td>:</td>
    <td><?=$d['nama_dosen'] ?></td>
  </tr>
</table>
 		</td>
 	</tr>
 </table>

<hr style="height: 3px;border: 1px solid;">


<table width="100%" border="1" cellpadding="2" style="border-collapse: collapse;">
  <tr>
    <td rowspan="2" bgcolor="#EFEBE9" align="center">NO</td>
    <td rowspan="2" bgcolor="#EFEBE9" align="center" valign="middle">NAMA MAHASISWA</td>
    <td rowspan="2" bgcolor="#EFEBE9" align="center">L/P</td>
    <td colspan="<?=$tglTerakhir;?>" style="padding: 8px;"><b>Pertemuan Minggu Ke -</b></td>
    <td colspan="5" align="center" bgcolor="#EFEBE9">JUMLAH</td>
  </tr>
  <tr>
	<?php 
	for ($i = 1; $i <=$tglTerakhir ; $i++) {
	echo "<td bgcolor='#EFEBE9' align='center'>".$i."</td>";
	}


	?> 
	<td bgcolor="##c9f2ba " align="center">H</td>
	<td bgcolor="#ffe59b" align="center">S</td>
	<td bgcolor="#8ed2cc" align="center">I</td>
	<td bgcolor="#c9272e" align="center">A</td>
 
  </tr>
  	<?php 
			// tampilkan absen siswa
			$no=1;
			foreach ($qry as $ds) {
				 $warna = ($no % 2 == 1) ? "#ffffff" : "#f0f0f0";

				?>
			<tr>

  <tr bgcolor="<?=$warna; ?>">
    <td align="center"><?=$no++; ?></td>
    <td><?=$ds['nama_mahasiswa'];?></td>
    <td align="center"><?=$ds['jk'];?></td>
		<?php 
		for ($i = 1; $i <=$tglTerakhir ; $i++) {
		?>
		<td align="center" bgcolor="white">
			<?php 
			$ket = mysqli_query($con,"SELECT * FROM _logabsensi
			INNER JOIN tb_mengajar ON _logabsensi.id_mengajar=tb_mengajar.id_mengajar
			INNER JOIN tb_semester ON tb_mengajar.id_semester=tb_semester.id_semester
			WHERE _logabsensi.pertemuan_ke='$i' AND _logabsensi.id_mahasiswa='$ds[id_mahasiswa]' AND _logabsensi.id_mengajar='$_GET[pelajaran]' AND tb_mengajar.id_mkelas='$_GET[kelas]'   AND tb_semester.status=1 GROUP BY pertemuan_ke ");
			foreach ($ket as $h)
			
			// echo $h['ket'];
			if ($h['ket']=='H') {
				echo "<b style='color:#76FF03;'>H</b>";				
			}elseif ($h['ket']=='S') {
				echo "<b style='color:#4CAF50;'>S</b>";
			}elseif ($h['ket']=='I') {
				echo "<b style='color:#FFC107;'>I</b>";
			}elseif($h['ket']=='A'){
				echo "<b style='color:#D50000;'>A</b>";
			}
			

		 ?>
</td>
		
		<?php


		}

		?>

<td align="center" style="font-weight: bold;">
<?php 
$hadir = mysqli_fetch_array(mysqli_query($con,"SELECT COUNT(ket) AS hadir FROM _logabsensi
INNER JOIN tb_mengajar ON _logabsensi.id_mengajar=tb_mengajar.id_mengajar
INNER JOIN tb_semester ON tb_mengajar.id_semester=tb_semester.id_semester
WHERE _logabsensi.id_mahasiswa='$ds[id_mahasiswa]' and _logabsensi.ket='H' and _logabsensi.id_mengajar='$_GET[pelajaran]' AND tb_mengajar.id_mkelas='$_GET[kelas]'   AND tb_semester.status=1 "));
echo $hadir['hadir'];
?>


<td align="center" style="font-weight: bold;">
<?php 
$sakit = mysqli_fetch_array(mysqli_query($con,"SELECT COUNT(ket) AS sakit FROM _logabsensi
INNER JOIN tb_mengajar ON _logabsensi.id_mengajar=tb_mengajar.id_mengajar
INNER JOIN tb_semester ON tb_mengajar.id_semester=tb_semester.id_semester
WHERE _logabsensi.id_mahasiswa='$ds[id_mahasiswa]' and _logabsensi.ket='S' and _logabsensi.id_mengajar='$_GET[pelajaran]' AND tb_mengajar.id_mkelas='$_GET[kelas]'  AND tb_semester.status=1 "));
echo $sakit['sakit'];
?>


<td align="center" style="font-weight: bold;">
<?php 
$izin = mysqli_fetch_array(mysqli_query($con,"SELECT COUNT(ket) AS izin FROM _logabsensi
	INNER JOIN tb_mengajar ON _logabsensi.id_mengajar=tb_mengajar.id_mengajar
		INNER JOIN tb_semester ON tb_mengajar.id_semester=tb_semester.id_semester
 WHERE _logabsensi.id_mahasiswa='$ds[id_mahasiswa]' and _logabsensi.ket='I' and _logabsensi.id_mengajar='$_GET[pelajaran]' AND tb_mengajar.id_mkelas='$_GET[kelas]'   AND tb_semester.status=1 "));
echo $izin['izin'];
?>


<td align="center" style="font-weight: bold;">
	<?php 
$alfa = mysqli_fetch_array(mysqli_query($con,"SELECT COUNT(ket) AS alfa FROM _logabsensi
	INNER JOIN tb_mengajar ON _logabsensi.id_mengajar=tb_mengajar.id_mengajar
		INNER JOIN tb_semester ON tb_mengajar.id_semester=tb_semester.id_semester
 WHERE _logabsensi.id_mahasiswa='$ds[id_mahasiswa]' and _logabsensi.ket='A' and _logabsensi.id_mengajar='$_GET[pelajaran]' AND tb_mengajar.id_mkelas='$_GET[kelas]'   AND tb_semester.status=1 "));
echo $alfa['alfa'];

?>
</td> 

  </tr>

<?php } ?>
<tr>
    <td colspan="3" align="center">Tanggal Pertemuan</td>
    <?php 
    for ($i = 1; $i <= $tglTerakhir; $i++) { ?> 
        <td align="center">
            <em style="font: 11px;">
                <?php 
                // Query untuk mengambil data tanggal berdasarkan absensi yang diinputkan
                $query = "
                    SELECT 
                        tgl_absen 
                    FROM _logabsensi
                    INNER JOIN tb_mengajar ON _logabsensi.id_mengajar = tb_mengajar.id_mengajar
                    INNER JOIN tb_semester ON tb_mengajar.id_semester = tb_semester.id_semester
                    WHERE 
                        _logabsensi.pertemuan_ke = '$i' 
                        AND _logabsensi.id_mahasiswa = '$ds[id_mahasiswa]' 
                        AND _logabsensi.id_mengajar = '$_GET[pelajaran]' 
                        AND tb_mengajar.id_mkelas = '$_GET[kelas]'  
                        AND tb_semester.status = 1 
                    GROUP BY pertemuan_ke
                ";

                $result = mysqli_query($con, $query);
                $tgl = null; // Default jika tidak ada hasil
                foreach ($result as $row) {
                    $tgl = date('d m Y', strtotime($row['tgl_absen']));
                }

                // Tampilkan tanggal, atau tanda jika data tidak ditemukan
                echo $tgl ? $tgl : '-';
                ?>
            </em>
        </td>
    <?php } ?>
</tr>

</table>

<p></p>
<table width="100%">
	<tr>
	<!-- 	<td align="left">
			<p>
				Mengetahui
			</p>
			<p>
				Kepala Sekolah
				<br>
				<br>
				<br>
				<br>
				<br>
				-----------------------------
			</p>
		</td> -->
		<td align="right">
			<p>
				Depok, <?php echo date('d-F-Y'); ?>
			</p>
			<p>
				Dosen
				<br>
				<br>
				<br>
				<br>
				<br>
				<?=$d['nama_dosen'] ?><br>
				----------------------<br>
				NIP.-
			</p>
		</td>
	</tr>
</table>

<script>
window.print();
</script>
<td align="center" style="font-weight: bold;">
    <p style="margin: 0;">Persentase Kehadiran</p>
    <?php 
    $totalPertemuan = $tglTerakhir; 
    $hadirCount = intval($hadir['hadir']);
    $persentaseKehadiran = ($totalPertemuan > 0) ? ($hadirCount / $totalPertemuan) * 100 : 0;
    echo number_format($persentaseKehadiran, 2) . '%';
    ?>
</td>

