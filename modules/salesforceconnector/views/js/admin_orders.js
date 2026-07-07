/**
 * 2010-2022 Webkul.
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
 *  @copyright 2010-2022 Webkul IN
 *  @license   https://store.webkul.com/license.html
 */

var totalFail = 0;
var totalOrders = 0;
var totalSuccess = 0;
//var alertMsg = "{l s='please select order' mod='salesforceconnector'}";
var orderIdMsg = "Order Id: ";
var sforderIdMsg = "Salesforce Order Id: ";
//var totalMsg = "{l s='Total ' js=1 mod='salesforceconnector'}";
//var orderSyncMsg = "{l s=' Order(s) was syncronized.' js=1 mod='salesforceconnector'}";
//var orderSyncSuccessMsg = "{l s=' Order(s) have been syncronized successfully.' js=1 mod='salesforceconnector'}";
//var orderSyncFailMsg = "{l s=' Order(s) failed to syncronized.' js=1 mod='salesforceconnector'}";
var msgText = "Message: ";
var statusText = "Status: ";
$(document).ready(function () {
	validateBoxCount();
	$(".wk_form_all_to_sf").hide();
	$(".wk_form_selected_to_sf").hide();

	$("#wk_p_options").on("change", function () {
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
	$("#content").on("click", "a.deleteMapping", function (e) {
		prestaOrderId = $(this).parent().parent().parent().parent().parent().parent().children(':first').next().text().trim();
		token = $(this).parent().parent().siblings('.exportIndividual').children('.wkToken').text();
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceOrders&token=" + token,
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "deleteMappingFromOrder",
				prestaOrderId: prestaOrderId
			},
			success: function (result) {
				if (result == 'deleted') {
					location.href = "index.php?controller=AdminSalesForceOrders&conf=2&token=" + token + "#wk_salesforce_orders_mapping";
				}
			}
		});
	});

	$("#content").on("click", "span.exportIndividual", function (e) {
		//e.preventDefault();
		prestaOrderId = $(this).parent().parent().parent().parent().children(':first').next().text().trim();

		tokenValue = $(this).children('span').text();
		idOrderList = new Array();
		idOrderList.push(prestaOrderId);

		if (tokenValue) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
				async: true,
				dataType: "json",
				beforeSend: function () {
					// setting a timeout
					$('.syncMsgBox').remove();
					$('.wk_status_msg').remove();
					$('.loadSpanBulk').show();
					if ($('#loading').length <= 0)
						$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
					$(".panel-heading").after('<span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span>');
					$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
					$('.syncMsgBox').css({
						'max-height': '100px',
						'overflow-y': 'scroll'
					});
					$('.loadSpanBulk').show();
					if ($('#loading').length <= 0)
						$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
				},
				data: {
					ajax: "1",
					action: "GetPrestashopOrderData",
					idOrderList: idOrderList
				},
				success: function (orderData) {

					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpan").after("<div class='syncMsgBox'></div>");
					}
					addPrestashopOrderToSalesForceBulk(orderData);
				}
			});
		}
	});

	$(".export-selected").parent().on("click", function (e) {

		window.item_ids = new Array;
		idOrderList = new Array();
		mapBoxes = $('input[name="wk_salesforce_orders_mappingBox[]"');
		$.each(mapBoxes, function (index, value) {
			if (this.checked) {
				idOrderList.push($(this).parent().next().text().trim());
				tokenValue = $(this).parent().nextAll().find('.exportIndividual').children('span').text();
			}
		});
		var response = false;

		if (idOrderList.length) {
			if (confirm('Do you want to start synchronizing Selected Orders?')) {
				$.ajax({
					type: "POST",
					url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
					async: true,
					dataType: "json",
					beforeSend: function () {
						// setting a timeout		
						$('.syncMsgBox').remove();
						$('.wk_status_msg').remove();
						$('.panel-heading').after('<br/><span class="loadSpanBulk"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
						$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
						$('.syncMsgBox').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
						$('.wk_status_msg').remove();
						$('.loadSpanBulk').show();
						if ($('#loading').length <= 0)
							$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');

					},
					data: {
						ajax: "1",
						action: "GetPrestashopOrderData",
						idOrderList: idOrderList
					},
					success: function (prestashopOrderData) {
						if (!$("div").hasClass('syncMsgBox')) {
							$(".loadSpanBulk").after("<div class='syncMsgBox'></div>");
						}
						//take confirmation before start processing records				
						for (var i = 0; i < prestashopOrderData.length; i++) {
							item_id = prestashopOrderData[i];
							window.item_ids.push(item_id);
						}
						if (prestashopOrderData.length) {
							//take confirmation before start processing records
							$.ajax({
								type: "POST",
								url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
								dataType: "json",

								data: {
									ajax: "1",
									action: "checkForCorporateCurrency"
								},
								success: function (result) {

									if (result != 'exist') {

										//shown confirmation popup to admin if he wants to continues without creating currency or not.
										continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
									}
									if (result == 'exist' || continueResponse) {

										addBulkPrestashopOrderToSalesForce(window.item_ids.length, window.item_ids.length, 1, 0);
									} else {
										$('.loadSpanBulk').remove();
										$('.progress').remove();
									}

								},
								error: function (xhr) { // if error occured
									myAdminNoticesAppend('error', 'Error', xhr.responseText);
								},
								complete: function () {}
							});
						} else {
							$('.loadSpanBulk').remove();
							$('.progress').remove();
						}

						$.each(mapBoxes, function (index, value) {
							if (this.checked) {
								$(this).prop("checked", false);
							}
						});
					}
				});
			}
		} else {
			if (!$("div").hasClass('syncEntity')) {
				$('.panel-heading').after("<div class='wk_status_msg wk_Failed syncEntity'>No Order Selected.</div>");
			}
		}
		return response;
		//
	});
	$('.panel-heading').on('click', '.closeSyncInfo', function () {
		$(this).parent().remove();
	});

	$(".export-all").parent().on("click", function (e) {
		tokenValue = $('.exportIndividual:first').children('span').text();
		if (tokenValue) {
			if (confirm('Do you want to start synchronizing All/Filtered Orders?')) {
				window.item_ids = new Array;
				$.ajax({
					type: "POST",
					url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
					dataType: "json",
					beforeSend: function () {
						// setting a timeout	
						$('.syncMsgBox').remove();
						$('.wk_status_msg').remove();
						$('.panel-heading').after('<br/><span class="loadSpanBulk"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
						$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
						$('.syncMsgBox').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
						$('.loadSpanBulk').show();
						if ($('#loading').length <= 0)
							$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');

					},
					data: {
						ajax: "1",
						action: "GetPrestashopOrderDetails"
					},
					success: function (prestashopOrderData) {

						for (var i = 0; i < prestashopOrderData.length; i++) {
							item_id = prestashopOrderData[i];
							window.item_ids.push(item_id);
						}
						if (prestashopOrderData.length) {
							//take confirmation before start processing records				

							$.ajax({
								type: "POST",
								url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
								dataType: "json",

								data: {
									ajax: "1",
									action: "checkForCorporateCurrency"
								},
								success: function (result) {

									if (result != 'exist') {

										//shown confirmation popup to admin if he wants to continues without creating currency or not.
										continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
									}
									if (result == 'exist' || continueResponse) {

										addBulkPrestashopOrderToSalesForce(window.item_ids.length, window.item_ids.length, 1, 0);
									} else {
										$('.loadSpanBulk').remove();
										$('.progress').remove();
									}

								},
								error: function (xhr) { // if error occured
									myAdminNoticesAppend('error', 'Error', xhr.responseText);
								},
								complete: function () {}
							});
						} else {
							$('.loadSpanBulk').remove();
							$('.progress').remove();
						}
					},
					complete: function () {
						//$('.loadSpan').remove();
						//$('.progress').remove();
					}
				});
			}
		}
	});
	$('input[name="wk_salesforce_orders_mappingBox[]"').on('click', validateBoxCount);
	$('.dropdown-menu').on('click', validateBoxCount);
});

