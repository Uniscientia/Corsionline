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
<!-- <input type="hidden" name="visitor_archive_id_visitor" id="visitor_archive_id_visitor" value=""> -->


<div style="">
	<table id="visitor_archive_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th>{lang s='Date add'}</th>
				<th>{lang s='ID Chat'}</th>
				<th>{lang s='Name'}</th>
				<th>{lang s='Internal'}</th>
				<th>{lang s='Department'}</th>
				<th>{lang s='Email'}</th>
				<th>{lang s='Phone'}</th>
				<th>{lang s='Company'}</th>
				<th>{lang s='Language'}</th>
				<th>{lang s='Country'}</th>
				<th>{lang s='IP'}</th>
				<th>{lang s='Host'}</th>
				<th>{lang s='Duration'}</th>
				<th>{lang s='Log entries'}</th>
			</tr>
		</thead>
		<tfoot>
		<tr>
			<th>{lang s='Date add'}</th>
			<th>{lang s='ID Chat'}</th>
			<th>{lang s='Name'}</th>
			<th>{lang s='Internal'}</th>
			<th>{lang s='Department'}</th>
			<th>{lang s='Email'}</th>
			<th>{lang s='Phone'}</th>
			<th>{lang s='Company'}</th>
			<th>{lang s='Language'}</th>
			<th>{lang s='Country'}</th>
			<th>{lang s='IP'}</th>
			<th>{lang s='Host'}</th>
			<th>{lang s='Duration'}</th>
			<th>{lang s='Log entries'}</th>
		</tr>
		</tfoot>
	</table>
</div>

<script type="text/javascript">
{literal}
$(document).ready(function()
{
	
	//FIXME: imi trebuie id_visitor sa il iau de aici...
	var id_visitor = '??????';


	if (!$.fn.DataTable.isDataTable('#visitor_archive_grid'))
	{
		var threads_table = lcp_db_prefix + lcp_module_name + '_threads';
		var departments_table = lcp_db_prefix + lcp_module_name + '_departments';
		var visitor_archive_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'visitorarchive',
			ajax:
			{
				url: lcp_grid_path + 'visitorarchive',
				type: 'POST',
			},
			table: "#visitor_archive_grid",
			fields: [
			{
				label: lcp.l("Name:"),
				name: threads_table + ".name",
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
		var visitor_archive_editor_view_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('View details'),
			action: function(e, dt, node, config)
			{
				if (visitor_archive_datatable.api().row('.selected').length !== 0)
				{
					var id_thread = visitor_archive_datatable.api().row('.selected').data()[threads_table].id_thread;
					var data = {
						'id_thread': id_thread,
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'getThread',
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
						$("#archive_message").html(res.messages);

						if (!$("#dialog-form-archive").hasClass("ui-dialog-content")) 
							lcp.initDialog('archive');

						$("#dialog-form-archive").dialog("open");
					});
				}
			}
		};
		var visitor_archive_editor_remove_button = {
			extend: "remove",
			editor: visitor_archive_editor
		};
		var visitor_archive_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			visitor_archive_editor_buttons.push(visitor_archive_editor_view_button);
			visitor_archive_editor_buttons.push(visitor_archive_editor_remove_button);
		}
		else
		{
			visitor_archive_editor_buttons.push(visitor_archive_editor_view_button);
		}
		visitor_archive_datatable = $('#visitor_archive_grid').dataTable(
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
				url: lcp_grid_path + 'visitorarchive',
				type: 'POST',
				"data":
				{
					"id_visitor": id_visitor,
				}
			},
			columns: [
			{
				data: threads_table + ".date_add",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".id_chat",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".name",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".internal",
				className: "dt-body-center"
			},
			{
				data: departments_table + ".name",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".email",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".phone",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".company",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".language",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".country",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".ip",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".host",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".duration",
				className: "dt-body-center"
			},
			{
				data: threads_table + ".log_entries",
				className: "dt-body-center"
			}, ],
			select: true,
			buttons: visitor_archive_editor_buttons,
		});
	}
	
	


});
{/literal}
</script>		