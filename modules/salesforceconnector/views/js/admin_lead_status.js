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
var totalSuccess = 0;
var totalContactUs = 0;

var totalMsg = "Total";
var contactUsIdMsg = "ContactUs Id: ";
var leadSalesforceIdMsg = "Salesforce Lead Id: ";
var successMsg = "Lead created successfully.";
var leadSyncMsg = "Lead(s) was syncronized.";
var leadSyncSuccessMsg = "Lead(s) have been syncronized successfully.";
var leadSyncFailMsg = "Lead(s) failed to syncronized.";
var msgText = "Message: ";
var statusText = "Status: ";

$(document).ready(function () {
	validateBoxCount();
	$('.contactusExportIndividual').on('click', function () {

		if ($('.contactusExportIndividual').length == 1) {
			prestaContactUsId = $(this).parent().parent().parent().parent().children(':first').text().trim();
		} else {
			prestaContactUsId = $(this).parent().parent().parent().parent().children(':first').next().text().trim();
		}

		token = $(this).children('span').text();
		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceContactUs&token=" + token,
				async: true,
				dataType: "json",
				beforeSend: function () {
					// setting a timeout
					$('.syncMsgBox').remove();
					$('.wk_status_msg').remove();
					$('.loadSpanBulk').show();
					$('.panel-heading').after('<span class="loadSpan"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span>');
					$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
					$('.syncMsgBox').css({
						'height': '100px',
						'overflow-y': 'scroll'
					});
				},
				data: {
					ajax: "1",
					action: "GetContactUsDataByContactUsId",
					prestaContactUsId: prestaContactUsId
				},
				success: function (result) {

					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpan").after("<div class='syncMsgBox'></div>");
					}

					idContactUsList = new Array();
					idContactUsList[0] = result;

					if (result == 'nonExist') {
						$('div.syncMsgBox').append("<div id='wkSyncItem_' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>Not a Registered User</b>&nbsp;|&nbsp;<b></b>");
						$('#mapError_').css('color', 'red');
						$('#mapError_').children().addClass('grid-toggler-icon-not-valid');
						$('#mapError_').children().text('clear');
						$('.loadSpan').remove();
					} else {
						addPrestashopContactUsToSalesForceRequestBulk(idContactUsList[0]);
					}
				}
			});
		}

	});

	$(".export-selected-contactus").parent().on("click", function (e) {
		window.item_ids = new Array;
		idContactusList = new Array();
		mapBoxes = $('input[name="wk_salesforce_contact_us_mappingBox[]"');
		$.each(mapBoxes, function (index, value) {

			if (this.checked) {
				idContactusList.push($(this).parent().next().text().trim());
				token = $(this).parent().nextAll().find('.contactusExportIndividual').children('span').text();
			}
		});

		var response = false;
		if (idContactusList.length) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceContactUs&token=" + token,
				async: true,
				dataType: "json",
				beforeSend: function () {
					// setting a timeout
					$('.syncMsgBox').remove();
					$('.wk_status_msg').remove();
					$('.loadSpanBulk').show();
					$('.panel-heading').after('<br/><span class="loadSpanBulk"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
					$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
					$('.syncMsgBox').css({
						'overflow-y': 'auto',
						'max-height': '150px',
						'resize': 'vertical'
					});
					$('#loading').css({
						'opacity': 0.7
					});
					$('#loading').css({
						'pointer-events': 'none'
					});
					$('#table-wk_salesforce_contact_us_mapping tbody').css('pointer-events', 'none');
				},
				data: {
					ajax: "1",
					action: "GetContactUsDataByContactUsId",
					prestaContactUsId: idContactusList
				},
				success: function (prestashopContactusData) {

					if (!$("div").hasClass('syncMsgBox')) {
						$(".loadSpanBulk").after("<div class='syncMsgBox'></div>");
					}
					for (var i = 0; i < prestashopContactusData.length; i++) {
						item_id = prestashopContactusData[i];
						window.item_ids.push(item_id);
					}

					if (prestashopContactusData.length && prestashopContactusData != 'nonExist') {
						continueResponse = confirm('Do you want to start synchronizing Selected Contact Us as Leads?');
						if (continueResponse) {
							addBulkPrestashopContactUsToSalesForceRequest(window.item_ids.length, window.item_ids.length, 1, 0);
						}
					} else {
						$('.loadSpanBulk').remove();
						$('.progress').remove();
					}
					$.each(mapBoxes, function (index, value) {
						if (this.checked) {
							$(this).prop("checked", false);
						}
					});
				},
				complete: function () {}
			});
		} else {
			if (!$("div").hasClass('syncEntity')) {
				$('.panel-heading').after("<div class='wk_status_msg wk_Failed syncEntity'>No Contact us data Selected.</div>");
				$('#table-wk_salesforce_contact_us_mapping tbody').css('pointer-events', 'auto');
			}
		}
		return response;
	});



	$('.export-all-contactus').parent().on('click', function () {
		token = $('.contactusExportIndividual:first').children('span').text();
		if (token) {
			if (confirm('Do you want to start synchronizing All/Filtered leads?')) {
				$('.syncMsgBox').remove();
				$('.wk_status_msg').remove();
				$('.loadSpanBulk').show();
				window.item_ids = new Array;
				if (token) {
					$.ajax({
						type: "POST",
						url: "index.php?controller=AdminSalesForceContactUs&token=" + token,
						dataType: "json",
						beforeSend: function () {
							$('.panel-heading').after('<br/><span class="loadSpanBulk"><span>Export in process ..</span><span class="wk_warning_load wk_loader1"></span></span><div class="progress  active progress-striped"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuemin="0" aria-valuemax="100"><span class="count">0%</span></div></div><div class="syncMsgBox"></div><br/>');
							$('.wk_loader1').css('background-image', 'url("' + psImgDir + '/loader.gif")');
							$('.syncMsgBox').css({
								'overflow-y': 'auto',
								'max-height': '150px',
								'resize': 'vertical'
							});
							$('#table-wk_salesforce_contact_us_mapping tbody').css('pointer-events', 'none');
						},
						data: {
							ajax: "1",
							action: "GetPrestashopContactusDetails",
						},
						success: function (prestashopContactusData) {
							// if (!$("div").hasClass('syncMsgBox')) {
							// 	$(".loadSpan").after("<div class='syncMsgBox'></div>");
							// }
							for (var i = 0; i < prestashopContactusData.length; i++) {
								item_id = prestashopContactusData[i];
								window.item_ids.push(item_id);
							}
							if ((window.item_ids).length) {
								addBulkPrestashopContactUsToSalesForceRequest(window.item_ids.length, window.item_ids.length, 1, 0);
							} else {
								$('.loadSpanBulk').remove();
								$('.progress').remove();
							}
						},
						complete: function () {}
					});

				}
			}
		}
	});

	$('.deleteLeadMapping').on('click', function () {
		prestaContactUsId = $(this).parent().parent().parent().parent().parent().parent().children(':first').next().text().trim();

		token = $(this).parent().parent().siblings('.contactusExportIndividual').children('.wkToken').text();

		if (token) {
			$.ajax({
				type: "POST",
				url: "index.php?controller=AdminSalesForceContactUs&token=" + token,
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "deleteMappingFromLead",
					prestaContactUsId: prestaContactUsId
				},
				success: function (result) {
					if (result == 'deleted') {
						location.reload();
						window.location.href = "index.php?controller=AdminSalesForceContactUs&conf=2&token=" + token + "#wk_salesforce_contactus_mapping";
					}
				}
			});
		}
	});
	$('input[name="wk_salesforce_contact_us_mappingBox[]"').on('click', validateBoxCount);
	$('.dropdown-menu').on('click', validateBoxCount);
});

