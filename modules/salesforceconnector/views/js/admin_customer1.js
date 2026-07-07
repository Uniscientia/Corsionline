var totalFail = 0;
var totalSuccess = 0;
var totalCustomers = 0;
var alertMsg = "please select customer ";
var customerIdMsg = "Customer Id: ";
var totalMsg = "Total ";
var customerSyncMsg = "Customer(s) was syncronized.";
var customerSyncSuccessMsg = "Customer(s) have been syncronized successfully.";
var customerSyncFailMsg = "Customer(s) failed to syncronized.";
var msgText = "Message: ";
var customerNameMsg = "Customer Name: ";
var accountIdMsg = "Salesforce Account Id: ";
var contactIdMsg = "Salesforce Contact Id: ";
var statusText = "Status: ";
$(document).ready(function () {
	validateBoxCount();
	$("#content").on("click", "span.customerExportIndividual", function (e) {

		prestaCustomerId = $(this).parent().parent().parent().parent().children(':first').next().text().trim();

		tokenValue = $(this).children('span').text();
		if (tokenValue) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,
				async: true,
				dataType: "json",
				beforeSend: function () {
					$('.syncMsgBox').remove();
					// setting a timeout
					$('.panel-heading').after('<br/><span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
					$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
					$('.syncMsgBox').css({
						'overflow-y': 'auto',
						'max-height': '100px',
						'resize': 'vertical'
					});
					$('#table-wk_salesforce_customer_mapping tbody').css('pointer-events', 'none');
				},
				data: {
					ajax: "1",
					action: "GetCustomerDataByCustomerId",
					prestaCustomerId: prestaCustomerId
				},
				success: function (result) {
					//console.log('result');
					//console.log(result);
					idCustomerList = new Object();

					result = result[0];
					if (result.firstname) {
						idCustomerList = new Array(result);
					}
					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpan").after("<div class='syncMsgBox'></div>");
					}
					addPrestashopCustomerToSalesforceBulk(idCustomerList);

				}
			});
		}
	});

	$(".export-all-customers").parent().on("click", function (e) {
		//console.log('dvfd');
		tokenValue = $('.customerExportIndividual:first').children('span').text();
		if (tokenValue) {
			if (confirm('Do you want to start synchronizing All/Filtered Customers?')) {
				window.item_ids = new Array;
				$.ajax({
					type: "POST",
					url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,
					//async: true,
					dataType: "json",

					data: {
						ajax: "1",
						action: "GetPrestashopCustomerDetailsBulk"
					},
					beforeSend: function () {
						$('.syncMsgBox').remove();
						if ($('#loading').length <= 0)
						$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
						$('#loading').css({
							'opacity': 0.7
						});
						$('#loading').css({
							'pointer-events': 'none'
						});
						// setting a timeout
						$('.panel-heading').after('<br/><span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
						$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
						$('.syncMsgBox').css({
							'overflow-y': 'auto',
							'max-height': '100px',
							'resize': 'vertical'
						});
						$('#table-wk_salesforce_customer_mapping tbody').css('pointer-events', 'none');
					},
					success: function (obj) {

						// if (!$("div").hasClass('syncMsgBox')) {
						// 	$(".loadSpan").after("<div class='syncMsgBox'></div>");
						// }
						for (var i = 0; i < obj.length; i++) {
							item_id = obj[i];
							window.item_ids.push(item_id);
						}

						if (obj.length) {
							$.ajax({
								type: "POST",
								url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,
								dataType: "json",
								data: {
									ajax: "1",
									action: "IsModuleConfigSet"
								},
								success: function (result) {
									if (result == 'norecordtype') {
										$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'>No Record Type :Please Go to Settings and Save the Configuration for Record Type First!!</div>");
										setTimeout(function () {
											$('.wk_status_msg').remove();
										}, 5000);
										$('.loadSpan').hide();

									} else if (result == 'notsyncAccountType') {
										$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'>No Account Id :Please Go to Settings and Save the Configuration First!!</div>");
										setTimeout(function () {
											$('.wk_status_msg').remove();
										}, 5000);
										$('.loadSpan').hide();
									} else {
										addBulkPrestashopCustomerToSalesforce(window.item_ids.length, window.item_ids.length, 1, 0);
									}

								},
								complete: function () {}
							});
						} else {
							$('.loadSpan').remove();
							$('.progress').remove();
						}
					},
					complete: function () {
						//	$('.loadSpan').remove();
						//	$('.progress').remove();
					}
				});
			}
		}
	});

	$(".export-selected-customer").parent().on("click", function (e) {
		window.item_ids = new Array;
		idCustomerList = new Array();
		mapBoxes = $('input[name="wk_salesforce_customer_mappingBox[]"');
		$.each(mapBoxes, function (index, value) {

			if (this.checked) {
				idCustomerList.push($(this).parent().next().text().trim());
				tokenValue = $(this).parent().nextAll().find('.customerExportIndividual').children('span').text();
			}
		});
		var response = false;
		if (idCustomerList.length) {
			if (confirm('Do you want to start synchronizing selected Customers?')) {
				$.ajax({
					type: "POST",
					url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,
					async: true,
					dataType: "json",
					beforeSend: function () {
						$('.syncMsgBox').remove();
						// setting a timeout
						$('.panel-heading').after('<br/><span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
						$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
						$('.syncMsgBox').css({
							'overflow-y': 'auto',
							'max-height': '100px',
							'resize': 'vertical'
						});
						$('#table-wk_salesforce_customer_mapping tbody').css('pointer-events', 'none');
					},
					data: {
						ajax: "1",
						action: "GetCustomerDataByCustomerId",
						prestaCustomerId: idCustomerList
					},
					success: function (obj) {
						if (!$("div").hasClass('syncMsgBox')) {

							$(".loadSpan").after("<div class='syncMsgBox'></div>");
						}
						for (var i = 0; i < obj.length; i++) {
							item_id = obj[i];
							window.item_ids.push(item_id);
						}
						if (obj.length) {
							//take confirmation before start processing records				

							$.ajax({
								type: "POST",
								url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,
								dataType: "json",
								data: {
									ajax: "1",
									action: "IsModuleConfigSet"
								},
								success: function (result) {
									if (result == 'norecordtype') {
										$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'>No Record Type :Please Go to Settings and Save the Configuration for Record Type First!!</div>");
										setTimeout(function () {
											$('.wk_status_msg').remove();
										}, 5000);
										$('.loadSpan').hide();
									} else if (result == 'notsyncAccountType') {
										$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'>No Account Id :Please Go to Settings and Save the Configuration First!!</div>");
										setTimeout(function () {
											$('.wk_status_msg').remove();
										}, 5000);
										$('.loadSpan').hide();
									} else {
										addBulkPrestashopCustomerToSalesforce(window.item_ids.length, window.item_ids.length, 1, 0);
									}

								},
								error: function (xhr) { // if error occured
									myAdminNoticesAppend('error', 'Error', xhr.responseText);
								},
								complete: function () {}
							});
						}
						//$('.loadSpan').remove();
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
				$('.panel-heading').after("<div class='wk_status_msg wk_Failed syncEntity'>No Customer Selected.</div>");
				setTimeout(function () {
					$('.wk_status_msg').remove();
				}, 5000);
			}
		}
		return response;
	});

	$('.customerAddressDelete').on('click', function () {

		token = $(this).children('.wkToken').text();
		customerMapId = $(this).children('.customerMapId').text();

		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceCustomers&token=" + token,
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "deleteMappingFromAddressMappingTable",
					customerMapId: customerMapId
				},
				success: function (result) {
					if (result == 'deleted') {
						location.reload();
						window.location.href = "index.php?controller=AdminSalesForceCustomers&conf=2&token=" + token + "#wk_salesforce_customers_mapping";
					}
				}
			});
		}
	});

	$('.deleteCustomerMapping').on('click', function () {
		prestaCustomerId = $(this).parent().parent().parent().parent().parent().parent().children(':first').next().text().trim();
		token = $(this).parent().parent().siblings('.customerExportIndividual').children('.wkToken').text();

		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceCustomers&token=" + token,
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "deleteMappingFromCustomer",
					prestaCustomerId: prestaCustomerId
				},
				success: function (result) {
					if (result == 'deleted') {
						location.reload();
						window.location.href = "index.php?controller=AdminSalesForceCustomers&conf=2&token=" + token + "#wk_salesforce_customers_mapping";
					}
				}
			});
		}
	});
	$('input[name="wk_salesforce_customer_mappingBox[]"').on('click', validateBoxCount);
	$('.dropdown-menu').on('click', validateBoxCount);
});

