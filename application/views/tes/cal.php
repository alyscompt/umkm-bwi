<script>

$(document).ready(function() { 
    var date = new Date();
    var d = date.getDate();
    var m = date.getMonth();
    var y = date.getFullYear();
    var calendar = $('#calendar').fullCalendar({
    //configure options for the calendar
       header: {
          left: 'prev,next today',
          center: 'title',
          right: 'month,agendaWeek,agendaDay'
       },


       // this is where you specify where to pull the events from.

       events: "<?php echo base_url()?>tes/event",
       editable: true,
       defaultView: 'month',
       allDayDefault: false,
       //etc etc
   });
});






$("add-event").dialog({
    autoOpen: false,
    height: 'auto',
    width: 'auto',
    autoResize:true,
    modal: false,
    resizable: false,
    open: function(){
        $("#title").attr("tabindex","1");
    },
    buttons: {
        "Save Event": function() {
            $.ajax({
                type:"POST",
                url: "<?php echo base_url()?>tes/add_event",
                data: $('#add-event-form').serialize(),
                success: function(){
                    calendar.fullCalendar('refetchEvents');
                }
            });
            $(this).dialog("close");
        },

        Cancel: function() {
            $(this).dialog("close");
        }
    },
});




function simpan_event(){
            $.ajax({
                type:"POST",
                url: "<?php echo base_url()?>tes/add_event",
                data: $('#add-event-form').serialize(),
                success: function(){
                    calendar.fullCalendar('refetchEvents');
                }
            });	
	
}





</script>

<div id='calendar'></div>


<br/>
<div id="add-event" title="Add New Event">
    <form action="" id ="add-event-form" name="add-event-form">
        <label for="title">Event Name</label>
        <input type="text" name="title" id="title"/>
        <p>
        <label for="add-date">Date</label>
        <input type="text" name="event-date" id="event-date" tabindex="-1" />
        </p>
        <p>
        <label for="add-start-time">Start Time</label>
        <input type="text" name="start-time" id="start-time" />
        </p>
        <p>
        <label for="add-end-time">End Time</label>
        <input type="text" name="end-time" id="end-time" />
        </p>
        <p>
        <label for="repeats">repeat </label>
        <input type="checkbox" name="repeats" id="repeats" value="1"/>
        <div id="repeat-options" >
             Repeat every: day <input type="radio" value="1" name="repeat-freq" align="bottom">
             week <input type="radio" value="7" name="repeat-freq" align="bottom">
             two weeks <input type="radio" value="14" name="repeat-freq" align="bottom">
        </div>
    </form>
    <span class="btn" onclick="simpan_event()">Simpan</span>
    
    
</div>