function validateBoxCount() {
	let count = 0;
	if (this.checked) {
		count = 1;
	} else {
		mapBoxes = $('input[name="wk_salesforce_contact_us_mappingBox[]"');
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

function addBulkPrestashopContactUsToSalesForceRequest(goal, totalCount, limit, index) {
	var value = $('.progress-bar').find('.count');
	var msg;
	var response = false;
	if (window.item_ids.length > 0) {
		index += 1;
		createLeadData = window.item_ids[0];
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceContactUs&token=" + token,
			data: {
				ajax: "1",
				action: "BulkExportCreateLead",
				contactUsList: createLeadData,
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
								//.log(value);

								$('#mapError_' + value.id_message).attr('data-original-title', value.msg);
								$('#mapError_' + value.id_message).show();
								$('#mapError_' + value.id_message).parent().prev().prev().text(value.sf_lead_id);

								if (value.status == 'Success') {
									$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "'><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + contactUsIdMsg + "</b>" + value.id_message + "&nbsp;|&nbsp;<b>" + leadSalesforceIdMsg + "</b>" + value.sf_lead_id + "</div></div>");
									totalSuccess++;
									$('#mapError_' + value.id_message).css('color', 'green');
									$('#mapError_' + value.id_message).children().addClass('grid-toggler-icon-valid');
									$('#mapError_' + value.id_message).children().text('check');

								} else if (value.status == 'Failed') {
									$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + contactUsIdMsg + "</b>" + value.id_message + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
									$('#mapError_' + value.id_message).css('color', 'red');
									$('#mapError_' + value.id_message).children().addClass('grid-toggler-icon-not-valid');
									$('#mapError_' + value.id_message).children().text('clear');
									totalFail++;
								}
								totalContactUs++;
							});
						} else {
							$.each(obj.response, function (index, value) {
								$('#mapError_' + value.id_message).attr('data-original-title', 'Error in Synchronization.');
								$('#mapError_' + value.id_message).css('color', 'red');
								$('#mapError_' + value.id_message).children().addClass('grid-toggler-icon-not-valid');
								$('#mapError_' + value.id_message).children().text('clear');
								$('#mapError_' + value.id_message).show();
								$('#mapError_' + value.id_message).parent().prev().prev().text(value.sf_lead_id);
								$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + contactUsIdMsg + "</b>" + value.id_message + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
							});
						}
						window.item_ids.shift();
						if ((window.item_ids).length > 0)
							addBulkPrestashopContactUsToSalesForceRequest(goal, totalCount, limit, index);
						else {
							$('.loadSpanBulk').remove();
							$('.progress').remove();
							$('#loading').css({
								'opacity': 1
							});
							$('#loading').css({
								'pointer-events': 'auto'
							});
							$('#table-wk_salesforce_contact_us_mapping tbody').css({
								'pointer-events': 'auto'
							});
						}
					}
				} catch (err) {

				}

			},
			error: function (xhr) { // if error occured

			},
			complete: function (result) {
				$('.loadSpanBulk').hide();
			}
		});
	}
	return response;
}

