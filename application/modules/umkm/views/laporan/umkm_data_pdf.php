<?php
$tanggal_ini =  ''. date('d', strtotime('NOW'));
$bulan_ini = $this->fungsi->bulan(date('m', strtotime('NOW')));
$tahun_ini =  ''. date('Y', strtotime('NOW'));

			$unit = $this->session->userdata('user_id');
			$no_skpd = $this->db->query("SELECT * FROM users WHERE id = '".$unit."'")->row('unit_skpd');

	$this->pdf = new TCPDF('P','mm',array('330','210'), true, 'UTF-8', false);
		// set document information
        $this->pdf->SetSubject('PDF');
        $this->pdf->SetKeywords(''); 
		$this->pdf->setPrintHeader(false);
		$this->pdf->SetDisplayMode('real',$mode='UseOC');
		$this->pdf->setPrintFooter(false);
		
        // set font
        $this->pdf->SetFont('helvetica', '', 9);
		$this->pdf->SetMargins(0,5,0,true);

$this->pdf->setJPEGQuality(75);
$this->pdf->SetAutoPageBreak(TRUE, '10');
$this->pdf->AddPage();


$kop_surat = '<h3 align="center" style="line-height:0.8em">DATABASE UMKM</h3>
<h2 align="center" style="line-height:0.8em">DINAS KOPERASI DAN USAHA MIKRO</h2>
<h3 align="center" style="line-height:0.8em">KABUPATEN BANYUWANGI</h3>';
$this->pdf->MultiCell(0, 0, $kop_surat, $border=0, $align='L', $fill=0, $ln=1, $x='2', $y ='6', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);

$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='26', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='27.2', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='27.3', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='27.4', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='27.5', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='27.6', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='27.7', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
$h = '<HR/>';
$this->pdf->MultiCell(206, 0, $h, $border=0, $align='C', $fill=0, $ln=1, $x='2', $y='27.8', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);

$profil = '<strong>DATA KELEMBAGAAN</strong><br/><strong>______________________</strong><br/>
<table>
<tr>
<td width="150">NAMA USAHA</td>
<td  width="20">:</td>
<td width="500" style="font-weight:bold">'.$umkm_kelembagaan->NAMA_USAHA.'</td>
</tr>
<tr>
<td width="150">NAMA PEMILIK</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->NAMA_PEMILIK.'</td>
</tr>
<tr>
<td width="150">KECAMATAN</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->NAMA_KEC.'</td>
</tr>
<tr>
<td width="150">DESA / KELURAHAN</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->NAMA_KEL.'</td>
</tr>
<tr>
<td width="150">ALAMAT</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->ALAMAT.'</td>
</tr>
<tr>
<td width="150">TELEPON</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->NO_TELP.'</td>
</tr>
<tr>
<td width="150">E-MAIL</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->EMAIL.'</td>
</tr>
<tr>
<td width="150">TAHUN BERDIRI</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->THN_BERDIRI.'</td>
</tr>
<tr>
<td width="150">KLASIFIKASI USAHA (KBLI 2015)</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->KAT_KBLI.'</td>
</tr>
<tr>
<td width="150">DESKRIPSI USAHA</td>
<td  width="20">:</td>
<td>'.$umkm_kelembagaan->DESC_USAHA.'</td>
</tr>
<tr>
<td width="150" style="font-weight:bold"><br/></td>
<td  width="20"></td>
<td></td>
</tr>
<tr>
<td width="150" style="font-weight:bold"></td>
<td  width="20"></td>
<td width="150" style="font-weight:bold">DATA TIME SERIES</td>
</tr>

