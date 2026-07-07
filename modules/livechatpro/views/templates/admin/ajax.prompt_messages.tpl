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
        <th class="text-left"><b>{lang s='Message'}</b></th>
        <th class="text-center"><b>{lang s='Enabled'}</b></th>
        <th class="text-center"><b>{lang s='Actions'}</b></th>
    </thead>
    <tbody id="prompt_messages_sortable">
    {if !empty($promptmessages)}
    {foreach from=$promptmessages key=key item=value}
    <tr style="height: 30px;" id="prompt_messages_tr_{$key}" data-promptmessages-tr-id="{$value.id_promptmessage}" data-promptmessages-tr-position="{$value.position}">
        <td class="text-center move_handle" style="width: 100px;">{$value.position}</td>
        <td class="text-left">{if empty($value.message->{$iso_code})}{$value.message->en}{else}{$value.message->{$iso_code}}{/if}</td>
        <td class="text-center" style="width: 100px; cursor: pointer;">{if $value.enabled == 'Y'}<span id="prompt_message_enabled_y" data-id="{$value.id_promptmessage}" class="lcp label yes">{lang s='Yes'}</span>{else}<span id="prompt_message_enabled_n" data-id="{$value.id_promptmessage}" class="lcp label no">{lang s='No'}</span>{/if}</td>
        <td class="text-center" style="width: 200px;">
            <a href="javascript:{}" name="edit_prompt_message_{$key}" id="edit_prompt_message_{$key}" data-id="{$value.id_promptmessage}" class="lcp button" title="Edit"><span class="icon-pencit fa fa-pencil"></span></a>
            <a href="javascript:{}" name="delete_prompt_message_{$key}" id="delete_prompt_message_{$key}" data-id="{$value.id_promptmessage}" class="lcp button" title="Delete"><span class="icon-trash fa fa-trash-o"></span></a>
        </td>
    </tr>
    {/foreach}
    </tbody>
    {else}
    <tr>
        <td class="text-center" colspan="4" style="height: 40px;">{lang s='There are no prompt messages!'}</td>
    </tr>
    {/if}
</table>

<script type="text/javascript">
{literal}
$(document).ready(function()
{


	$('#prompt_messages_sortable').sortable({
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

			moved_element_id = ui.item.data('promptmessages-tr-id');
			moved_element_old_position = ui.item.data('start_pos');
			moved_element_new_position = ui.item.index();
					
			var params = {
				'load': 'changePromptMessagesPositions',
				'divs': {
					0: 'prompt_messages_list',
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
						0: 'show_prompt_message_dialog_ajax_load_span',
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


    $('[id^="prompt_message_enabled_y"], [id^="prompt_message_enabled_n"]').on('click', function()
	{
        var enabled = $(this).attr('id').includes('y') ? 'N' : 'Y';
        var params = {
			'load': 'changePromptMessageStatus',
			'divs': {
                0: 'prompt_messages_list',
            },
			'params':
			{
				'data': {
                    'id': $(this).data('id'),
					'enabled': enabled,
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



	$('[id^="edit_prompt_message"]').on('click', function()
	{
        $('#prompt_message_dialog_action').val('edit');
        $('#prompt_message_dialog_edit_id').val($(this).data('id'));
		var params = {
			'load': 'getPromptMessage',
			'divs': null,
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
			var res = JSON.parse(result);

			$('input[id^="pm"]').each(function()
			{
				iso_code = $(this).attr('id').split('_')[1];
				$('#pm_'+iso_code).val(res.message[iso_code]);
			});

			$( "#dialog-add-edit-prompt-message" ).dialog("open");	
		});
		
	
	});

    $('[id^="delete_prompt_message"]').on('click', function()
	{
        var q = confirm(lcp.l("Are you sure you want to delete this entry?"));
			if (q == false)
				return;

		var params = {
			'load': 'deletePromptMessage',
			'divs': {
                0: 'prompt_messages_list',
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