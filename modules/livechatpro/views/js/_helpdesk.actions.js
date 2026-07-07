/*
* ProQuality (c) All rights reserved.
*
* DISCLAIMER
*
* Do not edit, modify or copy this file.
* If you wish to customize it, contact us at addons4prestashop@gmail.com.
*
* @author    Andrei Cimpean (ProQuality) <addons4prestashop@gmail.com>
* @copyright 2015-2019 ProQuality
* @license   Do not edit, modify or copy this file
*/

$(document).ready(function()
{
	$("#lcp_customer_helpdesk_a").click(function()
	{
		$( "#dialog-customer-helpdesk").dialog({
				autoOpen: false,
				modal: false,
				width: 1015,
			});

		var data = {

		};
		var params = {
			'load': 'getCustomerTickets',
			'divs': 
			{
				0: 'ajax_customer_helpdesk_details_div',
			},
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'ajax_customer_helpdesk_details_div',
				},
				'type': 1,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{

		}); // end ajax controller

		$("#dialog-customer-helpdesk").dialog("open");
	});



});