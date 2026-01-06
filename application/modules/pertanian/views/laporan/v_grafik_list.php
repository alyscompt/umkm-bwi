<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');?>





 <script type="text/javascript">
jQuery.noConflict();

var example = 'line-basic', 
theme = 'default';

(function($){ // encapsulate jQuery
	$(function () {
    $('#containerss').highcharts({
        title: {
            text: 'Statistik Pertanian',
            x: -20 //center
        },
        subtitle: {
            text: 'Sumber : Dinas Pertanian Kehutanan dan Perkebunan',
            x: -20
        },
        xAxis: {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
        },
        yAxis: {
            title: {
                text: 'Produksi (Ton)'
            },
            plotLines: [{
                value: 0,
                width: 1,
                color: '#808080'
            }]
        },
        tooltip: {
            valueSuffix: ' (Ton)'
        },
        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'middle',
            borderWidth: 0
        },
        series: [{
            name: 'Beras',
            data: [<?php foreach($list_beras as $berass) : ?>{<?php echo '"'.$berass->PRODUKSI.'",'; ?>}<?php endforeach ?>]
        }, {
            name: 'Jagung',
            data: [-0.2, 0.8, 5.7, 11.3, 17.0, 22.0, 24.8, 24.1, 20.1, 14.1, 8.6, 2.5]
        }, {
            name: 'Kedelai',
            data: [-0.9, 0.6, 3.5, 8.4, 13.5, 17.0, 18.6, 17.9, 14.3, 9.0, 3.9, 1.0]
        }, {
            name: 'Ubi',
            data: [3.9, 4.2, 5.7, 8.5, 11.9, 15.2, 17.0, 16.6, 14.2, 10.3, 6.6, 4.8]
        }, {
            name: 'Kacang',
            data: [5, 2.2, 5.7, 1.5, 14.9, 15.2, 17.0, 16.6, 10.2, 12.3, 4.6, 12.8]
        }]
    });
});
})(jQuery);
jQuery(document).ready(function(){jQuery("#view-menu").click(function(e){jQuery("#wrap").toggleClass("toggled")}),jQuery("#sidebar-close").click(function(e){jQuery("#wrap").removeClass("toggled")}),jQuery(document).keydown(function(e){var t;"INPUT"!=e.target.tagName&&(39==e.keyCode?t=document.getElementById("next-example"):37==e.keyCode&&(t=document.getElementById("previous-example")),t&&(location.href=t.href))}),jQuery("#switcher-selector").bind("change",function(){var e=jQuery(this).val();return e&&(window.location=e),!1})});
  </script>
  
  <div class="chart-container">
							
						<script src="<?php echo base_url();?>assets/highcharts.js"></script>
<script src="<?php echo base_url();?>assets/exporting.js"></script>

<div id="containerss" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
							
					</div>



	
