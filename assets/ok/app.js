

function load(page,div){
   var image_load = "<i class='fa fa-refresh fa-spin'></i>";
    $.ajax({
        url: site+page,
        beforeSend: function(){
            $(div).html(image_load);
        },

        success: function(response){
            $(div).html(response);
        },

      	error: function (xhr, ajaxOptions, thrownError) {
        	alert(xhr.status);
        	alert(thrownError);
      	},
        dataType:"html"  		
    });
    return false;
}



function ajaxmodal(urlnya){
		$('#ajax-modalin').load(urlnya, '', function(){
		$('#ajax-modal').modal();			
		});		
}


