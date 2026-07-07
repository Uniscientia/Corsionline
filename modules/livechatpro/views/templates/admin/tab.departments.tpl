{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-departments" class="">
	<div class="row lcp panel-head border-bottom">
		{lang s='Departments (Some actions like Add/Edit/Delete are available only for SuperAdmin user)'}
	</div>
	<br>
	<table id="departments_grid" class="lcp display compact radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th align="left">{lang s='Position'}</th>
				<th align="left">{lang s='Name'}</th>
				<th align="left">{lang s='Status'}</th>
			</tr>
		</thead>
		<tfoot>
		<tr>
			<th align="left">{lang s='Position'}</th>
			<th align="left">{lang s='Name'}</th>
			<th align="left">{lang s='Status'}</th>
		</tr>
		</tfoot>
	</table>
	<p class="help-block pull-left">{lang s='You can translate the datatables plugin by creating a language file with your ISO (ex: en.txt) code in the folder:'} {$module_path|escape:'quotes':'UTF-8'}libraries/datatables/translations/</p>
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

	$("#tabs-departments-a").on('click', function()
	{
		try
		{
			departments_datatable.api().ajax.reload();
		}
		catch (e)
		{}
	});

		var lcp_languages_datatables = new Array; $.each(lcp_languages, function( key, value ) {lcp_languages_datatables[key] = {'label': value['iso_code'], 'value': value['iso_code']};});

		var departments_table = lcp_db_prefix + lcp_module_name + '_departments';

		var departments_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'departments',
			ajax:
			{
				url: lcp_grid_path + 'departments',
				type: 'POST',
			},
			table: "#departments_grid",
			fields: [
			{
				label: lcp.l("Position:"),
				name: departments_table + ".position",
				type: "hidden",
			}, 
			{
				label: lcp.l('Name:'),
				name: departments_table + ".name",
			},
			{
				label: lcp.l('Status:'),
				name: departments_table + ".status",
				type: "select",
				options: [
				{
					label: lcp.l('Active'),
					value: "Active"
				},
				{
					label: lcp.l('Inactive'),
					value: "Inactive"
				}, ]
			}],
			i18n: {
            create: {
                button: lcp.l('New'),
                title:  lcp.l('Create new entry'),
                submit: lcp.l('Create')
            },
            edit: {
                button: lcp.l('Edit'),
                title:  lcp.l('Edit entry'),
                submit: lcp.l('Update')
            },
            remove: {
                button: lcp.l('Delete'),
                title:  lcp.l('Delete'),
                submit: lcp.l('Delete'),
                confirm: {
                    _: lcp.l('Are you sure you want to delete')+" %d "+lcp.l('entries?'),
                    1: lcp.l('Are sure you want to delete this entry?')
                }
            },
            error: {
                system: lcp.l('An error has occured, please contact the system administrator')
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
		});

		var departments_editor_create_button = {
			extend: "create",
			editor: departments_editor
		};
		var departments_editor_edit_button = {
			extend: "edit",
			editor: departments_editor
		};
		var departments_editor_remove_button = {
			extend: "remove",
			editor: departments_editor
		};
		var departments_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			departments_editor_buttons.push(departments_editor_create_button);
			departments_editor_buttons.push(departments_editor_edit_button);
			departments_editor_buttons.push(departments_editor_remove_button);
		}
		else
		{
			departments_editor_buttons.push(departments_editor_create_button);
		}
		var departments_datatable = $('#departments_grid').dataTable(
		{
			dom: 'Bfrtip',
			//"processing": true,
			//"serverSide": true,
			"pageLength": 50,
			"autoWidth": false,
			rowReorder: {
				dataSrc: departments_table + ".position",
				editor:  departments_editor
			},
			"language": {
                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
            },
			ajax:
			{
				url: lcp_grid_path + 'departments',
				type: 'POST',
			},
			columns: [
			{
				data: departments_table + ".position",
				className: "dt-body-center cursor-move",
				width: "100px",
			},
			{
				data: departments_table + ".name",
			},
			{
				data: departments_table + ".status",
			}, 
			],
			select: true,
			buttons: departments_editor_buttons,
		});
	

		departments_editor.on( 'preSubmit', function ( e, d, type ) {
			if ( type === 'create' ) 
				d.data[0][departments_table].position = departments_datatable.fnSettings().fnRecordsTotal();
		} );

		departments_editor.on( 'postRemove', function () {
            // After create or edit, a number of other rows might have been effected - so we need to reload the table, keeping the paging in the current position
			departments_datatable.api().ajax.reload();
        } );


});
{/literal}
</script>