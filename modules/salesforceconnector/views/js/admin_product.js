var totalFail = 0;
var totalSuccess = 0;
var totalProducts = 0;
var alertMsg = "please select product";
var productIdMsg = "Product Id: ";
var sfproductIdMsg = "Salesforce Product Id: ";
var totalMsg = "Total ";
var productSyncMsg = "Product(s) was syncronized.";
var productSyncSuccessMsg = " Product(s) have been syncronized successfully.";
var productSyncFailMsg = " Product(s) failed to syncronized.";
var msgText = "Message: ";
var productNameMsg = "Product Name: ";
var statusText = "Status: ";

$(document).on('ready', function () {
	validateBoxCount();
	$('.deleteProductMapping').on('click', function () {

		prestaProductId = $(this).parent().parent().parent().parent().parent().parent().children(':first').next().text().trim();

		token = $(this).parent().parent().siblings('.productExportIndividual').children('.wkToken').text();

		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceProducts&token=" + token,
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "deleteMappingFromProduct",
					prestaProductId: prestaProductId
				},
				success: function (result) {
					if (result == 'deleted') {
						location.reload();
						window.location.href = "index.php?controller=AdminSalesForceProducts&conf=2&token=" + token + "#wk_salesforce_products_mapping";
					}
				}
			});
		}
	});

	$('.productExportIndividual').on('click', function () {
		prestaProductId = $(this).parent().parent().parent().parent().children(':first').next().text().trim();
		prestaShopId = $(this).parent().parent().parent().parent().children('td').eq(1).next().next().text().trim();
		token = $(this).children('span').text();
		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceProducts&token=" + token,
				async: true,
				dataType: "json",
				beforeSend: function () {
					// setting a timeout
					$('.syncMsgBox').remove();
					$('.wk_status_msg').remove();
					$('.panel-heading').after('<span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span>');
					$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
					$('.syncMsgBox').css({
						'overflow-y': 'auto',
						'max-height': '150px',
						'resize': 'vertical'
					});
					$('.loadSpan').show();
					if ($('#loading').length <= 0)
						$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
				},
				data: {
					ajax: "1",
					action: "GetProductDataByProductId",
					prestaProductId: prestaProductId,
					prestaShopId: prestaShopId
				},
				success: function (productData) {
					if (!$("div").hasClass('syncMsgBox')) {

						$(".loadSpan").after("<div class='syncMsgBox'></div>");
					}
					addPrestashopProductToSalesforceBulk(productData);
					//$('.loadSpan').remove();
				},
				complete: function () {
					$("#main").unwrap();
					$('.loadSpan').hide();
				}
			});
		}
	});

	//Selected export for Multistore
	$(".export-selected-multistore").parent().on("click", function (e) {
		window.item_ids = new Array;
		idProductList = new Array();
		idShopList = new Array();
	
		idProductShopList = new Array();
		// console.log('export-selected-multistore ');
		mapBoxes = $('input[name="wk_salesforce_products_mappingBox[]"');
		console.log('mapBoxes');console.log(mapBoxes);
		$.each(mapBoxes, function (index, value) {

			if (this.checked) {
				idProductList.push($(this).parent().next().text().trim());
				idShopList.push($(this).parent().next().next().text().trim());
				console.log('idProductList');console.log(idProductList);
				arrayofidproduct = new Array();
				arrayofidproduct.push($(this).parent().next().text().trim(),$(this).parent().next().next().next().text().trim());
				idProductShopList.push(arrayofidproduct);
				token = $(this).parent().nextAll().find('.productExportIndividual').children('span').text();
			}
		});
		var response = false;
			console.log('idProductShopList');console.log(idProductShopList);
			console.log('length');console.log(idProductShopList.length);
			if (idProductShopList.length) {
				$.ajax({
					type: "POST",
					url: "index.php?controller=AdminSalesForceProducts&token=" + token,
					async: true,
					dataType: "json",
					beforeSend: function () {
						$('.syncMsgBox').remove();
						$('.wk_status_msg').remove();
						$('.panel-heading').after('<br/><span class="loadSpanBulk"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
						$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
						$('.syncMsgBox').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
						$('.loadSpan').show();
						if ($('#loading').length <= 0)
							$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
					},
					data: {
						ajax: "1",
						action: "GetProductByProductAndShopId",
						prestaProductId: idProductShopList,
					},
					success: function (prestashopProductData) {
						if (!$("div").hasClass('syncMsgBox')) {
							$(".loadSpanBulk").after("<div class='syncMsgBox'></div>");
						}
						for (var i = 0; i < prestashopProductData.length; i++) {
							item_id = prestashopProductData[i];
							window.item_ids.push(item_id);
						}
						if (prestashopProductData.length) {
							//check if corporate currency of salesforce exist on Prestashop
							if (confirm('Do you want to start synchronizing selected products?')) {
								$.ajax({
									type: "POST",
									url: "index.php?controller=AdminSalesForceProducts&token=" + token,
									//async: false,
									dataType: "json",
									data: {
										ajax: "1",
										action: "checkForCorporateCurrency"
									},
									beforeSend: function () {
										$('.loadSpanBulk').show();
									},
									success: function (result) {
										if (result != 'exist') {
											continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
										}
										//
										if (result == 'exist' || continueResponse) {
											addBulkPrestashopProductToSalesforce(window.item_ids.length, window.item_ids.length, 1, 0);
										} else {
											$('.loadSpanBulk').remove();
											$('.progress').remove();
	
										}
									}
								});
							}
						}
					},
					complete: function (result) {
						$("#main").unwrap();
						// for selected export
						mapBoxes = $('input[name="wk_salesforce_products_mappingBox[]"');
						$.each(mapBoxes, function (index, value) {
							if (this.checked) {
								$(this).prop("checked", false);
							}
						});
					}
				});
			} else {
				if (!$("div").hasClass('syncEntity')) {
					$('.panel-heading').after("<div class='syncEntity wk_status_msg wk_Failed'>No Product Selected.</div>");
				}
			}
			return response;
	});
	$(".export-selected-product").parent().on("click", function (e) {

		window.item_ids = new Array;
		idProductList = new Array();
		idShopList = new Array();
		mapBoxes = $('input[name="wk_salesforce_products_mappingBox[]"');

		$.each(mapBoxes, function (index, value) {

			if (this.checked) {
				idProductList.push($(this).parent().next().text().trim());
				idShopList.push($(this).parent().next().next().text().trim());
				token = $(this).parent().nextAll().find('.productExportIndividual').children('span').text();
			}
		});
		var response = false;

		if (idProductList.length) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceProducts&token=" + token,
				async: true,
				dataType: "json",
				beforeSend: function () {
					$('.syncMsgBox').remove();
					$('.wk_status_msg').remove();
					$('.panel-heading').after('<br/><span class="loadSpanBulk"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
					$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
					$('.syncMsgBox').css({
						'overflow-y': 'auto',
						'max-height': '150px',
						'resize': 'vertical'
					});
					$('.loadSpan').show();
					if ($('#loading').length <= 0)
						$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
				},
				data: {
					ajax: "1",
					action: "GetProductDataByProductId",
					prestaProductId: idProductList,
					prestaShopId: idShopList
				},
				success: function (prestashopProductData) {
					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpanBulk").after("<div class='syncMsgBox'></div>");
					}
					for (var i = 0; i < prestashopProductData.length; i++) {
						item_id = prestashopProductData[i];
						window.item_ids.push(item_id);
					}
					if (prestashopProductData.length) {
						//check if corporate currency of salesforce exist on Prestashop
						if (confirm('Do you want to start synchronizing selected products?')) {
							$.ajax({
								type: "POST",
								url: "index.php?controller=AdminSalesForceProducts&token=" + token,
								//async: false,
								dataType: "json",
								data: {
									ajax: "1",
									action: "checkForCorporateCurrency"
								},
								beforeSend: function () {
									$('.loadSpanBulk').show();
								},
								success: function (result) {
									if (result != 'exist') {
										continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
									}
									//
									if (result == 'exist' || continueResponse) {
										addBulkPrestashopProductToSalesforce(window.item_ids.length, window.item_ids.length, 1, 0);
									} else {
										$('.loadSpanBulk').remove();
										$('.progress').remove();

									}
								}
							});
						}
					}

					//$('.loadSpan').remove();
					// $.each(mapBoxes, function(index, value){
					// 	if (this.checked) {
					// 		$(this).prop("checked", false);
					// 	} 			
					// });	
				},
				complete: function (result) {
					
					// for selected export
					mapBoxes = $('input[name="wk_salesforce_products_mappingBox[]"');
					$.each(mapBoxes, function (index, value) {
						if (this.checked) {
							$(this).prop("checked", false);
						}
					});
				}
			});
		} else {
			if (!$("div").hasClass('syncEntity')) {
				$('.panel-heading').after("<div class='syncEntity wk_status_msg wk_Failed'>No Product Selected.</div>");
			}
		}
		return response;
	});

	$('.export-all-product').parent().on('click', function () {
		token = $('.productExportIndividual:first').children('span').text();
		if (token) {
			if (confirm('Do you want to start synchronizing All/Filtered products?')) {
				$('.loadSpan').show();
				if ($('#loading').length <= 0)
					$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
				window.item_ids = new Array;
				if (token) {
					$.ajax({
						type: "POST",
						url: "index.php?controller=AdminSalesForceProducts&token=" + token,
						//async: true,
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
						},
						data: {
							ajax: "1",
							action: "GetPrestashopProductDetails",
						},
						success: function (prestashopProductData) {
							if (!$("div").hasClass('syncMsgBox')) {
								$(".loadSpanBulk").after("<div class='syncMsgBox'></div>");
							}
							for (var i = 0; i < prestashopProductData.length; i++) {
								item_id = prestashopProductData[i];
								window.item_ids.push(item_id);
							}
							if (prestashopProductData.length) {
								//check if corporate currency of salesforce exist on Prestashop
								$.ajax({
									type: "POST",
									url: "index.php?controller=AdminSalesForceProducts&token=" + token,
									//async: false,
									dataType: "json",
									data: {
										ajax: "1",
										action: "checkForCorporateCurrency"
									},
									beforeSend: function () {
										$('.loadSpanBulk').show();
									},
									success: function (result) {
										if (result != 'exist') {
											continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
										}
										//
										if (result == 'exist' || continueResponse) {
											addBulkPrestashopProductToSalesforce(window.item_ids.length, window.item_ids.length, 1, 0);
										}
									}
								});
							}
						},
						complete: function (result) {
							
						}					

					});
				}
			}
		}
	});

	$('input[name="wk_salesforce_products_mappingBox[]"').on('click', validateBoxCount);
	$('.dropdown-menu').on('click', validateBoxCount);
});

