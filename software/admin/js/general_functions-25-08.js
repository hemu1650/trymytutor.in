function add_row_in_table(selector,content,index){
  if(index == 0)
	$(selector).first().after(content);
  else if(index>0){
	$(selector).eq(index).after(content);
  }
  else 
	$(selector).last().after(content);
}
function tmt_toggle (element_hide,element_show,btn_hide,btn_show) {
	if(element_hide)
	  $(element_hide).hide();
	if(element_show)
	  $(element_show).show();   
	if(btn_hide)
	  $(btn_hide).hide();
	if(btn_show)
	  $(btn_show).show();                  
}

function blockUI(){
  $.blockUI({ message: '<div class="loader"></div>' ,baseZ: 5000,css:{height:'160px',width:'400px',border:'none',background:'none'} });
}
function unBlockUI(){
  $.unblockUI();
}
function toggle_skill_area(obj){
  $('.div_toggle').next().hide("hide");
  $(obj).next().toggle("blind");
}

function toggle_subskill_area(obj){
  $('.div_subtoggle').next().hide("hide");
  $(obj).next().toggle("blind");
}

function ajax_post(url,postdata){
	$.ajax({
		type: "POST",
		url: url,
		data: postdata,
		success: function(data){
			alert(data);
			return data;
		}
	});
	
}

function getBaseUrl(){
  return $("#base_url").val();
}

function tmt_autocomplete(selector,remote_url){

		function split( val ) {
			return val.split( /,\s*/ );
		}
		function extractLast( term ) {
			return split( term ).pop();
		}

		 $(selector)  //"#txt_search_by_pincode,#lead_pincodes,#lead_pincodes_edit"
			// don't navigate away from the field on tab when selecting an item
			.bind( "keydown", function( event ) {
				if ( event.keyCode === $.ui.keyCode.TAB &&
					$( this ).data( "ui-autocomplete" ).menu.active ) {
					event.preventDefault();
					}
				})
				.autocomplete({
					source: function( request, response ) {
						var base_url = getBaseUrl();
						$.getJSON( base_url+remote_url, {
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
					terms.push(ui.item.value);
					// add placeholder to get the comma-and-space at the end
					terms.push( "" );
					this.value = terms.join( ", " );
					return false;
				}
		});
}
function tmt_area_lat_long_autocomplete(selector,remote_url){

		function split( val ) {
			return val.split( /,\s*/ );
		}
		function extractLast( term ) {
			return split( term ).pop();
		}

		 $(selector)  //"#txt_search_by_pincode,#lead_pincodes,#lead_pincodes_edit"
			// don't navigate away from the field on tab when selecting an item
			.bind( "keydown", function( event ) {
				if ( event.keyCode === $.ui.keyCode.TAB &&
					$( this ).data( "ui-autocomplete" ).menu.active ) {
					event.preventDefault();
					}
				})
				.autocomplete({
					source: function( request, response ) {
						var base_url = getBaseUrl();
						$.getJSON( base_url+remote_url, {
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
					terms.push(ui.item.value);
					// add placeholder to get the comma-and-space at the end
					terms.push( "" );
					$('#area_latitude').val(ui.item.latitude);
					$('#area_longitude').val(ui.item.longitude);
					this.value = terms.join( ", " );
					return false;
				}
		});
}

function stripAlphabets(string){
	return string.replace(/\D/g,'');
}

function tmt_tutor_autocomplete(selector,remote_url,hidden_parameter){

	function split( val ) {
			return val.split( /,\s*/ );
	}
	function extractLast( term ) {
			return split( term ).pop();
	}

	$(selector)  //"#txt_search_by_pincode,#lead_pincodes,#lead_pincodes_edit"
			// don't navigate away from the field on tab when selecting an item
			.bind( "keydown", function( event ) {
				if ( event.keyCode === $.ui.keyCode.TAB &&
						$( this ).data( "ui-autocomplete" ).menu.active ) {
						event.preventDefault();
						}
				})
				.autocomplete({
						source: function( request, response ) {
							var base_url = getBaseUrl();
							$.ajax({
							url: base_url+remote_url,
							dataType: "json",
							data: {term: request.term},
							success: function(data) {
									response($.map(data, function(item) {
									return {
												value: item.detail,
												tutor_id: item.tutor_id,
												name_number : item.name_number
											};
									}));
								}
							});
				},
				select: function( event, ui ) {
						var terms = split( ui.item.value);
						// remove the current input
						terms.pop();
						// add the selected item
						terms.push(ui.item.value);
						$(hidden_parameter).val(ui.item.tutor_id); 							
						// add placeholder to get the comma-and-space at the end
						terms.push( "" );
						//this.value = terms.join( ", " );
						$(this).val(ui.item.name_number);
						return false;
				}
	});
}