function validateBoxCount() {
	let count = 0;
	if (this.checked) {
		count = 1;
	} else {
		mapBoxes = $('input[name="wk_salesforce_customer_mappingBox[]"');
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

function addBulkPrestashopCustomerToSalesforce(goal, totalCount, limit, index) {
	var value = $('.progress-bar').find('.count');

	if (window.item_ids.length > 0) {
		index += 1;
		customer = window.item_ids[0];
		$.ajax({

			type: "POST",
			url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,
			data: {
				ajax: "1",
				action: "PrestaSfExportCustomer",
				customer: customer
			},
			beforeSend: function () {
				if ($('#loading').length <= 0)
						$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
				$('#loading').css({
					'opacity': 0.7
				});
				$('#loading').css({
					'pointer-events': 'none'
				});
			},
			success: function (output) {
				try {
					var obj = jQuery.parseJSON(output);
					if (obj.total) {
						customer = window.item_ids[0];

						totalCount = totalCount - limit;
						percentage = ((index * limit) / goal) * 100;
						if (percentage > 100) {
							percentage = 100;
						}
						number = Math.round(percentage);
						$('.progress-bar').css('width', number + "%");
						value.text(number + '%');
						$('.syncMsgBox').css({
							'height': '50px'
						});
						if (obj.status == 'Success') {

							$.each(obj.response, function (index, value) {

								if (value.status == 'Success') {
									$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + customerIdMsg + "</b>" + value.id_customer + "&nbsp;|&nbsp;<b>" + accountIdMsg + "</b>" + value.accountId);
									totalSuccess++;
									$('#mapError_' + value.id_customer).attr('data-original-title', 'Successfully Synchronized.');
									$('#mapError_' + value.id_customer).css('color', 'green');
									$('#mapError_' + value.id_customer).children().addClass('grid-toggler-icon-valid');
									$('#mapError_' + value.id_customer).children().text('check');
									$('#mapError_' + value.id_customer).show();
									$('#mapError_' + value.id_customer).parent().prev().text(value.accountId);
								} else if (value.status == 'Failed') {

									//	msg = "<ul>";
									$.each(value.msg, function (msgIndexx, message) {
										//	msg += "<li>"+message+"</li>";
										$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + customerIdMsg + "</b>" + value.id_customer + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + message);

									});
									//msg += "</ul>";
									totalFail++;
									$('#mapError_' + value.id_customer).attr('data-original-title', 'Error in Synchronization.');
									$('#mapError_' + value.id_customer).css('color', 'red');
									$('#mapError_' + value.id_customer).children().addClass('grid-toggler-icon-not-valid');
									$('#mapError_' + value.id_customer).children().text('clear');
									$('#mapError_' + value.id_customer).show();
								}
								totalCustomers++;
							});
						} else {
							$.each(obj.response, function (index, value) {
								index = Math.floor(Math.random() * 1000);
								//msg = "<ul>";
								$.each(value.msg, function (msgIndexx, message) {
									//msg += "<li>"+message+"</li>";
									$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + customerIdMsg + "</b>" + value.id_customer + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + message);
								});
								//	msg += "</ul>";

							});
						}

						window.item_ids.shift();
						addBulkPrestashopCustomerToSalesforce(goal, totalCount, limit, index);

					}
				} catch (err) {

					// wp_ajax.abort();
				}
			},
			error: function (xhr) { // if error occured

			},
			complete: function () {
				$('.loadSpan').remove();
				if (totalCount == 0) {
					$('.progress').remove();
					$('#loading').css({
						'opacity': 1
					});
					$('#loading').css({
						'pointer-events': 'auto'
					});
					$('#table-wk_salesforce_customer_mapping tbody').css('pointer-events', 'auto');
				}
			}
		});
	} else {

	}
}

