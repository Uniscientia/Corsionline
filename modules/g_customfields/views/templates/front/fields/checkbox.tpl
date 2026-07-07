{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2015 GreenWeb Team
* @link	     http://www.globosoftware.net
* @license   please read license in file license.txt
*/
*}

{if $labelpos == 0 || $labelpos == 3}
    <div class="form-group checkbox_box">
    	{if $labelpos == 0}
    	<label for="{$idatt}" class="{if $required} required_label{/if}">{$label}</label>
        {/if}
        {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
            <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
        {else}
        {/literal}
        <div class="checkbox_item_wp">
            {if $value}
                <div class="row">
                {foreach $value as $key=>$_value}
                    <p  class="col-xs-12 {if isset($extra) && $extra > 0}col-md-{$extra|intval}{/if}"><input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}|in_array:$formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} id="checkbox_{$name}_{$key}" type="checkbox" name="{$name}[]" class="{$classatt}" value="{$_value}" /><label for="checkbox_{$name}_{$key}">{$_value}</label></p>
                {/foreach}
                </div>
            {/if}
        </div>
        {if $description!=''}<p class="help-block">{$description}</p>{/if}
        {literal}
            {/if}
        {/literal}
    </div>
{else}
    <div class="form-group checkbox_box">
        <div class="row">
            {if $labelpos == 1}
            <div class="col-xs-12 col-md-4">
        	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
            </div> 
            {/if}
            <div class="col-xs-12 col-md-8">
                {literal}
                    {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                    <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
                {else}
                {/literal}
                <div class="checkbox_item_wp">
                    {if $value}
                        {foreach $value as $key=>$_value}
                            <p class="col-xs-12 {if isset($extra) && $extra > 0}col-md-{$extra|intval}{/if}"><input autocomplete="off"  {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}|in_array:$formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  id="checkbox_{$name}_{$key}" type="checkbox" name="{$name}[]" class="{$classatt}" value="{$_value}" /><label for="checkbox_{$name}_{$key}">{$_value}</label></p>
                        {/foreach}
                    {/if}
                </div>
                {if $description!=''}<p class="help-block">{$description}</p>{/if}
                {literal}
                    {/if}
                {/literal}
            </div>
            {if $labelpos == 2}
            <div class="col-xs-12 col-md-4">
        	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
            </div> 
            {/if}
        </div>
    </div>
{/if}