function validateBoxCount() {
	let count = 0;
	if (this.checked) {
		count = 1;
	} else {
		mapBoxes = $('input[name="wk_salesforce_products_mappingBox[]"');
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

function addBulkPrestashopProductToSalesforce(goal, totalCount, limit, index) {
	var msg;
	var response = false;
	var wkSyncMsg = $(".wkSyncMsg");

	var value = $('.progress-bar').find('.count');

	if (window.item_ids.length > 0) {
		index += 1;
		ProductListData = window.item_ids[0];
		$('.loadSpanBulk').show();
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceProducts&token=" + token,
			data: {
				ajax: "1",
				action: "ExportBulkPrestashopProductToSalesforce",
				ProductListData: ProductListData
			},
			beforeSend: function () {

			},
			success: function (output) {
				var obj = jQuery.parseJSON(output);
				if (obj.total) {
					ProductListData = window.item_ids[0];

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

							$('#mapError_' + value.id_product).attr('data-original-title', value.msg);
							$('#mapError_' + value.id_product).show();
							$('#mapError_' + value.id_product).parent().prev().text(value.sf_id_product);

							if (value.status == 'Success') {
								$('#mapError_' + value.id_product).css('color', 'green');
								$('#mapError_' + value.id_product).children().addClass('grid-toggler-icon-valid');
								$('#mapError_' + value.id_product).children().text('check');
								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + productIdMsg + "</b>" + value.id_product + "&nbsp;|&nbsp;<b>" + sfproductIdMsg + "</b>" + value.sf_id_product);
								totalSuccess++;
							} else if (value.status == 'Failed') {
								$('#mapError_' + value.id_product).attr('data-original-title', 'Error Synchronized.');
								$('#mapError_' + value.id_product).css('color', 'red');
								$('#mapError_' + value.id_product).children().addClass('grid-toggler-icon-not-valid');
								$('#mapError_' + value.id_product).children().text('clear');
								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + productIdMsg + "</b>" + value.id_product + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
								totalFail++;
							}
							totalProducts++;
						});
						response = true;
					} else {
						$.each(obj.response, function (index, value) {

							$('#mapError_' + value.id_product).attr('data-original-title', 'Error Synchronized.');
							$('#mapError_' + value.id_product).css('color', 'red');
							$('#mapError_' + value.id_product).children().addClass('grid-toggler-icon-not-valid');
							$('#mapError_' + value.id_product).children().text('clear');
							$('#mapError_' + value.id_product).show();

							$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + productIdMsg + "</b>" + value.id_product + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
						});
					}
					window.item_ids.shift();
					addBulkPrestashopProductToSalesforce(goal, totalCount, limit, index);

				}

			},
			complete: function (result) {
			
				if (totalCount == 0) {
					
					$('.loadSpanBulk').remove();
					$('.progress').remove();
					$("#main").unwrap();
				}

			}
		});
	}


	return response;
}

