var totalFail = 0;
var totalSuccess = 0;
var totalCategories = 0;
var totalMsg = "Total";
var categoryIdMsg = "Category Id: ";
var categorySalesforceIdMsg = "Salesforce Category Id: ";
var successMsg = "Category created successfully.";
var categorySyncMsg = "Category(s) was syncronized.";
var categorySyncSuccessMsg = "Category(s) have been syncronized successfully.";
var categorySyncFailMsg = "Category(s) failed to syncronized.";
var msgText = "Message: ";
var categoryNameMsg = "Category Name: ";
var statusText = "Status: ";

$(document).on('ready', function () {
	validateBoxCount();
	$(".export-selected-category").parent().on("click", function (e) {

		window.item_ids = new Array;
		idCategoryList = new Array();
		mapBoxes = $('input[name="wk_salesforce_categories_mappingBox[]"');

		$.each(mapBoxes, function (index, value) {

			if (this.checked) {
				idCategoryList.push($(this).parent().next().text().trim());
				prestaCategoryShopId = $(this).parent().next().next().next().text().trim();
				token = $(this).parent().nextAll().find('.categoryExportIndividual').children('span').text();
			}
		});
		var response = false;
		if (idCategoryList.length) {
			continueResponse = confirm('Do you want to start synchronizing All/Filtered Categories?');
			if (continueResponse) {
				$.ajax({
					type: "POST",
					url: "index.php?controller=AdminSalesForceCategories&token=" + token,
					async: true,
					dataType: "json",
					beforeSend: function () {
						$('.syncMsgBox').remove();
						addLoader();

						$('.syncMsgBox').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});

					},
					data: {
						ajax: "1",
						action: "GetCategoryDataByCategoryId",
						prestaCategoryId: idCategoryList,
						prestaCategoryShopId: prestaCategoryShopId
					},
					success: function (prestashopCategoryData) {
						if (!$("div").hasClass('syncMsgBox')) {
							$(".loadSpanBulk").after("<div class='syncMsgBox'></div>");
						}
						for (var i = 0; i < prestashopCategoryData.length; i++) {
							item_id = prestashopCategoryData[i];
							window.item_ids.push(item_id);
						}

						if (prestashopCategoryData.length) {
							addBulkPrestashopCategoryToSalesForce(window.item_ids.length, window.item_ids.length, 1, 0);
						}
						$.each(mapBoxes, function (index, value) {
							if (this.checked) {
								$(this).prop("checked", false);
							}
						});
					},
					error: function (xhr) { // if error occured
						myAdminNoticesAppend('error', 'Error', xhr.responseText);
					},
				});
			}
			return response;
		}
	});

	$('.categoryExportIndividual').on('click', function () {

		prestaCategoryId = $(this).parent().parent().parent().parent().children(':first').next().text().trim();
		prestaCategoryShopId = $(this).parent().parent().parent().parent().children(':first').next().next().next().text().trim();
		token = $(this).children('span').text();
		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceCategories&token=" + token,
				async: true,
				dataType: "json",
				beforeSend: function () {
					$('.syncMsgBox').remove();
					addLoader();

					$('.syncMsgBox').css({
						'overflow-y': 'auto',
						'max-height': '150px',
						'resize': 'vertical'
					});

				},
				data: {
					ajax: "1",
					action: "GetCategoryDataByCategoryId",
					prestaCategoryId: prestaCategoryId,
					prestaCategoryShopId: prestaCategoryShopId
				},
				success: function (result) {
					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpan").after("<div class='syncMsgBox'></div>");
					}
					addPrestashopCategoryToSalesForceRequestBulk(result);
					//$('.loadSpan').remove();
				}
			});
		}
	});

	$('.export-all-category').parent().on('click', function () {
		token = $('.categoryExportIndividual:first').children('span').text();
		if (token) {
			if (confirm('Do you want to start synchronizing All/Filtered Categories?')) {
				window.item_ids = new Array;
				if (token) {
					$.ajax({
						type: "POST",
						url: "index.php?controller=AdminSalesForceCategories&token=" + token,
						//async: true,
						dataType: "json",
						beforeSend: function () {
							$('.syncMsgBox').remove();
							addLoader();
							$('.syncMsgBox').css({
								'overflow-y': 'auto',
								'max-height': '150px',
								'resize': 'vertical'
							});


						},
						data: {
							ajax: "1",
							action: "GetPrestashopCategoriesDetails",
						},
						success: function (prestashopCategoryData) {
							if (!$("div").hasClass('syncMsgBox')) {
								$(".loadSpanBulk").after("<div class='syncMsgBox'></div>");
							}
							for (var i = 0; i < prestashopCategoryData.length; i++) {
								item_id = prestashopCategoryData[i];
								window.item_ids.push(item_id);
							}
							if (prestashopCategoryData.length) {
								//take confirmation before start processing records				
								addBulkPrestashopCategoryToSalesForce(window.item_ids.length, window.item_ids.length, 1, 0);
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
				}
			}
		}
	});

	$('.deleteCategoryMapping').on('click', function () {

		prestaCategoryId = $(this).parent().parent().parent().parent().parent().parent().children(':first').next().text().trim();

		token = $(this).parent().parent().siblings('.categoryExportIndividual').children('.wkToken').text();

		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceCategories&token=" + token,
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "deleteMappingFromCategory",
					prestaCategoryId: prestaCategoryId
				},
				success: function (result) {
					if (result == 'deleted') {
						location.reload();
						window.location.href = "index.php?controller=AdminSalesForceCategories&conf=2&token=" + token + "#wk_salesforce_categories_mapping";
					}
				}
			});
		}
	});
	$('input[name="wk_salesforce_categories_mappingBox[]"').on('click', validateBoxCount);
	$('.dropdown-menu').on('click', validateBoxCount);
});