function addPrestashopContactUsToSalesForceRequestBulk(contactUsList) {

	var msg;
	var response = false;
	var panelHead = $(".panel-heading");
	var i, j, temparray, chunk = 1;

	for (i = 0, j = contactUsList.length; i < j; i += chunk) {
		temparray = contactUsList.slice(i, i + chunk);

		/////
		$.ajax({
			type: "POST",
			url: "index.php?controller=AdminSalesForceContactUs&token=" + token,
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "createLead",
				contactUsList: temparray,
			},
			success: function (obj) {
				//.log('oneje '+obj);
				if (obj.status == 'Success') {

					$.each(obj.response, function (index, value) {

						$('#mapError_' + value.id_message).attr('data-original-title', value.msg);
						$('#mapError_' + value.id_message).show();
						$('#mapError_' + value.id_message).parent().prev().prev().text(value.sf_lead_id);

						if (value.status == 'Success') {
							$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "'><div class='wk_item_id'><span style='font-size:14px;'>&#9989;</span><b>" + contactUsIdMsg + "</b>" + value.id_message + "&nbsp;|&nbsp;<b>" + leadSalesforceIdMsg + "</b>" + value.sf_lead_id + "</div></div>");
							totalSuccess++;
							$('#mapError_' + value.id_message).css('color', 'green');
							$('#mapError_' + value.id_message).children().addClass('grid-toggler-icon-valid');
							$('#mapError_' + value.id_message).children().text('check');

						} else if (value.status == 'Failed') {
							$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + contactUsIdMsg + "</b>" + value.id_message + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
							$('#mapError_' + value.id_message).css('color', 'red');
							$('#mapError_' + value.id_message).children().addClass('grid-toggler-icon-not-valid');
							$('#mapError_' + value.id_message).children().text('clear');
							totalFail++;
						}
						totalContactUs++;
					});
				} else {
					$.each(obj.response, function (index, value) {
						$('#mapError_' + value.id_message).attr('data-original-title', 'Error in Synchronization.');
						$('#mapError_' + value.id_message).css('color', 'red');
						$('#mapError_' + value.id_message).children().addClass('grid-toggler-icon-not-valid');
						$('#mapError_' + value.id_message).children().text('clear');
						$('#mapError_' + value.id_message).show();
						$('#mapError_' + value.id_message).parent().prev().prev().text(value.sf_lead_id);
						$('div.syncMsgBox').append("<div id='wkSyncItem_" + index + "' ><div class='wk_item_id'><span style='font-size:14px;'>&#10060;</span>" + contactUsIdMsg + "</b>" + value.id_message + "&nbsp;|&nbsp;<b>" + msgText + "</b>" + value.msg);
					});
				}

			},
			complete: function (result) {
				$('.loadSpan').remove();
			}
		});
	}

	return response;
}