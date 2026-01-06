function formatNumber(input)
{
    var num = input.value.replace(/\,/g,'');
    if(!isNaN(num)){
    if(num.indexOf('.') > -1){
    num = num.split('.');
    num[0] = num[0].toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,').split('').reverse().join('').replace(/^[\,]/,'');
    if(num[1].length > 2){
    alert('You may only enter two decimals!');
    num[1] = num[1].substring(0,num[1].length-1);
    } input.value = num[0]+'.'+num[1];
    } else{ input.value = num.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,').split('').reverse().join('').replace(/^[\,]/,'') };
    }
    else{ alert('Anda hanya diperbolehkan memasukkan angka!');
    input.value = input.value.substring(0,input.value.length-1);
    }
}


function send_form(formObj,action,responseDIV)
{
    $.ajax({
        url: site+action, 
        data: $(formObj.elements).serialize(), 
        success: function(response){
                $(responseDIV).html(response);
            },
        type: "post", 
        dataType: "html"
    }); 
    return false;
}

function modalku(urlnya){
// create the backdrop and wait for next modal to be triggered
$('body').modalmanager('loading');	
	setTimeout(function(){
		$('#ajax-modalin').load(urlnya, '', function(){
		$('#ajax-modal').modal();			
		});		
	}, 200);
	
}


$('#ajax-modal').on('hide', function() {
   // console.log('hide');
	$('#ajax-modalin').html('');
});



function load_no_loading(page,div){
    $.ajax({
        url: site+page,
        success: function(response){
            $(div).html(response);
        },
        dataType:"html"  		
    });
    return false;
}


function notif(isi)
{
 $('.center').notify({
    message: { html: isi}
  }).show(); 
}