function validateBoxCount() {
	let count = 0;
	if (this.checked) {
		count = 1;
	} else {
		mapBoxes = $('input[name="wk_salesforce_categories_mappingBox[]"');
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

//export category bulk and selected sync
function addBulkPrestashopCategoryToSalesForce(goal, totalCount, limit, index) {
	var response = false;
	var msg;
	var value = $('.progress-bar').find('.count');
	if (window.item_ids.length > 0) {
		index += 1;
		categoryListData = window.item_ids[0];
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceCategories&token=" + token,
			data: {
				ajax: "1",
				action: "ExportBulkPrestashopCategoryToSalesForce",
				categoryListData: categoryListData
			},
			beforeSend: function () {
				console.log($('#loading').length)
				$('.loadSpanBulk').show();
				if ($('#loading').length <= 0)
					$('#main').wrapAll('<div id="loading" class="overlay"><\/div>');
			},
			success: function (output) {
				var obj = jQuery.parseJSON(output);
				if (obj.total) {
					categoryListData = window.item_ids[0];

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
							if (value.status == 'Success') {
								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + categoryIdMsg + "</b>" + value.id_category + "&nbsp;|&nbsp;<b>" + categorySalesforceIdMsg + "</b>" + value.sfCategoryId);
								$('#mapError_' + value.id_category).attr('data-original-title', value.msg);
								$('#mapError_' + value.id_category).css('color', 'green');
								$('#mapError_' + value.id_category).children().addClass('grid-toggler-icon-valid');
								$('#mapError_' + value.id_category).children().text('check');
								$('#mapError_' + value.id_category).show();
								$('#mapError_' + value.id_category).parent().prev().text(value.sfCategoryId);

								totalSuccess++;
							} else if (value.status == 'Failed') {
								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + categoryIdMsg + "</b>" + value.id_category + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
								$('#mapError_' + value.id_category).attr('data-original-title', value.msg);
								$('#mapError_' + value.id_category).css('color', 'red');
								$('#mapError_' + value.id_category).children().addClass('grid-toggler-icon-valid');
								$('#mapError_' + value.id_category).children().text('check');
								$('#mapError_' + value.id_category).show();
								$('#mapError_' + value.id_category).children().text('clear');

								totalFail++;
							}
							totalCategories++;
						});

						response = true;
					} else {
						$.each(obj.response, function (index, value) {

							msg = "<ul>";
							msg += "<li>" + value.msg + "</li>";
							msg += "</ul>";

							$('#mapError_' + value.id_category).attr('data-original-title', value.msg);
							$('#mapError_' + value.id_category).css('color', 'red');
							$('#mapError_' + value.id_category).children().addClass('grid-toggler-icon-not-valid');
							$('#mapError_' + value.id_category).children().text('clear');
							$('#mapError_' + value.id_category).show();

							$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + categoryIdMsg + "</b>" + value.id_category + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
						});
					}
					window.item_ids.shift();
					addBulkPrestashopCategoryToSalesForce(goal, totalCount, limit, index);
				}

			},
			complete: function (result) {
				if (totalCount == 0) {
					$("#main").unwrap();
					$('.loadSpanBulk').remove();
					$('.progress').remove();
				}
			}
		});
	}
	return response;
}

