{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<script>
var lcp_avatars_datatable = JSON.parse('{$avatars_datatable_json}'),
	lcp_departments_datatable = JSON.parse('{$departments_datatable_json}');
</script>


<div id="tabs-staff-profiles" class="">
	<div class="row lcp panel-head border-bottom">
		{lang s='Staff profiles (this will automatically sync with employees, if you add/delete an employee the staff profile will be added/deleted also)'}
	</div>
	<br>
	
	<table id="staffprofiles_grid" class="lcp display compact radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th>{lang s='Active'}</th>
				<th>{lang s='Firstname'}</th>
				<th>{lang s='Lastname'}</th>
				<th>{lang s='Avatar'}</th>
				<th>{lang s='Departments'}</th>
				<th>{lang s='Welcome message'}</th>
				<th>{lang s='Signature'}</th>
			</tr>
		</thead>
		<tfoot>
		<tr>
			<th>{lang s='Active'}</th>
			<th>{lang s='Firstname'}</th>
			<th>{lang s='Lastname'}</th>
			<th>{lang s='Avatar'}</th>
			<th>{lang s='Departments'}</th>
			<th>{lang s='Welcome message'}</th>
			<th>{lang s='Signature'}</th>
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

	$("#tabs-staff-profiles-a").on('click', function()
	{
		try
		{
			var params = {
				'load': 'syncStaffProfiles',
				'divs': null,
			};
			lcp.ajaxController(params, function(result)
			{
				staffprofiles_datatable.api().ajax.reload();
			});
		}
		catch (e)
		{}
	});

		var lcp_languages_datatables = new Array; $.each(lcp_languages, function( key, value ) {lcp_languages_datatables[key] = {'label': value['iso_code'], 'value': value['iso_code']};});

		var staffprofiles_table = lcp_db_prefix + lcp_module_name + '_staffprofiles';
		var departments_table = lcp_db_prefix+lcp_module_name+'_departments';
		var employee_table = lcp_db_prefix + 'employee';
		var staffprofiles_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'staffprofiles',
			ajax:
			{
				url: lcp_grid_path + 'staffprofiles',
				type: 'POST',
			},
			table: "#staffprofiles_grid",
			fields: [
				{
					label: lcp.l('Active:'),
					name: staffprofiles_table + ".is_active",
					type: "select",
					options: [
					{
						label: lcp.l('Yes'),
						value: "Y"
					},
					{
						label: lcp.l('No'),
						value: "N"
					}, ]
				},
				{
					label: lcp.l("Avatar:"),
					name: staffprofiles_table + ".avatar",
					type: "select",
					options: lcp_avatars_datatable,
					fieldInfo: lcp.l("To add custom avatar image just copy it (.png format) in this location: PS_ROOT/modules/livechatpro/views/img/avatars/")
				},
				{
					label: lcp.l("Departments:"),
					name: staffprofiles_table + ".departments",
					type: "checkbox",
					options: lcp_departments_datatable,
					separator: ','
				},
				{
					label: lcp.l("Welcome message:"),
					name: staffprofiles_table + ".welcome_message",
				},
				{
					label: lcp.l("Signature:"),
					name: staffprofiles_table + ".signature",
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
		var staffprofiles_editor_create_button = {
			//extend: 'text',
			//class: 'marginLeft',
			text: lcp.l('Add (redirect to employees)'),
			action: function(e, dt, node, config)
			{
				window.open("index.php?controller=AdminEmployees&token=" + lcp_employees_token, '_blank');
			}
		};
		var staffprofiles_editor_edit_button = {
			extend: "edit",
			editor: staffprofiles_editor
		};
		var staffprofiles_editor_remove_button = {
			extend: 'selectedSingle',
			//class: 'marginLeft',
			text: lcp.l('Delete (redirect to employees)'),
			action: function(e, dt, node, config)
			{
				window.open("index.php?controller=AdminEmployees&token=" + lcp_employees_token, '_blank');
			}
		};
		var staffprofiles_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			staffprofiles_editor_buttons.push(staffprofiles_editor_create_button);
			staffprofiles_editor_buttons.push(staffprofiles_editor_edit_button);
			staffprofiles_editor_buttons.push(staffprofiles_editor_remove_button);
		}
		else
		{
			staffprofiles_editor_buttons.push(staffprofiles_editor_create_button);
		}
		staffprofiles_editor.on('open', function()
		{
			$('#DTE_Field_' + staffprofiles_table + '-avatar').trigger('change');
		});
		var staffprofiles_datatable = $('#staffprofiles_grid').dataTable(
		{
			dom: "Bfrtip",
			//"processing": true,
			//"serverSide": true,
			"pageLength": 50,
			"autoWidth": false,
			"language": {
                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
            },
			ajax:
			{
				url: lcp_grid_path + 'staffprofiles',
				type: 'POST',
			},
			columns: [
			{
				data: staffprofiles_table + ".is_active",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					return (data == 'Y') ? 'Yes' : 'No';
				}
			},
			{
				data: employee_table + ".firstname",
				className: "dt-body-center"
			},
			{
				data: employee_table + ".lastname",
				className: "dt-body-center"
			},
			{
				data: staffprofiles_table + ".avatar",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					//return '<a href="'+data+'">Download</a>';
					return '<img border="0" src="' + lcp_module_path + 'views/img/avatars/' + data + '" width="40" height="40">';
				}
			},
			{
				data: staffprofiles_table + ".departments",
				className: "dt-body-center",
			},
			{
				data: staffprofiles_table + ".welcome_message",
				className: "dt-body-center"
			},
			{
				data: staffprofiles_table + ".signature",
				className: "dt-body-center"
			},
			 ],
			select: true,
			buttons: staffprofiles_editor_buttons,
		});
		
		
		
		$(document).on('change', '#DTE_Field_' + staffprofiles_table + '-avatar', function(event)
		{
			if ($('#staffprofiles_avatar_img').length === 0) 
				$('div.DTE_Field_Name_' + staffprofiles_table + '\\.avatar > .DTE_Field_Input').append('<br><img id="staffprofiles_avatar_img" border="0" src="' + lcp_module_path + 'views/img/avatars/' + $(this).val() + '" width="40" height="40">');
			else 
				$('#staffprofiles_avatar_img').attr('src', lcp_module_path + 'views/img/avatars/' + $(this).val());
		});
		
		
		

		


});
{/literal}
</script>