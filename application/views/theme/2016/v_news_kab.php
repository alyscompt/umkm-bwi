<div class="panel panel-success">
                        <div class="panel-heading">
                          <i class="glyphicon glyphicon-list-alt"></i>&nbsp; Berita Daerah
                        </div>
                        <div class="panel-body " style="margin-bottom:-0.7em">
						<div class="row">
<div class="col-sm-12"> 


  <div id="beritadaerah"></div>
  
</div></div></div></div>

<script>
function getberitadaerah(){

	$.ajax({
	  url: 'http://banyuwangikab.go.id/beritakab/newjson/0/jsoncallback',
	  dataType: 'jsonp',
	  jsonpCallback: 'jsoncallback',
	  timeout: '3000',
	  success: function(data){
			$.each(data, function(i, item){
				var str = item.introtext;	
				var judul = item.title;
				var tanggal = item.created;	
				//var gambar = item.images;
				if(item.images)
				{
					var gambar = 'http://banyuwangikab.go.id/media/berita/images/'+ item.images;
				}
				else
				{
					var gambar = 'http://tpid.banyuwangikab.go.id/assets/2016/image/tpid.jpg';
				}			
				if(item.thumbs){
				var img = '';	
				}else{
					var img = '';
				}				
				$('#beritadaerah').append(
				'<div class="panel panel-default"><div class="panel-body"><div class="media"><div class="media-body"><h5 class="media-heading"><i class="glyphicon glyphicon-blackboard"></i>&nbsp; <a href="http://banyuwangikab.go.id/berita-daerah/'+item.alias+'.html" target="_blank">' + judul + '</a></h5></div></div></div></div> '
				);
			});
	  }
	});
}

$(document).ready(function(){ 
    getberitadaerah();
}); 


$(function(){
		$("#beritadaerah2").slimScroll({
			height: "300px"
		});
	});

</script>