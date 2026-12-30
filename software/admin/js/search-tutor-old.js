$(document).ready(function(){
	$("#frm_search_tutor").validate({
        submitHandler:function(form){
            var search_data = $(form).serialize();
            $.ajax({
                type: "POST",
                url: "tutors/search_tutor",
                data: search_data,
                success: function(data){
                	var selected_table = '#tutor-listing > tbody > tr';
                	var data = $.parseJSON(data);
                	$.each(data,function(i, item){

                		var row = "<tr><td>"+data[i].tutor_id+"</td><td>"+data[i].name+"</td><td>-</td><td>-</td><td>U</td></tr>";
                		add_row_in_table(selected_table,row)
                	});
                }
            });
            return false;
        }
    });

$(function() {
    function split( val ) {
        return val.split( /,\s*/ );
    }
    function extractLast( term ) {
        return split( term ).pop();
    }

     $( "#txt_search_by_subject" )
        // don't navigate away from the field on tab when selecting an item
        .bind( "keydown", function( event ) {
            if ( event.keyCode === $.ui.keyCode.TAB &&
                $( this ).data( "ui-autocomplete" ).menu.active ) {
                event.preventDefault();
                }
            })
            .autocomplete({
                source: function( request, response ) {
                    $.getJSON( "tutors/skill_autocomplete", {
                    term: extractLast( request.term )
                }, response );
            },
            search: function() {
                // custom minLength
                var term = extractLast( this.value );
                if ( term.length < 1 ) {
                return false;
                }
            },
            focus: function() {
                // prevent value inserted on focus
                return false;
            },
            select: function( event, ui ) {
                var terms = split( this.value );
                // remove the current input
                terms.pop();
                // add the selected item
                terms.push( ui.item.value );
                // add placeholder to get the comma-and-space at the end
                terms.push( "" );
                this.value = terms.join( ", " );
                return false;
            }
        });
    });

    // range slider
    $("#slider-range").slider({
        range: true,
        min: 0,
        max: 2000,
        values: [200, 700],
        slide: function (event, ui) {
            $("#slider-range-amount").text("Rs. " + ui.values[0] + " - " + ui.values[1]);
            $("#hd_search_rate_from").val(ui.values[0]);
            $("#hd_search_rate_upto").val(ui.values[1]);
        }
    });
    $("#hd_search_rate_from").val($("#slider-range").slider("values", 0));
    $("#hd_search_rate_upto").val($("#slider-range").slider("values", 1));
    $("#slider-range-amount").text("Rs. " + $("#slider-range").slider("values", 0) + " - " + $("#slider-range").slider("values", 1));
});