function validateBoxCount() {
	let count = 0;
	if (this.checked) {
		count = 1;
	} else {
		mapBoxes = $('input[name="wk_salesforce_orders_mappingBox[]"');
		$.each(mapBoxes, function (index, value) {
			if (this.checked) {
				count = 1;
			}
		});
	}
	if (!count == 0) {
		$('.divider').next().children('a').css('pointer-events', '');
	} else {
		$('.divider').next().children('a').css('pointer-events', 'none');

	}
}

function addBulkPrestashopOrderToSalesForce(goal, totalCount, limit, index) {
	var msg;
	var value = $('.progress-bar').find('.count');
	if (window.item_ids.length > 0) {
		index += 1;
		orderData = window.item_ids[0];
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
			data: {
				ajax: "1",
				action: "ExportPrestashopOrderToSalesForceBulkData",
				orderData: orderData
			},
			beforeSend: function () {
				// $('.syncMsgBox').remove();

			},
			success: function (output) {
				try {
					var obj = jQuery.parseJSON(output);
					if (obj.total) {
						orderData = window.item_ids[0];

						totalCount = totalCount - limit;
						percentage = ((index * limit) / goal) * 100;
						if (percentage > 100) {
							percentage = 100;
						}
						number = Math.round(percentage);
						$('.progress-bar').css('width', number + "%");
						value.text(number + '%');
						if (obj.status == 'Success') {

							$.each(obj.response, function (index, value) {
								msg = "<ul>";
								$.each(value.msg, function (msgIndexx, message) {
									msg += "<li>" + message + "</li>";
									$('#mapError_' + value.id_order).attr('data-original-title', message);
								});
								msg += "</ul>";
								$('#mapError_' + value.id_order).show();

								if (value.status == 'Success') {
									$('#mapError_' + value.id_order).css('color', 'green');
									$('#mapError_' + value.id_order).children().addClass('grid-toggler-icon-valid');
									$('#mapError_' + value.id_order).children().text('check');
									$('#mapError_' + value.id_order).parent().prev().prev().prev().text(value.salesforce_order_id);
									$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "'><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + orderIdMsg + "</b>" + value.id_order + "&nbsp;|&nbsp;<b>" + sforderIdMsg + "</b>" + value.salesforce_order_id + "</div></div>");
									totalSuccess++;
								} else if (value.status == 'Failed') {
									$('#mapError_' + value.id_order).css('color', 'red');
									$('#mapError_' + value.id_order).attr('data-original-title', value.msg);
									$('#mapError_' + value.id_order).children().addClass('grid-toggler-icon-not-valid');
									$('#mapError_' + value.id_order).children().text('clear');
									$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + orderIdMsg + "</b>" + value.id_order + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + msg);

									totalFail++;
								}
								totalOrders++;
							});

							response = true;
						} else {

							$.each(obj.response, function (index, value) {
								$('#mapError_' + value.id_order).css('color', 'red');
								$('#mapError_' + value.id_order).attr('data-original-title', value.msg);
								$('#mapError_' + value.id_order).children().addClass('grid-toggler-icon-not-valid');
								$('#mapError_' + value.id_order).children().text('clear');
								$('#mapError_' + value.id_order).show();
								$('#mapError_' + value.id_order).parent().prev().prev().prev().text(value.salesforce_order_id);

								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + orderIdMsg + "</b>" + value.id_order + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);

							});
						}
						window.item_ids.shift();
						addBulkPrestashopOrderToSalesForce(goal, totalCount, limit, index);
					}
				} catch (err) {

				}

			},
			error: function (xhr) { // if error occured

			},
			complete: function () {
				$('.loadSpanBulk').remove();
				if (totalCount == 0) {
					$("#main").unwrap()
					$('.progress').remove();
					$("div#loading").remove();
				}
				// jQuery('#woosfrest-importproduct-id').removeClass('is-active');
				// wooSfExportProduct();
			}
		});

	}
}


