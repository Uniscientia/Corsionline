{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}

<div id="tabs-predefined-messages" class="">
<div class="row lcp panel-head border-bottom">
		{lang s='Predefined messages'}
	</div>
	<br>
	<table id="predefinedmessages_grid" class="lcp display compact responsive nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th>{lang s='Position'}</th>
				<th>{lang s='Title'}</th>
				<th>{lang s='Message'}</th>
				<th>{lang s='Last update'}</th>
			</tr>
		</thead>
		<tfoot>
		<tr>
			<th>{lang s='Position'}</th>
			<th>{lang s='Title'}</th>
			<th>{lang s='Message'}</th>
			<th>{lang s='Last update'}</th>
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

	$("#tabs-predefined-messages-a").on('click', function()
	{
		try
		{
			predefinedmessages_datatable.api().ajax.reload();
		}
		catch (e)
		{}
	});

		var lcp_languages_datatables = new Array; $.each(lcp_languages, function( key, value ) {lcp_languages_datatables[key] = {'label': value['iso_code'], 'value': value['iso_code']};});

		var predefinedmessages_table = lcp_db_prefix + lcp_module_name + '_predefinedmessages';
		
		var predefinedmessages_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'predefinedmessages',
			ajax:
			{
				url: lcp_grid_path + 'predefinedmessages',
				type: 'POST',
			},
			table: "#predefinedmessages_grid",
			fields: [
			{
				label: lcp.l("Position:"),
				name: predefinedmessages_table + ".position",
				type: "hidden",
			}, 
			{
				label: lcp.l("Title:"),
				name: predefinedmessages_table + ".title",
			},
			{
				label: lcp.l("Message:"),
				name: predefinedmessages_table + ".message",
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
		var predefinedmessages_editor_create_button = {
			extend: "create",
			editor: predefinedmessages_editor
		};
		var predefinedmessages_editor_edit_button = {
			extend: "edit",
			editor: predefinedmessages_editor
		};
		var predefinedmessages_editor_remove_button = {
			extend: "remove",
			editor: predefinedmessages_editor
		};
		var predefinedmessages_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			predefinedmessages_editor_buttons.push(predefinedmessages_editor_create_button)
			predefinedmessages_editor_buttons.push(predefinedmessages_editor_edit_button)
			predefinedmessages_editor_buttons.push(predefinedmessages_editor_remove_button);
		}
		else
		{
			predefinedmessages_editor_buttons.push(predefinedmessages_editor_create_button);
		}
		var predefinedmessages_datatable = $('#predefinedmessages_grid').dataTable(
		{
			dom: "Bfrtip",
			//"processing": true,
			//"serverSide": true,
			"pageLength": 50,
			"autoWidth": false,
			rowReorder: {
				dataSrc: predefinedmessages_table + ".position",
				editor:  predefinedmessages_editor
			},
			"language": {
                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
            },
			ajax:
			{
				url: lcp_grid_path + 'predefinedmessages',
				type: 'POST',
			},
			columns: [
			{
				data: predefinedmessages_table + ".position",
				className: "dt-body-center cursor-move",
				width: "100px",
			},
			{
				data: predefinedmessages_table + ".title",
				//className: "dt-body-center"
			},
			{
				data: predefinedmessages_table + ".message",
				//className: "dt-body-center"
			},
			{
				data: predefinedmessages_table + ".last_update",
				className: "dt-body-center",
				width: "150px",
			}, 
			],
			select: true,
			buttons: predefinedmessages_editor_buttons,
		});

		predefinedmessages_editor.on( 'preSubmit', function ( e, d, type ) {
			if ( type === 'create' ) 
				d.data[0][predefinedmessages_table].position = predefinedmessages_datatable.fnSettings().fnRecordsTotal();
		} );

		predefinedmessages_editor.on( 'postRemove', function () {
            // After create or edit, a number of other rows might have been effected - so we need to reload the table, keeping the paging in the current position
			predefinedmessages_datatable.api().ajax.reload();
        } );




});
{/literal}
</script>