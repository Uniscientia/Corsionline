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
    <div class="form-group rating_box">
    	{if $labelpos == 0}
    	<label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
        {/if}
        {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
            <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
        {else}
        {/literal}
    	<div class="rating_box_content">
            <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"1"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  type="radio" class="grating" id="{$name}star1" name="{$name}" value="1" /><label class="{$name}star1 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"1"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}" for="{$name}star1" title="{l s='1 Star' mod='g_customfields'}"></label>
            <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"2"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  type="radio" class="grating" id="{$name}star2" name="{$name}" value="2" /><label class="{$name}star2 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"2"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star2" title="{l s='2 Star' mod='g_customfields'}"></label>
            <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"3"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} type="radio" class="grating" id="{$name}star3" name="{$name}" value="3" /><label class="{$name}star3 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"3"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star3" title="{l s='3 Star' mod='g_customfields'}"></label>
            <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"4"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} type="radio" class="grating" id="{$name}star4" name="{$name}" value="4" /><label class="{$name}star4 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"4"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star4" title="{l s='4 Star' mod='g_customfields'}"></label>
            <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"5"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} type="radio" class="grating" id="{$name}star5" name="{$name}" value="5" /><label class="{$name}star5 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"5"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star5" title="{l s='5 Star' mod='g_customfields'}"></label>
        </div>
        {if $description!=''}<p class="help-block">{$description}</p>{/if}
        {literal}
        {/if}
        {/literal}
     </div>
{else}
    <div class="form-group rating_box">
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
                <div class="rating_box_content">
                    <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"1"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  type="radio" class="grating" id="{$name}star1" name="{$name}" value="1" /><label class="{$name}star1 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"1"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}" for="{$name}star1" title="{l s='1 Star' mod='g_customfields'}"></label>
                    <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"2"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  type="radio" class="grating" id="{$name}star2" name="{$name}" value="2" /><label class="{$name}star2 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"2"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star2" title="{l s='2 Star' mod='g_customfields'}"></label>
                    <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"3"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} type="radio" class="grating" id="{$name}star3" name="{$name}" value="3" /><label class="{$name}star3 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"3"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star3" title="{l s='3 Star' mod='g_customfields'}"></label>
                    <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"4"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} type="radio" class="grating" id="{$name}star4" name="{$name}" value="4" /><label class="{$name}star4 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"4"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star4" title="{l s='4 Star' mod='g_customfields'}"></label>
                    <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"5"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} type="radio" class="grating" id="{$name}star5" name="{$name}" value="5" /><label class="{$name}star5 starlabel {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"5"{literal} <= $formval['{/literal}{$name}{literal}']} active {/if}{/literal}"  for="{$name}star5" title="{l s='5 Star' mod='g_customfields'}"></label>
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