//Fires for individual export
function addPrestashopOrderToSalesForceBulk(orderData) {
	var msg;
	console.log('438');
	var panelHead = $(".panel-heading");
	var i, j, temparray, chunk = 1;
	if (orderData.length) {

		//check if corporate currency of salesforce exist on Prestashop
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "checkForCorporateCurrency"
			},
			success: function (result) {

				if (result != 'exist') {

					//shown confirmation popup to admin if he wants to continues without creating currency or not.
					continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
				}
				if (result == 'exist' || continueResponse) {
					for (i = 0, j = orderData.length; i < j; i += chunk) {
						slicedOrderData = orderData.slice(i, i + chunk);

						$.ajax({
							type: "POST",
							url: "index.php?controller=AdminSalesForceOrders&token=" + tokenValue,
							async: false,
							dataType: "json",
							data: {
								ajax: "1",
								action: "AddPrestashopOrderToSalesForceBulk",
								idOrderList: slicedOrderData
							},

							success: function (obj) {

								if (obj.status == 'Success') {

									$.each(obj.response, function (index, value) {
										msg = "<ul>";
										$.each(value.msg, function (msgIndexx, message) {
											msg += "<li>" + message + "</li>";
											$('#mapError_' + value.id_order).attr('data-original-title', message);
										});
										msg += "</ul>";
										$('#mapError_' + value.id_order).show();

										if (value.status == 'Success') {
											$('#mapError_' + value.id_order).css('color', 'green');
											$('#mapError_' + value.id_order).children().addClass('grid-toggler-icon-valid');
											$('#mapError_' + value.id_order).children().text('check');
											$('#mapError_' + value.id_order).parent().prev().prev().prev().text(value.salesforce_order_id);
											$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "'><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + orderIdMsg + "</b>" + value.id_order + "&nbsp;|&nbsp;<b>" + sforderIdMsg + "</b>" + value.salesforce_order_id + "</div></div>");
											totalSuccess++;
										} else if (value.status == 'Failed') {
											$('#mapError_' + value.id_order).css('color', 'red');
											$('#mapError_' + value.id_order).attr('data-original-title', value.msg);
											$('#mapError_' + value.id_order).children().addClass('grid-toggler-icon-not-valid');
											$('#mapError_' + value.id_order).children().text('clear');
											$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + orderIdMsg + "</b>" + value.id_order + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + msg);

											totalFail++;
										}
										totalOrders++;
									});

									response = true;
								} else {

									$.each(obj.response, function (index, value) {
										$('#mapError_' + value.id_order).css('color', 'red');
										$('#mapError_' + value.id_order).attr('data-original-title', value.msg);
										$('#mapError_' + value.id_order).children().addClass('grid-toggler-icon-not-valid');
										$('#mapError_' + value.id_order).children().text('clear');
										$('#mapError_' + value.id_order).show();
										$('#mapError_' + value.id_order).parent().prev().prev().prev().text(value.salesforce_order_id);

										$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + orderIdMsg + "</b>" + value.id_order + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);

									});
								}
							},
							complete: function (result) {
								$("#main").unwrap()
								$('.loadSpan').remove();
								$('.progress').remove();
							}
						});
					}
				} else {
					$('.loadSpan').remove();
				}
			}
		});
	} else {
		$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'><div class='wk_status'><b>" + statusText + "</b><span class='wk_st'>Failed</span></div><div class='wk_msg'><b>" + msgText + "</b>Error! Order data not found.</div></div>");
	}
}