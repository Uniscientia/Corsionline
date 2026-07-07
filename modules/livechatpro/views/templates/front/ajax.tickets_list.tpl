{*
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
*}
{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<script>
var lcp_ps_version = '{$ps_version}',
	lcp_module_name = '{$module_name}',
	lcp_module_path = '{$module_path}',
	lcp_module_url = '{$module_url}',
	lcp_ajax_token = '{$ajax_token}',
	lcp_db_prefix = '{$db_prefix}',
	lcp_grid_path = '{$module_url}ajax.php?token={$ajax_token}&type=',
	lcp_id_customer = '{$id_customer}';
</script>

{if $ps_version == '1.7'}
	<a class="col-lg-4 col-md-6 col-sm-6 col-xs-12" onclick="showCustomerHelpdeskDialog(this)" id="lcp_customer_helpdesk_a" href="javascript:{}"><span class="link-item"> <i class="material-icons">help</i>Helpdesk</span></a>
{else}
<li>
	<a onclick="showCustomerHelpdeskDialog(this)"  id="lcp_customer_helpdesk_a" title="Helpdesk" href="javascript:{}"><i class="icon-ticket fa fa-ticket"></i><span>Helpdesk</span></a>
</li>
{/if}

<div id="dialog-customer-helpdesk" title="Helpdesk" style="display: none">
		<table id="tickets_grid" class="lcp display compact responsive nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th>{lang s='Date add'}</th>
				<th>{lang s='Department'}</th>
				<th>{lang s='Subject'}</th>
				<th>{lang s='Staff'}</th>
				<th>{lang s='Client'}</th>
				<th>{lang s='Last reply'}</th>
				<th>{lang s='Priority'}</th>
				<th>{lang s='Status'}</th>
			</tr>
			</thead>
			<tfoot>
			<tr>
				<th>{lang s='Date add'}</th>
				<th>{lang s='Department'}</th>
				<th>{lang s='Subject'}</th>
				<th>{lang s='Staff'}</th>
				<th>{lang s='Client'}</th>
				<th>{lang s='Last reply'}</th>
				<th>{lang s='Priority'}</th>
				<th>{lang s='Status'}</th>
			</tr>
			</tfoot>
		</table>
</div>


<div id="dialog-form-ticket-details" title="{lang s='View ticket details'}" style="display:none">
	<div id="ajax_ticket_details_div">
		{include file="$module_templates_front_dir/ajax.ticket_details.tpl"}
	</div>
</div>


<style>
.ui-front {
	z-index: 9998 !important;
}
</style>

<script type="text/javascript">
{literal}

function showCustomerHelpdeskDialog(_this)
{
	$("#dialog-customer-helpdesk").dialog("open");
}

$(document).ready(function()
{

var window_width = $(window).width();
var dialog_width = window_width * 0.8;

$( "#dialog-customer-helpdesk, #dialog-form-ticket-details").dialog({
	autoOpen: false,
	modal: false,
	width: dialog_width,
});


if (!$.fn.DataTable.isDataTable('#tickets_grid'))
{
	var tickets_table = lcp_db_prefix + lcp_module_name + '_tickets';
	var staffprofiles_table = lcp_db_prefix + lcp_module_name + '_staffprofiles';
	var employee_table = lcp_db_prefix + 'employee';
	var customer_table = lcp_db_prefix + 'customer';
	var departments_table = lcp_db_prefix + lcp_module_name + '_departments';

	var tickets_editor = new $.fn.dataTable.Editor(
	{
		//ajax: lcp_grid_path + 'customertickets',
		ajax:
		{
			url: lcp_grid_path + 'customertickets',
			type: 'POST',
			"data":
			{
				"id_customer": lcp_id_customer,
			}
		},
		table: "#tickets_grid",
		fields: [
		/*{
			label: lcp.l("Department:"),
			name: tickets_table + ".id_department",
			type: "select",
		},*/ 
		{
			label: lcp.l("Status:"),
			name: tickets_table + ".status",
			type: "select",
			options: [
			{
				label: lcp.l("Open"),
				value: "Open"
			},
			{
				label: lcp.l("Answered"),
				value: "Answered"
			}, 
			{
				label: lcp.l("Customer-Reply"),
				value: "Customer-Reply"
			}, 
			{
				label: lcp.l("In-Progress"),
				value: "In-Progress"
			}, 
			{
				label: lcp.l("Closed"),
				value: "Closed"
			}, 
			]
		}, 
		{
			label: lcp.l("Priority:"),
			name: tickets_table + ".priority",
			type: "select",
			options: [
			{
				label: lcp.l("Low"),
				value: "Low"
			},
			{
				label: lcp.l("Medium"),
				value: "Medium"
			}, 
			{
				label: lcp.l("High"),
				value: "High"
			}, 
			]
		}, 
		{
			label: lcp.l("Client:"),
			name: tickets_table + ".id_customer",
			default : lcp_id_customer,
			type: "hidden",
		}, 
		{
			label: lcp.l("Subject:"),
			name: tickets_table + ".subject",
		}, 
		{
			label: lcp.l("Message:"),
			name: 'message',
			type:  "textarea",
		},
		{
			name: 'reply_from',
			default: 'Customer',
			type: "hidden",
		},
		]
	});

	var tickets_editor_create_button = {
		extend: "create",
		editor: tickets_editor
	};
	var tickets_editor_remove_button = {
		extend: "remove",
		editor: tickets_editor
	};
	var tickets_editor_view_button = {
		extend: 'selectedSingle',
		//sButtonClass: 'marginLeft',
		text: lcp.l('View details'),
		action: function(e, dt, node, config)
		{
			if (tickets_datatable.api().row('.selected').length !== 0)
			{
				var id_ticket = tickets_datatable.api().row('.selected').data()[tickets_table].id_ticket;
				var data = {
					'from' : 'Customer',
					'id_ticket': id_ticket,
				};
				var params = {
					'load': 'getTicket',
					'divs': 
					{
						0: 'ajax_ticket_details_div',
					},
					'params':
					{
						'data': data,
					},
					'preloader':
					{
						'divs':
						{
							0: 'statistics_ajax_load_span',
						},
						'type': 2,
						'style': 3,
					}
				};
				lcp.ajaxController(params, function(result)
				{
					$("#dialog-form-ticket-details").dialog("open");
				});
			}
		}
	};
	var tickets_editor_close_ticket_button = {
		extend: 'selectedSingle',
		//sButtonClass: 'marginLeft',
		text: lcp.l('Close ticket'),
		action: function(e, dt, node, config)
		{
			if (tickets_datatable.api().row('.selected').length !== 0)
			{
				var id_ticket = tickets_datatable.api().row('.selected').data()[tickets_table].id_ticket;
				//console.log(tickets_datatable.api().row('.selected').data()); 
				var data = {
					'id_ticket': id_ticket,
					'status': 'Closed',
				};
				var params = {
					'load': 'updateTicket',
					'divs': null,
					'params':
					{
						'data': data,
					},
					'preloader':
					{
						'divs':
						{
							0: 'statistics_ajax_load_span',
						},
						'type': 2,
						'style': 3,
					}
				};
				lcp.ajaxController(params, function(result)
				{
					tickets_datatable.api().ajax.reload();
				});
			}
		}
	};
	var tickets_editor_buttons = [];
	
	tickets_editor_buttons.push(tickets_editor_create_button);
	tickets_editor_buttons.push(tickets_editor_remove_button);
	tickets_editor_buttons.push(tickets_editor_view_button);
	tickets_editor_buttons.push(tickets_editor_close_ticket_button);

	tickets_datatable = $('#tickets_grid').dataTable(
	{
		dom: "Bfrtip",
		//"processing": true,
		//"serverSide": true,
		//"scrollX": true,
		"pageLength": 10,
		"autoWidth": false,
		ajax:
		{
			url: lcp_grid_path + 'customertickets',
			type: 'POST',
			data: {
				'loaded_from': 'front',
				"id_customer": lcp_id_customer,
			}
		},
		columns: [
		{
			data: tickets_table + ".date_add",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
				else return data;
			}
		},
		{
			data: departments_table + ".name",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
				else return data;
			}
		},
		{
			data: tickets_table + ".subject",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data.substring(0, 20) + ' [...]</span>';
				else return data.substring(0, 20) + ' [...]';
			}
		},
		{
			data: employee_table + ".firstname",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[employee_table].id_employee !== null)
				{
					if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + '#' + row[employee_table].id_employee + ' - ' + row[employee_table].firstname + ' ' + row[employee_table].lastname + '</span>';
					else return '#' + row[employee_table].id_employee + ' - ' + row[employee_table].firstname + ' ' + row[employee_table].lastname;
				}
				else 
					return '';
			}
		},
		{
			data: customer_table + ".firstname",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + '#' + row[customer_table].id_customer + ' - ' + row[customer_table].firstname + ' ' + row[customer_table].lastname + '</span>';
				else return '#' + row[customer_table].id_customer + ' - ' + row[customer_table].firstname + ' ' + row[customer_table].lastname;
			}
		},
		{
			data: tickets_table + ".last_update",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
				else return data;
			}
		},
		{
			data: tickets_table + ".priority",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
				else return data;
			}
		},
		{
			data: tickets_table + ".status",
			className: "dt-body-center",
			render: function(data, type, row, meta)
			{
				if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + lcp.l(data) + '</span>';
				else return lcp.l(data);
			}
		}, ],
		select: true,
		buttons: tickets_editor_buttons,
	});
					
}
else
{
	lcp.preload({0: 'tickets_ajax_load_span'}, 'on', 3);
	tickets_datatable.api().ajax.reload(function(json)
	{
		lcp.preload({0: 'tickets_ajax_load_span'}, 'off', 3); //$('#myInput').val( json.lastInput );
	});
}


});

{/literal}
</script>