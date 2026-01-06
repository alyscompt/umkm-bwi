<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');?>




<script type="text/javascript">
	
			$(document).ready(function(){		
			
			//var line1 = [['Nissan', 4],['Porche', 6],['Acura', 2],['Aston Martin', 5],['Rolls Royce', 6]];
		 	var line1 = [<?php $i=0; foreach($list as $y): $i++; ?>[<?php echo "'" ?><?php echo $y->NAMA_KOMODITAS ?><?php echo "'" ?>,<?php echo $y->PRODUKSI ?> <?php $data[$i] = $y->PRODUKSI ?>],<?php endforeach ?>];
			$('#chart3').jqplot([line1], {
				//title:'Bar Chart with Custom Colors',
				// Provide a custom seriesColors array to override the default colors.
				
				//seriesColors:['#C7754C', '#00749F', '#73C774', '#85802b'],
				
				/*if($value <= 30) echo "'#CC0000',"; //merah
								else if($value <= 50) echo "'#FF9900',"; //oranye
								else if($value <= 70) echo "'#FFFF00',"; //kuning
								else if($value <= 90) echo "'#99CC00',"; //kuning ijo
								else echo "'#006600',"; }// hijau?>], */
								
				seriesColors:[<?php foreach($data as $x => $value ) { 								
								if($value >= 0 && $value <= 100) echo "'#C7754C',"; //merah
								else if($value >= 100 && $value <= 300) echo "'#00749F',"; //oranye
								else if($value >= 300 && $value <= 500) echo "'#99CC00',"; //kuning
								else if($value >= 500 && $value <= 700) echo "'#85802b',"; //kuning ijo
								else echo "'#006600',"; } ?>], 
				
				seriesDefaults:{
					renderer:$.jqplot.BarRenderer,
					rendererOptions: {
						// Set varyBarColor to tru to use the custom colors on the bars.
						varyBarColor: true
					}
				},
				axes:{
					xaxis:{
						renderer: $.jqplot.CategoryAxisRenderer
					}
				}
			});
		});
	
	</script>
	
	
	<div class="box">            
<div class="box-body">			 
 <div class="srollwrap">	
<div class="jqplot-target" id="chart3"  style="margin-top:20px; margin-left:20px; min-height:300px"> </div>
</div>           
</div> </div>


<script type="text/javascript">
$(function () {
    $('#container').highcharts({
        chart: {
            type: 'spline'
        },
        title: {
            text: 'Perkembangan Ketersediaan Komoditas Perikanan'
        },
        subtitle: {
            text: 'Kabupaten Banyuwangi'
        },
        xAxis: {
            type: 'datetime',
            dateTimeLabelFormats: { // don't display the dummy year
                month: '%e. %b',
                year: '%b'
            },
            title: {
                text: 'Date'
            }
        },
        yAxis: {
            title: {
                text: 'Ketersediaan (ton)'
            },
            min: 0
        },
        tooltip: {
            headerFormat: '<b>{series.name}</b><br>',
            pointFormat: '{point.x:%e. %b}: {point.y:.2f}'
        },

        plotOptions: {
            spline: {
                marker: {
                    enabled: true
                }
            }
        },

        series: [{
            name: 'Luas Panen (Ha)',
            // Define the data points. All series have a dummy year
            // of 1970/71 in order to be compared on the same x axis. Note
            // that in JavaScript, months start at 0 for January, 1 for February etc.
            data: [<?php $i=0; foreach($perikanan as $ikan): $i++; ?>
                [Date.UTC(<?php echo $ikan->TAHUN ?>, <?php if($ikan->BULAN == '1') { echo '1'; } else if($ikan->BULAN == '2') { echo '2'; } else if($ikan->BULAN == '3') { echo '3'; } else if($ikan->BULAN == '4') { echo '4'; } else if($ikan->BULAN == '5') { echo '5'; } else if($ikan->BULAN == '6') { echo '6'; } else if($ikan->BULAN == '7') { echo '7'; } else if($ikan->BULAN == '8') { echo '8'; } else if($ikan->BULAN == 9) { echo 9; } else if($ikan->BULAN == 10) { echo 10; } else if($ikan->BULAN == '11') { echo '11'; } else if($ikan->BULAN == '12') { echo '12'; } ?>,0),<?php echo $ikan->PRODUKSI ?>],
              <?php endforeach ?> 
            ]
        }, {
            name: 'Produksi',
             data: [<?php $i=0; foreach($perikanan as $ikan_dua): $i++; ?>
                [Date.UTC(<?php echo $ikan_dua->TAHUN ?>,  <?php if($ikan->BULAN == '1') { echo '1'; } else if($ikan->BULAN == '2') { echo '2'; } else if($ikan->BULAN == '3') { echo '3'; } else if($ikan->BULAN == '4') { echo '4'; } else if($ikan->BULAN == '5') { echo '5'; } else if($ikan->BULAN == '6') { echo '6'; } else if($ikan->BULAN == '7') { echo '7'; } else if($ikan->BULAN == '8') { echo '8'; } else if($ikan->BULAN == '9') { echo '9'; } else if($ikan->BULAN == '10') { echo '10'; } else if($ikan->BULAN == '11') { echo '11'; } else if($ikan->BULAN == '12') { echo '12'; } ?>,0),<?php echo $ikan_dua->HARGA_KG ?>],
              <?php endforeach ?> 
            ]
        }, {
            name: 'Ketersediaan',
              data: [<?php $i=0; foreach($perikanan as $ikan_tiga): $i++; ?>
                [Date.UTC(<?php echo $ikan_tiga->TAHUN ?>,  <?php if($ikan->BULAN == '1') { echo '1'; } else if($ikan->BULAN == '2') { echo '2'; } else if($ikan->BULAN == '3') { echo '3'; } else if($ikan->BULAN == '4') { echo '4'; } else if($ikan->BULAN == '5') { echo '5'; } else if($ikan->BULAN == '6') { echo '6'; } else if($ikan->BULAN == '7') { echo '7'; } else if($ikan->BULAN == '8') { echo '8'; } else if($ikan->BULAN == '9') { echo '9'; } else if($ikan->BULAN == '10') { echo '10'; } else if($ikan->BULAN == '11') { echo '11'; } else if($ikan->BULAN == '12') { echo '12'; } ?>,0),<?php echo $ikan_tiga->NIL_PRODUKSI ?>],
              <?php endforeach ?> 
            ]
        }]
    });
});
  </script>
  
  <div class="chart-container">		

<div id="container" style=""></div>
							
					</div>



	
