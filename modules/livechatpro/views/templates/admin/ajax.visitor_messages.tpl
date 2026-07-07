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
var lcp_module_name = '{$module_name}',
	lcp_db_prefix = '{$db_prefix}',
	lcp_iso_code = '{$iso_code}',
	lcp_grid_path = '{$module_url}ajax.php?token={$ajax_token}&type=';
</script>
<div style="">
	<table id="visitor_messages_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th>{lang s='Date add'}</th>
				<th>{lang s='Name'}</th>
				<th>{lang s='Email'}</th>
				<th>{lang s='Phone'}</th>
				<th>{lang s='Department'}</th>
				<th>{lang s='Question'}</th>
				<th>{lang s='IP'}</th>
				<th>{lang s='Status'}</th>
			</tr>
			</thead>
			<tfoot>
			<tr>
				<th>{lang s='Date add'}</th>
				<th>{lang s='Name'}</th>
				<th>{lang s='Email'}</th>
				<th>{lang s='Phone'}</th>
				<th>{lang s='Department'}</th>
				<th>{lang s='Question'}</th>
				<th>{lang s='IP'}</th>
				<th>{lang s='Status'}</th>
			</tr>
			</tfoot>
		</table>
	</div>
	
	
<script type="text/javascript">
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

{literal}
$(document).ready(function()
{

	//FIXME: imi trebuie id_visitor sa il iau de aici...
	var id_visitor = '???';

	if (!$.fn.DataTable.isDataTable('#visitor_messages_grid'))
	{
		var messages_table = lcp_db_prefix + lcp_module_name + '_messages';
		var visitor_messages_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'visitormessages',
			ajax:
			{
				url: lcp_grid_path + 'visitormessages',
				type: 'POST',
			},
			table: "#visitor_messages_grid",
			fields: [
			{
				label: lcp.l("Name:"),
				name: messages_table + ".name",
			}, ],
			i18n: {
            create: {
                button: lcp.l("New"),
                title:  lcp.l("Create new entry"),
                submit: lcp.l("Create")
            },
            edit: {
                button: lcp.l("Edit"),
                title:  lcp.l("Edit entry"),
                submit: lcp.l("Update")
            },
            remove: {
                button: lcp.l("Delete"),
                title:  lcp.l("Delete"),
                submit: lcp.l("Delete"),
                confirm: {
                    _: lcp.l("Are you sure you want to delete")+" %d "+lcp.l("entries?"),
                    1: lcp.l("Are sure you want to delete this entry?")
                }
            },
            error: {
                system: lcp.l("An error has occured, please contact the system administrator")
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
		});
		var visitor_messages_editor_remove_button = {
			extend: "remove",
			editor: visitor_messages_editor
		};
		var visitor_messages_editor_reply_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('Reply'),
			action: function(e, dt, node, config)
			{
				if (visitor_messages_datatable.api().row('.selected').length !== 0)
				{
					var id_message = visitor_messages_datatable.api().row('.selected').data()[messages_table].id_message;
					var data = {
						'id_message': id_message,
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'replyToMessage',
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
					self.ajaxController(params, function(result)
					{
						var res = JSON.parse(result);
						lcp_messages_id = res.id_message;
						$("#messages_date").html(res.date_add);
						$("#messages_department").html(res.department_name);
						$("#messages_sender_name").html(res.name);
						$("#messages_sender_email").html(res.email);
						$("#messages_sender_phone").html(res.phone);
						$("#messages_sender_company").html(res.company);
						$("#messages_message").html(res.question);
						$("#messages_reply_tr").show();
						if (!$("#dialog-form-messages").hasClass("ui-dialog-content")) 
							lcp.initDialog('messages');
						$("#dialog-form-messages").dialog("open");
					});
				}
			}
		};
		var visitor_messages_editor_view_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('View details'),
			action: function(e, dt, node, config)
			{
				if (visitor_messages_datatable.api().row('.selected').length !== 0)
				{
					var id_message = visitor_messages_datatable.api().row('.selected').data()[messages_table].id_message;
					var data = {
						'id_message': id_message,
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'getMessage',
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
					self.ajaxController(params, function(result)
					{
						var res = JSON.parse(result);
						/*console.log(res); return;*/
						lcp_messages_id = res.id_message;
						$("#messages_date").html(res.date_add);
						$("#messages_department").html(res.department_name);
						$("#messages_sender_name").html(res.name);
						$("#messages_sender_email").html(res.email);
						$("#messages_sender_phone").html(res.phone);
						$("#messages_sender_company").html(res.company);
						$("#messages_message").html(res.question);
						if (!$("#dialog-form-messages").hasClass("ui-dialog-content")) 
							lcp.initDialog('messages');
						$("#dialog-form-messages").dialog("open");
					});
				}
			}
		};
		var visitor_messages_editor_mark_as_read_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('Mark as read'),
			action: function(e, dt, node, config)
			{
				if (visitor_messages_datatable.api().row('.selected').length !== 0)
				{
					var id_message = visitor_messages_datatable.api().row('.selected').data()[messages_table].id_message;
					//console.log(messages_datatable.api().row('.selected').data()); 
					var data = {
						'id_message': id_message,
						'status': 'Read',
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'updateMessage',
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
					self.ajaxController(params, function(result)
					{
						visitor_messages_datatable.api().ajax.reload();
					});
				}
			}
		};
		var visitor_messages_editor_mark_as_unread_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('Mark as unread'),
			action: function(e, dt, node, config)
			{
				if (visitor_messages_datatable.api().row('.selected').length !== 0)
				{
					var id_message = visitor_messages_datatable.api().row('.selected').data()[messages_table].id_message;
					var data = {
						'id_message': id_message,
						'status': 'Unread',
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'updateMessage',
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
					self.ajaxController(params, function(result)
					{
						visitor_messages_datatable.api().ajax.reload();
					});
				}
			}
		};
		var visitor_messages_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			visitor_messages_editor_buttons.push(visitor_messages_editor_remove_button);
			visitor_messages_editor_buttons.push(visitor_messages_editor_view_button);
			//visitor_messages_editor_buttons.push(visitor_messages_editor_reply_button);
			visitor_messages_editor_buttons.push(visitor_messages_editor_mark_as_read_button);
			visitor_messages_editor_buttons.push(visitor_messages_editor_mark_as_unread_button);
		}
		else
		{
			visitor_messages_editor_buttons.push(visitor_messages_editor_view_button);
			//visitor_messages_editor_buttons.push(visitor_messages_editor_reply_button);
			visitor_messages_editor_buttons.push(visitor_messages_editor_mark_as_read_button);
			visitor_messages_editor_buttons.push(visitor_messages_editor_mark_as_unread_button);
		}
		visitor_messages_datatable = $('#visitor_messages_grid').dataTable(
		{
			dom: "Bfrtip",
			//"processing": true,
			//"serverSide": true,
			"scrollX": true,
			"pageLength": 5,
			"autoWidth": false,
			"language": {
                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
            },
			ajax:
			{
				url: lcp_grid_path + 'visitormessages',
				type: 'POST',
				"data":
				{
					"id_visitor": id_visitor,
				}
			},
			columns: [
			{
				data: messages_table + ".date_add",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: messages_table + ".name",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: messages_table + ".email",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: messages_table + ".phone",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: messages_table + ".department",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: messages_table + ".question",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data.substring(0, 20) + ' [...]</span>';
					else return data.substring(0, 20) + ' [...]';
				}
			},
			{
				data: messages_table + ".ip",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: messages_table + ".status",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + lcp.l(data) + '</span>';
					else return lcp.l(data);
				}
			}, ],
			select: true,
			buttons: visitor_messages_editor_buttons,
		});
	}


});
{/literal}
</script>	