function addPrestashopCategoryToSalesForceRequestBulk(categoryList) {

	var msg;
	var response = false;
	var panelHead = $(".panel-heading");
	var i, j, temparray, chunk = 1;

	if (categoryList.length) {
		for (i = 0, j = categoryList.length; i < j; i += chunk) {
			temparray = categoryList.slice(i, i + chunk);
			/////
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceCategories&token=" + token,
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "AddPrestashopCategoryToSalesForceBulk",
					categoryList: temparray
				},
				beforeSend: function () {
					if ($('#loading').length <= 0)
						$('#main').wrap('<div id="loading" class="overlay"><\/div>');
					$('.loadSpan').show();

				},
				success: function (obj) {

					if (obj.status == 'Success') {
						$.each(obj.response, function (index, value) {
							if (value.status == 'Success') {
								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + categoryIdMsg + "</b>" + value.id_category + "&nbsp;|&nbsp;<b>" + categorySalesforceIdMsg + "</b>" + value.sfCategoryId);
								$('#mapError_' + value.id_category).attr('data-original-title', value.msg);
								$('#mapError_' + value.id_category).css('color', 'green');
								$('#mapError_' + value.id_category).children().addClass('grid-toggler-icon-valid');
								$('#mapError_' + value.id_category).children().text('check');
								$('#mapError_' + value.id_category).show();
								$('#mapError_' + value.id_category).parent().prev().text(value.sfCategoryId);

								totalSuccess++;
							} else if (value.status == 'Failed') {
								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + categoryIdMsg + "</b>" + value.id_category + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
								$('#mapError_' + value.id_category).attr('data-original-title', value.msg);
								$('#mapError_' + value.id_category).css('color', 'red');
								$('#mapError_' + value.id_category).children().addClass('grid-toggler-icon-valid');
								$('#mapError_' + value.id_category).children().text('check');
								$('#mapError_' + value.id_category).show();
								$('#mapError_' + value.id_category).children().text('clear');

								totalFail++;
							}
							totalCategories++;
						});

						response = true;
					} else {
						$.each(obj.response, function (index, value) {

							msg = "<ul>";
							msg += "<li>" + value.msg + "</li>";
							msg += "</ul>";

							$('#mapError_' + value.id_category).attr('data-original-title', value.msg);
							$('#mapError_' + value.id_category).css('color', 'red');
							$('#mapError_' + value.id_category).children().addClass('grid-toggler-icon-not-valid');
							$('#mapError_' + value.id_category).children().text('clear');
							$('#mapError_' + value.id_category).show();

							$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + categoryIdMsg + "</b>" + value.id_category + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
						});
					}
				},
				complete: function (result) {
					$("#main").unwrap()
					$('.loadSpan').remove();
					$('.loadSpanBulk').remove();
					$('.progress').remove();
				}
			});
		}
	} else {
		$('div.syncMsgBox').append("<div id='wkSyncItem_x' class='wk_status_msg wk_Failed'><div class='wk_status'><b>" + statusText + "</b><span class='wk_st'>Failed</span></div><div class='wk_msg'><b>" + msgText + "</b>Error! Category data not found.</div></div>");
	}

	return response;
}

function addLoader() {
	$('.panel-heading').after('<br/><span class="loadSpanBulk"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
	$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
}