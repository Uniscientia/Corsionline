/**
* 2010-2016 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through this link for complete license : https://store.webkul.com/license.html
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to https://store.webkul.com/customisation-guidelines/ for more information.
*
*  @author    Webkul IN <support@webkul.com>
*  @copyright 2010-2016 Webkul IN
*  @license   https://store.webkul.com/license.html
*/

var totalFail = 0;
var totalOrders = 0;
var totalSuccess = 0;
//var alertMsg = "{l s='please select order' mod='salesforceconnector'}";
var orderIdMsg = "Order ID: ";
var sforderIdMsg = "Salesforce Order ID: ";
//var totalMsg = "{l s='Total ' js=1 mod='salesforceconnector'}";
//var orderSyncMsg = "{l s=' Order(s) was syncronized.' js=1 mod='salesforceconnector'}";
//var orderSyncSuccessMsg = "{l s=' Order(s) have been syncronized successfully.' js=1 mod='salesforceconnector'}";
//var orderSyncFailMsg = "{l s=' Order(s) failed to syncronized.' js=1 mod='salesforceconnector'}";
var msgText = "Message: ";
var statusText = "Status: ";
$(document).ready(function(){
	$(".wk_form_all_to_sf").hide();
	$(".wk_form_selected_to_sf").hide();

	$("#wk_p_options").on("change", function(){
		var p_option = $(this).val();
		if (p_option == 1) {
			$(".wk_form_selected_to_sf").hide();
			$(".wk_form_all_to_sf").show();
		} else if (p_option == 2) {
			$(".wk_form_all_to_sf").hide();
			$(".wk_form_selected_to_sf").show();
		} else {
			$(".wk_form_all_to_sf").hide();
			$(".wk_form_selected_to_sf").hide();
		}
	});
	$("#content").on("click", "a.deleteMapping", function(e){
		prestaOrderId = $(this).parent().parent().parent().parent().parent().parent().children(':first').next().text().trim();
		token = $(this).parent().parent().siblings('.exportIndividual').children('.wkToken').text();
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceOrders&token="+token,
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "deleteMappingFromOrder",
				prestaOrderId: prestaOrderId
			},
			success: function(result){
				if (result == 'deleted') {
					// $('#ajax_confirmation').append('Mapping removed');
					//$('.bootstrap').append('<div class="alert alert-success" style=""><button class="close" data-dismiss="alert" type="button">×</button>dfsdfsdfdsf<span class="wk_order_msg_top_success"></span></div>');
					location.href = "index.php?controller=AdminSalesForceOrders&conf=2&token="+token+"#wk_salesforce_orders_mapping";
				}
			}
		});
	});
	
	$("#content").on("click", "span.exportIndividual", function(e){
		//e.preventDefault();

		prestaOrderId = $(this).parent().parent().parent().parent().children(':first').next().text().trim();
		
		tokenValue = $(this).children('span').text();
		idOrderList = new Array();
		idOrderList.push(prestaOrderId);
		
		if (tokenValue) {
			//////ARTTTT
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceOrders&token="+tokenValue,
				async: true,
				dataType: "json",
				beforeSend: function() {
					// setting a timeout
					
					$(".panel-heading").after('<br/><span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span>');
					$('.wk_loader1').css('background-image', 'url("'+psImgDir+'/loader.gif")');
					// $('.wk_loader1').css('width', '24px');
					// $('.wk_loader1').css('height', '24px');
					// $('.wk_loader1').css('left', '15%');
					// $('.wk_loader1').css('margin-top', '-10px');
					// $('.wk_loader1').css('position', 'absolute');
					// $('.wk_loader1').css('background-repeat', 'no-repeat');
					// $('.wk_loader1').css('background-position', 'right center');				
					$('#table-wk_salesforce_orders_mapping tbody').css('cursor', 'wait');	
				},
				data: {				
					ajax: "1",
					action: "GetPrestashopOrderData",
					idOrderList: idOrderList
				},
				success: function(orderData){
					
					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpan").after("<div class='syncMsgBox'></div>");
					}
					addPrestashopOrderToSalesForceBulk(orderData);
					//$('.loadSpan').remove();
				}
			});
		}
	});

	$(".export-all").on("click", function(e){
		
		tokenValue = $('.exportIndividual:first').children('span').text();
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceOrders&token="+tokenValue,
			async: true,
			dataType: "json",
			beforeSend: function() {
				// setting a timeout
				
				$(".panel-heading").after('<br/><span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span>');
				$('.wk_loader1').css('background-image', 'url("'+psImgDir+'/loader.gif")');
				
				$('#table-wk_salesforce_orders_mapping tbody').css('cursor', 'wait');		
			},
			data: {
				ajax: "1",
				action: "GetPrestashopOrderDetails"
			},
			success: function(prestashopOrderData){
				if (!$("div").hasClass('syncMsgBox')) {
					$(".loadSpan").after("<div class='syncMsgBox'></div>");
				}
				
				if (prestashopOrderData.length) {
					//take confirmation before start processing records				
					continueResponse = confirm('Do you want to start synchronizing All Orders?');
					if (continueResponse) {
						addPrestashopOrderToSalesForceBulk(prestashopOrderData[0]);
					} else {
						$('#table-wk_salesforce_orders_mapping tbody').css('cursor', '');	
					}
					$('.loadSpan').remove();
				}
			}
		});
	});

	$(".export-selected").on("click", function(e){
		
		idOrderList = new Array();
		mapBoxes = $('input[name="wk_salesforce_orders_mappingBox[]"');
		$.each(mapBoxes, function(index, value){
			if (this.checked) {
				idOrderList.push($(this).parent().next().text().trim());
				tokenValue = $(this).parent().nextAll().find('.exportIndividual').children('span').text();
			} 			
		});	
		var response = false;
	
		if (idOrderList.length) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceOrders&token="+tokenValue,
				async: true,
				dataType: "json",
				beforeSend: function() {
					// setting a timeout
					
					$(".panel-heading").after('<br/><span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span>');
					$('.wk_loader1').css('background-image', 'url("'+psImgDir+'/loader.gif")');
					// $('.wk_loader1').css('width', '24px');
					// $('.wk_loader1').css('height', '24px');
					// $('.wk_loader1').css('left', '15%');
					// $('.wk_loader1').css('margin-top', '-10px');
					// $('.wk_loader1').css('position', 'absolute');
					// $('.wk_loader1').css('background-repeat', 'no-repeat');
					// $('.wk_loader1').css('background-position', 'right center');				
					$('#table-wk_salesforce_orders_mapping tbody').css('cursor', 'wait');	
				},
				data: {				
					ajax: "1",
					action: "GetPrestashopOrderData",
					idOrderList: idOrderList
				},
				success: function(orderData){
					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpan").after("<div class='syncMsgBox'></div>");
					}
					//take confirmation before start processing records				
					continueResponse = confirm('Do you want to start synchronizing Selected Orders?');
					if (continueResponse) {
						addPrestashopOrderToSalesForceBulk(orderData);
					}
					$('.loadSpan').remove();
					$.each(mapBoxes, function(index, value){						
						if (this.checked) {
							$(this).prop("checked", false);
						} 			
					});	
				}
			});
		} else {
			if(!$("div").hasClass('syncEntity')) {
				$('.panel-heading').after("<div class='wk_status_msg wk_Failed syncEntity'>No Order Selected.</div>");
				setTimeout(function(){
					$('.wk_status_msg').remove();
				}, 5000);
			}
		}
		return response;
		//
	});
	$('.panel-heading').on('click', '.closeSyncInfo', function(){
		$(this).parent().remove();
	});
});

