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
	<table id="visitor_ratings_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th>{lang s='Politness'}</th>
				<th>{lang s='Qualification'}</th>
				<th>{lang s='Date add'}</th>
				<th>{lang s='Internal'}</th>
				<th>{lang s='Name'}</th>
				<th>{lang s='Email'}</th>
				<th>{lang s='Company'}</th>
				<th>{lang s='Comment'}</th>
				<th>{lang s='Status'}</th>
			</tr>
			</thead>
			<tfoot>
			<tr>
				<th>{lang s='Politness'}</th>
				<th>{lang s='Qualification'}</th>
				<th>{lang s='Date add'}</th>
				<th>{lang s='Internal'}</th>
				<th>{lang s='Name'}</th>
				<th>{lang s='Email'}</th>
				<th>{lang s='Company'}</th>
				<th>{lang s='Comment'}</th>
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

	if (!$.fn.DataTable.isDataTable('#visitor_ratings_grid'))
	{
		var ratings_table = lcp_db_prefix + lcp_module_name + '_ratings';
		var visitor_ratings_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'visitorratings',
			ajax:
			{
				url: lcp_grid_path + 'visitorratings',
				type: 'POST',
			},
			table: "#visitor_ratings_grid",
			fields: [
			{
				label: lcp.l("Name:"),
				name: ratings_table + ".name",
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
		var visitor_ratings_editor_remove_button = {
			extend: "remove",
			editor: visitor_ratings_editor
		};
		var visitor_ratings_editor_view_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('View details'),
			action: function(e, dt, node, config)
			{
				if (visitor_ratings_datatable.api().row('.selected').length !== 0)
				{
					var id_rating = visitor_ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
					var data = {
						'id_rating': id_rating,
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'getRating',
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
						$("#ratings_politness").html(self.generateRatingStars(res.politness));
						$("#ratings_qualification").html(self.generateRatingStars(res.qualification));
						$("#ratings_date").html(res.date_add);
						$("#ratings_internal").html(res.internal);
						$("#ratings_sender_name").html(res.name);
						$("#ratings_sender_email").html(res.email);
						$("#ratings_sender_phone").html(res.phone);
						$("#ratings_sender_company").html(res.company);
						$("#ratings_comment").html(res.comment);
						if (!$("#dialog-form-ratings").hasClass("ui-dialog-content")) 
							lcp.initDialog('ratings');
						$("#dialog-form-ratings").dialog("open");
					});
				}
			}
		};
		var visitor_ratings_editor_mark_as_read_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('Mark as read'),
			action: function(e, dt, node, config)
			{
				if (visitor_ratings_datatable.api().row('.selected').length !== 0)
				{
					var id_rating = visitor_ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
					var data = {
						'id_rating': id_rating,
						'status': 'Read',
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'updateRating',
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
						visitor_ratings_datatable.api().ajax.reload();
					});
				}
			}
		};
		var visitor_ratings_editor_mark_as_unread_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('Mark as unread'),
			action: function(e, dt, node, config)
			{
				if (visitor_ratings_datatable.api().row('.selected').length !== 0)
				{
					var id_rating = visitor_ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
					var data = {
						'id_rating': id_rating,
						'status': 'Unread',
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'updateRating',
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
						visitor_ratings_datatable.api().ajax.reload();
					});
				}
			}
		};
		var visitor_ratings_editor_view_matching_chat_button = {
			extend: 'selectedSingle',
			//sButtonClass: 'marginLeft',
			text: lcp.l('View matching chat'),
			action: function(e, dt, node, config)
			{
				if (visitor_ratings_datatable.api().row('.selected').length !== 0)
				{
					var id_rating = visitor_ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
					var data = {
						'id_rating': id_rating,
						'id_visitor': id_visitor,
					};
					var params = {
						'load': 'getRating',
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
						var id_thread = res.id_thread;
						var data2 = {
							'id_thread': id_thread,
						};
						var params2 = {
							'load': 'getThread',
							'divs': null,
							'params':
							{
								'data': data2,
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
						self.ajaxController(params2, function(result2)
						{
							var res2 = JSON.parse(result2);
							$("#archive_message").html(res2.messages);

							if (!$("#dialog-form-archive").hasClass("ui-dialog-content")) 
								lcp.initDialog('archive');
							$("#dialog-form-archive").dialog("open");
						});
					});
				}
			}
		};
		var visitor_ratings_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_remove_button);
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_view_button);
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_mark_as_read_button);
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_mark_as_unread_button);
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_view_matching_chat_button);
		}
		else
		{
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_view_button);
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_mark_as_read_button);
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_mark_as_unread_button);
			visitor_ratings_editor_buttons.push(visitor_ratings_editor_view_matching_chat_button);
		}
		visitor_ratings_datatable = $('#visitor_ratings_grid').dataTable(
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
				url: lcp_grid_path + 'visitorratings',
				type: 'POST',
				"data":
				{
					"id_visitor": id_visitor,
				}
			},
			columns: [
			{
				data: ratings_table + ".politness",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					return self.generateRatingStars(data);
				}
			},
			{
				data: ratings_table + ".qualification",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					return self.generateRatingStars(data);
				}
			},
			{
				data: ratings_table + ".date_add",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: ratings_table + ".internal",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: ratings_table + ".name",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: ratings_table + ".email",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: ratings_table + ".company",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
					else return data;
				}
			},
			{
				data: ratings_table + ".comment",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data.substring(0, 20) + ' [...]</span>';
					else return data.substring(0, 20) + ' [...]';
				}
			},
			{
				data: ratings_table + ".status",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + lcp.l(data) + '</span>';
					else return lcp.l(data);
				}
			}, ],
			select: true,
			buttons: visitor_ratings_editor_buttons,
		});
	}











});
{/literal}
</script>	