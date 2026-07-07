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
    <div class="form-group input_box">
    	{if $labelpos == 0}
    	<label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
        {/if}
        {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
            <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}{$formval['{/literal}{$name}{literal}']}{/if}</p>
        {else}
        {/literal}
    	<input {if isset($validate) && $validate == 'isPhoneNumber'}type="tel"{else}type="text"{/if} {if isset($validate) && $validate != ''}data-validate="{$validate}"{/if} class="form-control {if $required}is_required{/if}  {if isset($validate) && $validate != ''}gcfvalidate{/if} {$classatt} " id="{$idatt}" placeholder="{$placeholder}"  name="{$name}"  {if $required} required="required" {/if} value="{literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}{$formval['{/literal}{$name}{literal}']}{/if}{/literal}" />
        {if $description!=''}<p class="help-block">{$description}</p>{/if}
        {literal}
        {/if}
        {/literal}
    </div>
{else}
    <div class="form-group input_box">
        <div class="row">
            {if $labelpos == 1}
            <div class="col-xs-12 col-md-4">
        	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
            </div>  
            {/if}
            <div class="col-xs-12 col-md-8">
               {literal}
                    {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                    <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}{$formval['{/literal}{$name}{literal}']}{/if}</p>
                {else}
                {/literal}
        	    <input {if isset($validate) && $validate == 'isPhoneNumber'}type="tel"{else}type="text"{/if} {if isset($validate)  && $validate != ''}data-validate="{$validate}"{/if} class="form-control {if $required}is_required{/if} {if isset($validate) && $validate != ''}gcfvalidate{/if} {$classatt} " id="{$idatt}" placeholder="{$placeholder}"  name="{$name}"  {if $required} required="required" {/if} value="{literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}{$formval['{/literal}{$name}{literal}']}{/if}{/literal}" />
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