function addPrestashopOrderToSalesForceBulk(orderData) {
	var msg;
				
	var panelHead = $(".panel-heading");
	var i,j,temparray,chunk = 1;
	if (orderData.length) { 
		
		//check if corporate currency of salesforce exist on Prestashop
		$.ajax({
			type:"POST",
			url: "index.php?controller=AdminSalesForceOrders&token="+tokenValue,
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "checkForCorporateCurrency"
			},
			success: function(result){
			
				if (result != 'exist') {
				
					//shown confirmation popup to admin if he wants to continues without creating currency or not.
					continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
				}
				if (result == 'exist' || continueResponse) {
					for (i=0,j=orderData.length; i<j; i+=chunk) {
						slicedOrderData = orderData.slice(i,i+chunk);
						
						$.ajax({
							type: "POST",
							url: "index.php?controller=AdminSalesForceOrders&token="+tokenValue,
							async: false,
							dataType: "json",
							data: {
								ajax: "1",
								action: "AddPrestashopOrderToSalesForceBulk",
								idOrderList: slicedOrderData
							},

							success: function(result){
								
								$('#table-wk_salesforce_orders_mapping tbody').css('cursor', '');
								if (result.status == 'Success'){
									
									$.each(result.response, function(index, value){
										
										$('#mapError_'+value.id_order).css('color', 'green');
										
										$('#mapError_'+value.id_order).children().addClass('grid-toggler-icon-valid');
										$('#mapError_'+value.id_order).children().text('check');
										$('#mapError_'+value.id_order).show();
										$('#mapError_'+value.id_order).parent().prev().prev().prev().text(value.salesforce_order_id);
										
										$('div.syncMsgBox').append("<div id='wkSyncItem_"+index+"' class='wk_status_msg'><div class='wk_item_id'><b>"+orderIdMsg+"</b>"+value.id_order+"</div><div class='wk_item_id'><b>"+sforderIdMsg+"</b>"+value.salesforce_order_id+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");
										$('.syncMsgBox').css({'height':'150px', 'overflow-y':'scroll'});
										msg = "<ul>";
										$.each(value.msg, function(msgIndexx, message){
											msg += "<li>"+message+"</li>";
											$('#mapError_'+value.id_order).attr('data-original-title', message);
										});
										msg += "</ul>";

										$("#wkSyncItem_"+index+" .wk_status").append("<b>"+statusText+"</b><span class='wk_st'>"+value.status+"</span>");
										$("#wkSyncItem_"+index+" .wk_msg").html("<b>"+msgText+"</b>"+msg);
										$("#wkSyncItem_"+index+".wk_status_msg").addClass('wk_'+value.status);
									
										if (value.status == 'Success') {
											$("#wkSyncItem_"+index+" .wk_sign_img").addClass('wk_status_img wk_success_img');
											totalSuccess++;
										} else if (value.status == 'Failed') {
											$("#wkSyncItem_"+index+" .wk_sign_img").addClass('wk_status_img wk_failed_img');
											totalFail++;
										}
										totalOrders++;
									});

									response = true;
								} else {
									$.each(result.response, function(index, value){
										
										msg = "<ul>";
										msg += "<li>"+value.msg+"</li>";				
										msg += "</ul>";
										$('#mapError_'+value.id_order).css('color', 'red');
										$('#mapError_'+value.id_order).attr('data-original-title', value.msg);
										$('#mapError_'+value.id_order).children().addClass('grid-toggler-icon-not-valid');
										$('#mapError_'+value.id_order).children().text('clear');
										$('#mapError_'+value.id_order).show();
										$('#mapError_'+value.id_order).parent().prev().prev().prev().text(value.salesforce_order_id);

										panelHead.append("<div id='wkSyncItem_x"+index+"' class='wk_status_msg wk_Failed'><div class='wk_status'><b>"+statusText+"</b><span class='wk_st'>Failed</span></div><div class='wk_msg'><b>"+msgText+"</b>"+msg+"</div></div>");
									});								
								}
							},
							complete: function(result){	
								
								$('.loadSpan').hide();	
							}
						});
					}
				} else {
					$('.loadSpan').hide();	
				}
			}
		});
		//}
	} else {
		$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'><div class='wk_status'><b>"+statusText+"</b><span class='wk_st'>Failed</span></div><div class='wk_msg'><b>"+msgText+"</b>Error! Order data not found.</div></div>");
		setTimeout(function(){
			$('.wk_status_msg').remove();
		}, 5000);
	}
}