<tr>
<td width="150" style="font-weight:bold"><u>DATA KLASIFIKASI</u></td>
<td  width="20"></td>
<td></td>
</tr>
</table>
<table border="1" cellspacing="0" cellpadding="2" style="width:100%">
<tr style="font-weight:bold">
<th width="25" align="center">NO</th>
<th width="150" align="center">ASSET</th>
<th width="100" align="center">NILAI JUAL</th>
<th width="250" align="center">KLASIFIKASI</th>
<th width="50" align="center">TAHUN</th>
</tr>';
$no=0;
foreach($umkm_klasifikasi as $klas_row)
{ $no++;
$profil .='
<tr>
<td align="center">'.$no.'</td>
<td>'.$klas_row->ASSET.'</td>
<td>'.$klas_row->NILAI_JUAL.'</td>
<td>'.$klas_row->KLASIFIKASI.'</td>
<td align="center">'.$klas_row->TAHUN.'</td>
</tr>';
}
$profil .='
</table><br/>';
$profil .='<strong>DATA PRODUKSI</strong><br/>
<table border="1" cellspacing="0" cellpadding="2" style="width:100%">
<tr style="font-weight:bold">
<th width="25" align="center">NO</th>
<th width="150" align="center">JENIS PRODUK</th>
<th width="100" align="center">DESKRIPSI PRODUK</th>
<th width="250" align="center">KAPASITAS PRODUKSI</th>
<th width="50" align="center">TAHUN</th>
</tr>';
$no_prod=0;
foreach($umkm_produksi as $prod_row)
{ $no_prod++;
$profil .='
<tr>
<td align="center">'.$no_prod.'</td>
<td>'.$prod_row->JNS_PRODUK_SATU.'</td>
<td>'.$prod_row->DESC_PRODUK_SATU.'</td>
<td>'.$prod_row->Kapasitas_Produksi_SATU.'</td>
<td align="center">'.$prod_row->TAHUN.'</td>
</tr>';
}
$profil .='
</table><br/>';
$profil .='<strong>DATA PEMASARAN</strong><br/>
<table border="1" cellspacing="0" cellpadding="2" style="width:100%">
<tr style="font-weight:bold">
<th width="25" align="center">NO</th>
<th width="150" align="center">KELOMPOK PRODUK</th>
<th width="100" align="center">JENIS PRODUK</th>
<th width="250" align="center">AREA PEMASARAN</th>
<th width="50" align="center">TAHUN</th>
</tr>';
$no_pasar=0;
foreach($umkm_pemasaran as $pasar_row)
{ $no_pasar++;
$profil .='
<tr>
<td align="center">'.$no_pasar.'</td>
<td>'.$pasar_row->Kelompok_Produk.'</td>
<td>'.$pasar_row->Jenis_Produk.'</td>
<td>'.$pasar_row->Area_Pemasaran.'</td>
<td align="center">'.$pasar_row->TAHUN.'</td>
</tr>';
}
$profil .='
</table><br/>';

$profil .='<strong>DATA TENAGA KERJA</strong><br/>
<table border="1" cellspacing="0" cellpadding="2" style="width:100%">
<tr style="font-weight:bold">
<th width="25" align="center">NO</th>
<th width="150" align="center">LAKI-LAKI</th>
<th width="100" align="center">PEREMPUAN</th>
<th width="250" align="center">KEANGGOTAAN BPJS</th>
<th width="50" align="center">TAHUN</th>
</tr>';
$no_naker=0;
foreach($umkm_tenaga_kerja as $naker_row)
{ $no_naker++;
$profil .='
<tr>
<td align="center">'.$no_naker.'</td>
<td>'.$naker_row->TNG_L.'</td>
<td>'.$naker_row->TNG_P.'</td>
<td>'.$naker_row->JML_BPJS_NAKER.'</td>
<td align="center">'.$naker_row->TAHUN.'</td>
</tr>';
}
$profil .='
</table><br/>';

$profil .='<strong>DATA FASILITAS DARI PEMERINTAH</strong><br/>
<table border="1" cellspacing="0" cellpadding="2" style="width:100%">
<tr style="font-weight:bold">
<th width="25" align="center">NO</th>
<th width="150" align="center">PELATIHAN</th>
<th width="100" align="center">PENDAMPINGAN</th>
<th width="250" align="center">PERIJINAN</th>
<th width="50" align="center">TAHUN</th>
</tr>';
$no_faspem=0;
foreach($umkm_fasilitas_pemerintah as $faspem_row)
{ $no_faspem++;
$profil .='
<tr>
<td align="center">'.$no_faspem.'</td>
<td>'.$faspem_row->Pelatihan.'</td>
<td>'.$faspem_row->Pendampingan.'</td>
<td>'.$faspem_row->Perijinan.'</td>
<td align="center">'.$faspem_row->TAHUN.'</td>
</tr>';
}
$profil .='
</table><br/>';
$this->pdf->MultiCell(0, 0, $profil, $border=0, $align='L', $fill=0, $ln=1, $x='2', $y ='30', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);



//Close and output PDF document
$this->pdf->Output('Laporan.pdf', 'I');
?>