function addPrestashopProductToSalesforceBulk(products) {
	var msg;
	var response = false;
	var wkSyncMsg = $(".wkSyncMsg");
	var i, j, temparray, chunk = 1;
	if (products.length) {
		//check if corporate currency of salesforce exist on Prestashop
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceProducts&token=" + token,
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "checkForCorporateCurrency"
			},
			beforeSend: function () {

			},
			success: function (result) {
				if (result != 'exist') {
					continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
				}
				//
				if (result == 'exist' || continueResponse) {
					for (i = 0, j = products.length; i < j; i += chunk) {
						$('.loadSpan').show();
						temparray = products.slice(i, i + chunk);
						$.ajax({
							type: "POST",
							url: "index.php?controller=AdminSalesForceProducts&token=" + token,
							async: false,
							dataType: "json",
							data: {
								ajax: "1",
								action: "AddPrestashopProductToSalesforceBulk",
								productList: temparray
							},
							beforeSend: function (result) {
								// $('.syncMsgBox').remove();
								$('.wk_status_msg').remove();
								$('.loadSpan').show();
							},
							success: function (obj) {
								if (obj.status == 'Success') {

									$.each(obj.response, function (index, value) {

										$('#mapError_' + value.id_product).attr('data-original-title', value.msg);
										$('#mapError_' + value.id_product).show();
										$('#mapError_' + value.id_product).parent().prev().text(value.sf_id_product);

										if (value.status == 'Success') {
											$('#mapError_' + value.id_product).css('color', 'green');
											$('#mapError_' + value.id_product).children().addClass('grid-toggler-icon-valid');
											$('#mapError_' + value.id_product).children().text('check');
											$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + productIdMsg + "</b>" + value.id_product + "&nbsp;|&nbsp;<b>" + sfproductIdMsg + "</b>" + value.sf_id_product);
											totalSuccess++;
										} else if (value.status == 'Failed') {
											$('#mapError_' + value.id_product).attr('data-original-title', 'Error Synchronized.');
											$('#mapError_' + value.id_product).css('color', 'red');
											$('#mapError_' + value.id_product).children().addClass('grid-toggler-icon-not-valid');
											$('#mapError_' + value.id_product).children().text('clear');
											$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + productIdMsg + "</b>" + value.id_product + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
											totalFail++;
										}
										totalProducts++;
									});
									response = true;
								} else {
									$.each(obj.response, function (index, value) {

										$('#mapError_' + value.id_product).attr('data-original-title', 'Error Synchronized.');
										$('#mapError_' + value.id_product).css('color', 'red');
										$('#mapError_' + value.id_product).children().addClass('grid-toggler-icon-not-valid');
										$('#mapError_' + value.id_product).children().text('clear');
										$('#mapError_' + value.id_product).show();

										$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + productIdMsg + "</b>" + value.id_product + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
									});
								}
							},
							complete: function (result) {
								$('.loadSpan').remove();
								$('.progress').remove();
							}
						});
					}
				} else {
					$('.loadSpan').remove();
					$('.progress').remove();
				}
			}
		});
	} else {
		$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'><div class='wk_status'><b>" + statusText + "</b><span class='wk_st'>Failed</span></div><div class='wk_msg'><b>" + msgText + "</b>Error! Product data not found.</div></div>");
	}
	return response;
}