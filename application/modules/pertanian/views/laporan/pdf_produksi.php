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


$kop_surat = '<h3 align="center" style="line-height:0.8em">LAPORAN '.$produksi.'</h3>
<h2 align="center" style="line-height:0.8em">DINAS PERTANIAN, KEHUTANAN DAN PERKEBUNAN</h2>
<h3 align="center" style="line-height:0.8em">TIM PENGENDALI INFLASI DAERAH KABUPATEN BANYUWANGI</h3>';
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
$bulan_lap = $this->fungsi->bulan($bulan_pil);
$profil = '
<table>
<tr>
<td width="110">Kecamatan</td>
<td  width="20">:</td>
<td>'.$kecamatan.'</td>
</tr>
<tr>
<td width="110">Kabupaten / Kota</td>
<td  width="20">:</td>
<td>Banyuwangi</td>
</tr>
<tr>
<td width="110">Bulan / Tahun</td>
<td  width="20">:</td>
<td>'.$bulan_lap.' '.$tahun_pil.'</td>
</tr>
</table>';
$this->pdf->MultiCell(0, 0, $profil, $border=0, $align='L', $fill=0, $ln=1, $x='2', $y ='30', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);


$isi ='<table border="1" cellspacing="0" cellpadding="2" style="width:100%">';
$isi .='<tr>
<th width="20" align="center">No</th>
<th width="120" align="center">Jenis Komoditas</th>
<th width="120" align="center">Luas Panen (Ha)</th>
<th width="120" align="center">Provitas (Ku)</th>
<th width="195" align="center">Produksi (Ton)</th>
</tr>
';
$no = 0;
$total_luas = 0;
$total_provitas = 0;
$total_produksi = 0;
foreach($list as $isi_kolom)
  {   $no++;	 
	  $isi .='
	   <tr>
	   <td width="20" align="center">'.$no.'</td>
	   <td width="120" align="left">'.$isi_kolom->NAMA_KOMODITAS.'</td>     
	   <td width="120" align="right">'.number_format($isi_kolom->LUAS_PANEN,0,",",".").'</td>
	   <td width="120" align="right">'.$isi_kolom->PROVITAS.'</td>     
	   <td width="195" align="right">'.number_format($isi_kolom->PRODUKSI,0,",",".").'</td>
	   </tr>
	   '; 
	   	$total_luas += $isi_kolom->LUAS_PANEN;
		$total_provitas += $isi_kolom->PROVITAS;
		$total_produksi += $isi_kolom->PRODUKSI;
  }
$isi .='
 <tr style="font-weight:bold;">
	   <td width="20" align="center"></td>
	   <td width="120" align="right">JUMLAH</td>     
	   <td width="120" align="right">'.number_format($total_luas,0,",",".").'</td>
	   <td width="120" align="right">'.round($total_provitas,2).'</td>     
	   <td width="195" align="right">'.number_format(round($total_produksi,2),0,",",".").'</td>
	   </tr>
</table>';
$this->pdf->MultiCell(0, 0, $isi, $border=0, $align='L', $fill=0, $ln=1, $x='2', $y ='45', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
//Close and output PDF document
$this->pdf->Output('Laporan.pdf', 'I');
?>


