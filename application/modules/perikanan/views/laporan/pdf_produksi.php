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
<h2 align="center" style="line-height:0.8em">DINAS KELAUTAN DAN PERIKANAN</h2>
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
<th width="120" align="center">Jenis Ikan</th>
<th width="120" align="center">Produksi (Kg)</th>
<th width="120" align="center">Harga / Kg (Rp)</th>
<th width="195" align="center">Nilai Produksi (Rp)</th>
</tr>
';
$no = 0;
$nil_produksi = 0;
$total_produksi = 0;
$total_hrga_kg = 0;
$total_nil_produksi = 0;
foreach($list as $isi_kolom)
  {   $no++;
	  $nil_produksi = $isi_kolom->PRODUKSI * $isi_kolom->HARGA_KG;  
	  $isi .='
	   <tr>
	   <td width="20" align="center">'.$no.'</td>
	   <td width="120" align="left">'.$isi_kolom->NAMA_KOMODITAS.'</td>     
	   <td width="120" align="right">'.$isi_kolom->PRODUKSI.'</td>
	   <td width="120" align="right">'.number_format($isi_kolom->HARGA_KG,0,",",".").'</td>     
	   <td width="195" align="right">'.number_format($nil_produksi,0,",",".").'</td>
	   </tr>
	   '; 
	   	$total_produksi += $isi_kolom->PRODUKSI;
		$total_hrga_kg += $isi_kolom->HARGA_KG;
		$total_nil_produksi += $nil_produksi;
  }
$isi .='
 <tr style="font-weight:bold;">
	   <td width="20" align="center"></td>
	   <td width="120" align="right">JUMLAH</td>     
	   <td width="120" align="right">'.$total_produksi.'</td>
	   <td width="120" align="right">'.number_format($total_hrga_kg,0,",",".").'</td>     
	   <td width="195" align="right">'.number_format($total_nil_produksi,0,",",".").'</td>
	   </tr>
</table>';
$this->pdf->MultiCell(0, 0, $isi, $border=0, $align='L', $fill=0, $ln=1, $x='2', $y ='45', $reseth=true, $stretch=0, $ishtml=true, $autopadding=true, $maxh=0);
//Close and output PDF document
$this->pdf->Output('Laporan.pdf', 'I');
?>


