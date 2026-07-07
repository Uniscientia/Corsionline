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
<table border="0" width="100%" class="table">
    <thead>
        <th class="text-center"><b>{lang s='Position'}</b></th>
        <th class="text-center"><b>{lang s='Icon'}</b></th>
        <th class="text-left"><b>{lang s='Title'}</b></th>
        <th class="text-center"><b>{lang s='Type'}</b></th>
        <th class="text-center"><b>{lang s='Devices'}</b></th>
        <!-- <th class="text-center"><b>{lang s='Hooks'}</b></th> -->
		<th class="text-center"><b>{lang s='Show in product (ps1.7+)'}</b></th>
        <th class="text-center"><b>{lang s='Show in menu'}</b></th>
        <th class="text-center"><b>{lang s='Actions'}</b></th>
    </thead>
    <tbody id="menuitem_sortable">
    {if !empty($menuitems)}
    {foreach from=$menuitems key=key item=value}
    <tr style="height: 30px;" id="menu_items_tr_{$key}" data-menuitems-tr-id="{$value.id_menuitem}" data-menuitems-tr-position="{$value.position}">
        <td class="text-center move_handle" style="width: 100px;">{$value.position}</td>
        <td class="text-center" id="menu_item_icon_td_{$key}" style="height: 35px; width: 35px;">{$value.menu_item_button_icon_svg_code}<style>#menu_item_icon_td_{$key} svg path { fill: #{$value.menu_item_icon_color}; }</style></td>
        <td class="text-left">{if empty($value.menu_item_title->{$iso_code})}{$value.menu_item_title->en}{else}{$value.menu_item_title->{$iso_code}}{/if}</td>
        <td class="text-center">{$value.menu_item_action}</td>
        <td class="text-center">{if $value.menu_item_hide_on_mobile == 'Y'}<span class="icon-desktop fa fa-desktop fa-2x"></span>{else}<span class="icon-desktop fa fa-desktop fa-2x"></span>&nbsp;&nbsp;<span class="icon-mobile fa fa-mobile fa-3x"></span>{/if}</td>
        <!-- <td class="text-center">({$value.menu_item_hooks_count})</td> -->
        <td class="text-center" style="width: 100px; cursor: pointer;">{if $value.show_in_product == 'Y'}<span id="menu_item_show_in_product_y" data-id="{$value.id_menuitem}" class="lcp label yes">{lang s='Yes'}</span>{else}<span id="menu_item_show_in_product_n" data-id="{$value.id_menuitem}" class="lcp label no">{lang s='No'}</span>{/if}</td>
		<td class="text-center" style="width: 100px; cursor: pointer;">{if $value.show_in_menu == 'Y'}<span id="menu_item_show_in_menu_y" data-id="{$value.id_menuitem}" class="lcp label yes">{lang s='Yes'}</span>{else}<span id="menu_item_show_in_menu_n" data-id="{$value.id_menuitem}" class="lcp label no">{lang s='No'}</span>{/if}</td>
        <td class="text-center" style="width: 200px;">
            <a href="javascript:{}" name="edit_menu_item_{$key}" id="edit_menu_item_{$key}" data-id="{$value.id_menuitem}" class="lcp button" title="Edit"><span class="icon-pencit fa fa-pencil"></span></a>
            <a href="javascript:{}" name="delete_menu_item_{$key}" id="delete_menu_item_{$key}" data-id="{$value.id_menuitem}" class="lcp button" title="Delete"><span class="icon-trash fa fa-trash-o"></span></a>
        </td>
    </tr>
    {/foreach}
    </tbody>
    {else}
    <tr>
        <td class="text-center" colspan="8" style="height: 40px;">{lang s='There are no items defined!'}</td>
    </tr>
    {/if}
</table>

<script type="text/javascript">
{literal}
$(document).ready(function()
{


	$('#menuitem_sortable').sortable({
		helper: fixWidthHelper,
		handle: 'td:first',
		start: function(event, ui) {
            var start_pos = ui.item.index();
            ui.item.data('start_pos', start_pos);
        },
		stop: function(event, ui) {
			
			var moved_element_old_position = 0, 
				moved_element_new_position = 0,
				moved_element_id;

			moved_element_id = ui.item.data('menuitems-tr-id');
			moved_element_old_position = ui.item.data('start_pos');
			moved_element_new_position = ui.item.index();
					
			var params = {
				'load': 'changeMenuItemsPositions',
				'divs': {
					0: 'menu_items_list',
				},
				'params':
				{
					'data': {
						//'elements': data,
						'moved_element_id': moved_element_id,
						'moved_element_old_position': moved_element_old_position,
						'moved_element_new_position': moved_element_new_position,
					},
				},
				'preloader':
				{
					'divs':
					{
						0: 'show_menu_item_dialog_ajax_load_span',
					},
					'type': 2,
					'style': 3,
				}
			};

			//console.log(params.params.data);
			lcp.ajaxController(params, function(result)
			{

			});

    	}
	}).disableSelection();

	function fixWidthHelper(e, ui) 
	{
		ui.children().each(function() {
			$(this).width($(this).width());
		});
		return ui;
	}


    $('[id^="menu_item_show_in_product_y"], [id^="menu_item_show_in_product_n"]').on('click', function()
	{
        var show_in_product = $(this).attr('id').includes('y') ? 'N' : 'Y';
        var params = {
			'load': 'changeMenuItemShowInProduct',
			'divs': {
                0: 'menu_items_list',
            },
			'params':
			{
				'data': {
                    'id': $(this).data('id'),
					'show_in_product': show_in_product,
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'show_menu_item_dialog_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
				
		});

    });

    $('[id^="menu_item_show_in_menu_y"], [id^="menu_item_show_in_menu_n"]').on('click', function()
	{
        var show_in_menu = $(this).attr('id').includes('y') ? 'N' : 'Y';
        var params = {
			'load': 'changeMenuItemShowInMenu',
			'divs': {
                0: 'menu_items_list',
            },
			'params':
			{
				'data': {
                    'id': $(this).data('id'),
					'show_in_menu': show_in_menu,
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'show_menu_item_dialog_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
				
		});

    });




	$('[id^="edit_menu_item"]').on('click', function()
	{
        var data = {
            'id': $(this).data('id'),
        };

		var params = {
			'load': 'getMenuItem',
			'divs': null,
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'show_menu_item_dialog_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);

            lcp.showMenuItemDialog('edit', res);

		});
			
	});


    $('[id^="delete_menu_item"]').on('click', function()
	{
        var q = confirm(lcp.l("Are you sure you want to delete this entry?"));
			if (q == false)
				return;

		var params = {
			'load': 'deleteMenuItem',
			'divs': {
                0: 'menu_items_list',
            },
			'params':
			{
				'data': {
					'id': $(this).data('id'),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'show_prompt_message_dialog_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
				
		});
		
	});


});
{/literal}
</script>