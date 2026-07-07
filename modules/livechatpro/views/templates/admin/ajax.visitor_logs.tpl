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
<div style="height:310px; overflow-y: scroll; overflow-x: hidden;">
	<table id="visitor_logs_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th>{lang s='Date add'}</th>
				<th align="left">{lang s='Message'}</th>
			</tr>
			</thead>
			<tfoot>
			<tr>
				<th>{lang s='Date add'}</th>
				<th align="left">{lang s='Message'}</th>
			</tr>
			</tfoot>
		</table>
	</div>
	
	
<script type="text/javascript">
{literal}
$(document).ready(function()
{
	//FIXME: imi trebuie id_visitor sa il iau de aici...
	var id_visitor = '???';

	if (!$.fn.DataTable.isDataTable('#visitor_logs_grid'))
	{
		var logs_table = lcp_db_prefix + lcp_module_name + '_logs';
		var visitor_logs_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'visitorlogs',
			ajax:
			{
				url: lcp_grid_path + 'visitorlogs',
				type: 'POST',
			},
			table: "#visitor_logs_grid",
			fields: [
			{
				label: lcp.l("Name:"),
				name: logs_table + ".name",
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
		var visitor_logs_editor_create_button = {};
		var visitor_logs_editor_edit_button = {};
		var visitor_logs_editor_remove_button = {
			extend: "remove",
			editor: visitor_logs_editor
		};
		var visitor_logs_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			visitor_logs_editor_buttons.push(visitor_logs_editor_remove_button);
		}
		else
		{
			visitor_logs_editor_buttons = [];
		}
		visitor_logs_datatable = $('#visitor_logs_grid').dataTable(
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
				url: lcp_grid_path + 'visitorlogs',
				type: 'POST',
				"data":
				{
					"id_visitor": id_visitor,
				}
			},
			columns: [
			{
				data: logs_table + ".date_add",
				className: "dt-body-center",
			},
			{
				data: logs_table + ".message"
			}, ],
			select: true,
			buttons: visitor_logs_editor_buttons,
		});
	}



});
{/literal}
</script>	