function addPrestashopCustomerToSalesforceBulk(customerList, number) {
	//console.log(customerList);
	var msg;
	var response = false;

	var panelHead = $(".panel-heading");
	var i, j, temparray, chunk = 1;

	if (customerList.length) {
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,

			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "IsModuleConfigSet"
			},
			beforeSend: function () {
				if ($('#loading').length <= 0)
						$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
				$('#loading').css({
					'opacity': 0.7
				});
				$('#loading').css({
					'pointer-events': 'none'
				});
			},
			success: function (result) {
				if (result == 'norecordtype') {
					$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'>No Record Type :Please Go to Settings and Save the Configuration for Record Type First!!</div>");
				} else if (result == 'notsyncAccountType') {
					$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'>No Account Id :Please Go to Settings and Save the Configuration First!!</div>");
				} else {
					for (i = 0, j = customerList.length; i < j; i += chunk) {

						// $('.loadSpan').show();

						slicedCustomerData = customerList.slice(i, i + chunk);
						$.ajax({
							type: "POST",
							url: "index.php?controller=AdminSalesForceCustomers&token=" + tokenValue,
							async: false,
							dataType: "json",
							data: {
								ajax: "1",
								action: "AddPrestashopCustomerToSalesforceBulk",
								customerList: slicedCustomerData
							},
							beforeSend: function () {
								$('.wk_status_msg').remove();
								$('.loadSpan').show();
							},
							success: function (obj) {
								$('.syncMsgBox').css({
									// 'height': '50px',
									'overflow-y': 'auto',
									'max-height': '100px',
									'resize': 'vertical'
								});
								if (obj.status == 'Success') {
									$.each(obj.response, function (index, value) {

										if (value.status == 'Success') {
											$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + customerIdMsg + "</b>" + value.id_customer + "&nbsp;|&nbsp;<b>" + accountIdMsg + "</b>" + value.accountId);
											totalSuccess++;
											$('#mapError_' + value.id_customer).attr('data-original-title', 'Successfully Synchronized.');
											$('#mapError_' + value.id_customer).css('color', 'green');
											$('#mapError_' + value.id_customer).children().addClass('grid-toggler-icon-valid');
											$('#mapError_' + value.id_customer).children().text('check');
											$('#mapError_' + value.id_customer).show();
											$('#mapError_' + value.id_customer).parent().prev().text(value.accountId);
										} else if (value.status == 'Failed') {

											//	msg = "<ul>";
											$.each(value.msg, function (msgIndexx, message) {
												//	msg += "<li>"+message+"</li>";
												$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + customerIdMsg + "</b>" + value.id_customer + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + message);

											});
											//msg += "</ul>";
											totalFail++;
											$('#mapError_' + value.id_customer).attr('data-original-title', 'Error in Synchronization.');
											$('#mapError_' + value.id_customer).css('color', 'red');
											$('#mapError_' + value.id_customer).children().addClass('grid-toggler-icon-not-valid');
											$('#mapError_' + value.id_customer).children().text('clear');
											$('#mapError_' + value.id_customer).show();
										}
										totalCustomers++;
									});
								} else {
									$.each(obj.response, function (index, value) {
										index = Math.floor(Math.random() * 1000);
										//msg = "<ul>";
										$.each(value.msg, function (msgIndexx, message) {
											//msg += "<li>"+message+"</li>";
											$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + customerIdMsg + "</b>" + value.id_customer + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + message);
										});
										//	msg += "</ul>";

									});
								}
							},
							complete: function (result) {
								$('.loadSpan').remove();
								$('.progress').remove();
								$('#loading').css({
									'opacity': 1
								});
								$('#loading').css({
									'pointer-events': 'auto'
								});
								$('#table-wk_salesforce_customer_mapping tbody').css('pointer-events', 'auto');
							}
						});
					}
				}
			},
			complete: function (result) {
				$('.loadSpan').remove();
				$('.progress').remove();
				$('#loading').css({
					'opacity': 1
				});
				$('#loading').css({
					'pointer-events': 'auto'
				});
				$('#table-wk_salesforce_customer_mapping tbody').css('pointer-events', 'auto');
			},
			error: function (res) {


			}
		});

	} else {
		$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'><div class='wk_status'><b>" + statusText + "</b><span class='wk_st'>Failed</span></div><div class='wk_msg'><b>" + msgText + "</b>Customer data not found...</div></div>");
		setTimeout(function () {
			$('.wk_status_msg').remove();
		}, 5000);
	}
	return response;
}