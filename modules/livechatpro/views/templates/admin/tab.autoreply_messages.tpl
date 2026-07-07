{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-autoreply-messages" class="">
<div class="row lcp panel-head border-bottom">
		{lang s='Autoreply messages'}
	</div>
	<br>

	
	<div class="form-group" id="">
		<label class="col-sm-3 control-label">{lang s='Enable autoreply messages:'}</label>
		<div class="col-sm-9">
			<span class="switch prestashop-switch fixed-width-lg">
	    		<input type="radio" name="autoreply_messages" id="autoreply_messages_y" value="Y">
	    		<label class="radioCheck" for="autoreply_messages_y">{lang s='Yes'}</label>
	    		<input type="radio" name="autoreply_messages" id="autoreply_messages_n" value="N">
	    		<label class="radioCheck" for="autoreply_messages_n">{lang s='No'}</label>
				<a class="slide-button btn"></a>
	    	</span>
	    </div>
	</div>
	
	<div class="form-group" id="">
		<label class="col-sm-3 control-label">{lang s='Only send autoreply messages when "force online" is enabled:'}</label>
		<div class="col-sm-9">
			<span class="switch prestashop-switch fixed-width-lg">
	    		<input type="radio" name="autoreply_only_on_force_online" id="autoreply_only_on_force_online_y" value="Y">
	    		<label class="radioCheck" for="autoreply_only_on_force_online_y">{lang s='Yes'}</label>
	    		<input type="radio" name="autoreply_only_on_force_online" id="autoreply_only_on_force_online_n" value="N">
	    		<label class="radioCheck" for="autoreply_only_on_force_online_n">{lang s='No'}</label>
				<a class="slide-button btn"></a>
	    	</span>
	    </div>
	</div>
	
	<hr>

		<div class="row">
		<div class="col-sm-6 col-sm-offset-3">
			<a href="javascript:{}" name="save_autoreply_settings" id="save_autoreply_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_autoreply_settings_ajax_load_span" style="margin: 0px 5px;"></span>
		</div>
		</div>
	<hr>



	<table id="autoreplymessages_grid" class="lcp display compact responsive nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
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
	

 	$("#save_autoreply_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'autoreply_messages': $('input[name=autoreply_messages]:checked').val(),
					'autoreply_only_on_force_online': $('input[name=autoreply_only_on_force_online]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_autoreply_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
				alert(lcp.l('The settings save was successful!'));
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});
	
	
		var lcp_languages_datatables = new Array; $.each(lcp_languages, function( key, value ) {lcp_languages_datatables[key] = {'label': value['iso_code'], 'value': value['iso_code']};});
	
		var autoreplymessages_table = lcp_db_prefix + lcp_module_name + '_autoreplymessages';
		var autoreplymessages_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'autoreplymessages',
			ajax:
			{
				url: lcp_grid_path + 'autoreplymessages',
				type: 'POST',
			},
			table: "#autoreplymessages_grid",
			fields: [
			{
				label: lcp.l("Position:"),
				name: autoreplymessages_table + ".position",
				type: "hidden",
			}, 
			{
				label: lcp.l("Title:"),
				name: autoreplymessages_table + ".title",
			},
			{
				label: lcp.l("Message:"),
				name: autoreplymessages_table + ".message",
			}, 
			],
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
		var autoreplymessages_editor_create_button = {
			extend: "create",
			editor: autoreplymessages_editor
		};
		var autoreplymessages_editor_edit_button = {
			extend: "edit",
			editor: autoreplymessages_editor
		};
		var autoreplymessages_editor_remove_button = {
			extend: "remove",
			editor: autoreplymessages_editor
		};
		var autoreplymessages_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			autoreplymessages_editor_buttons.push(autoreplymessages_editor_create_button)
			autoreplymessages_editor_buttons.push(autoreplymessages_editor_edit_button)
			autoreplymessages_editor_buttons.push(autoreplymessages_editor_remove_button);
		}
		else
		{
			autoreplymessages_editor_buttons.push(autoreplymessages_editor_create_button);
		}


		var autoreplymessages_datatable = $('#autoreplymessages_grid').dataTable(
		{
			dom: "Bfrtip",
			//"processing": true,
			//"serverSide": true,
			"pageLength": 50,
			"autoWidth": false,
			rowReorder: {
				dataSrc: autoreplymessages_table + ".position",
				editor:  autoreplymessages_editor
			},
			"language": {
                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
            },
			ajax:
			{
				url: lcp_grid_path + 'autoreplymessages',
				type: 'POST',
			},
			columns: [
			{
				data: autoreplymessages_table + ".position",
				className: "dt-body-center cursor-move",
				width: "100px" 
			},
			{
				data: autoreplymessages_table + ".title",
				//className: "dt-body-center"
			},
			{
				data: autoreplymessages_table + ".message",
				//className: "dt-body-center"
			},
			{
				data: autoreplymessages_table + ".last_update",
				//className: "dt-body-center",
				width: "150px",
			}, ],
			select: true,
			buttons: autoreplymessages_editor_buttons,
		});


		autoreplymessages_editor.on( 'preSubmit', function ( e, d, type ) 
		{
			if ( type == 'create' ) 
				d.data[0][autoreplymessages_table].position = autoreplymessages_datatable.fnSettings().fnRecordsTotal();
		} );

		autoreplymessages_editor.on( 'postRemove', function () {
            // After create or edit, a number of other rows might have been effected - so we need to reload the table, keeping the paging in the current position
			autoreplymessages_datatable.api().ajax.reload();
        } );



});
{/literal}
</script>
