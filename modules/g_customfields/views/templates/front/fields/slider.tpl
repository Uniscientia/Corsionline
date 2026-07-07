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
    <div class="form-group slider_box">
        {if $labelpos == 0}
    	<label for="{$idatt}" {if $required} class="required_label"{/if}>{$label} : 
            <span id="{$idatt}-value">
                {literal}
                {if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}
                {/literal}
                    {if isset($multi) && $multi}
                    {literal}
                        {if isset($formval['{/literal}{$name}{literal}'][0]) && isset($formval['{/literal}{$name}{literal}'][1])} 
                            {$formval['{/literal}{$name}{literal}'][0]}-{$formval['{/literal}{$name}{literal}'][1]}
                        {/if}
                    {/literal}
                    {else}
                        {literal}
                            {$formval['{/literal}{$name}{literal}']}
                        {/literal}
                    {/if}
                    {literal}
                {else}
                    {/literal}
                    {if isset($multi) && $multi}
                        {$extra.3}-{$extra.4}
                    {else}
                        {$extra.3}
                    {/if}
                {literal}
                {/if}
                {/literal}
            </span>
        </label>
        {/if}
        {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
            <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
        {else}
        {/literal}
    	<input type="hidden" data-range="{$extra.2}"   data-min="{$extra.0}" data-max="{$extra.1}" 
        
        {if isset($multi) && $multi} 
            {literal}
            {if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && isset($formval['{/literal}{$name}{literal}'][0]) && isset($formval['{/literal}{$name}{literal}'][1])}
                data-valmin="{$formval['{/literal}{$name}{literal}'][0]}" data-valmax="{$formval['{/literal}{$name}{literal}'][1]}" 
            {else}{/literal}
                data-valmin="{$extra.3}" data-valmax="{$extra.4}" 
                {literal}
            {/if}
            {/literal}
        {/if} 
        {if isset($multi) && $multi} 
            value="{literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && isset($formval['{/literal}{$name}{literal}'][0]) && isset($formval['{/literal}{$name}{literal}'][1])}{$formval['{/literal}{$name}{literal}'][0]}-{$formval['{/literal}{$name}{literal}'][1]}{else}{/literal}{$extra.3}-{$extra.4}{literal}{/if}{/literal}" 
        {else}
            value="{literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}{$formval['{/literal}{$name}{literal}']}{else}{/literal}{$extra.3}{literal}{/if}{/literal}"
        {/if}
        class="form-control {$classatt} " id="{$idatt}" placeholder="{$placeholder}"  name="{$name}"  {if $required} required="required" {/if} />
        <div id="{$idatt}-range-min" data-id="{$idatt}" class="{if isset($multi) && $multi}slider-range-multi{else}slider-range{/if}"></div>
        <div class="slider_max_min_box">
            <span class="slider_min_box">{$extra.0}</span>
            <span class="slider_max_box">{$extra.1}</span>
        </div>
        {if $description!=''}<p class="help-block">{$description}</p>{/if}
        {literal}
        {/if}
        {/literal}
    </div>
{else}
    <div class="form-group slider_box">
        <div class="row">
            {if $labelpos == 2}
            <div class="col-xs-12 col-md-4">
        	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label} : 
                    <span id="{$idatt}-value">
                    {literal}
                    {if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}
                    {/literal}
                        {if isset($multi) && $multi}
                        {literal}
                            {if isset($formval['{/literal}{$name}{literal}'][0]) && isset($formval['{/literal}{$name}{literal}'][1])} 
                                {$formval['{/literal}{$name}{literal}'][0]}-{$formval['{/literal}{$name}{literal}'][1]}
                            {/if}
                        {/literal}
                        {else}
                            {literal}
                                {$formval['{/literal}{$name}{literal}']}
                            {/literal}
                        {/if}
                        {literal}
                    {else}
                        {/literal}
                        {if isset($multi) && $multi}
                            {$extra.3}-{$extra.4}
                        {else}
                            {$extra.3}
                        {/if}
                    {literal}
                    {/if}
                    {/literal}
                </span>
                </label>
            </div>  
            {/if}
            <div class="col-xs-12 col-md-8">
                {literal}
                    {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                    <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
                {else}
                {/literal}
        	   <input type="hidden" data-range="{$extra.2}"   data-min="{$extra.0}" data-max="{$extra.1}" 
        
                {if isset($multi) && $multi} 
                    {literal}
                    {if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && isset($formval['{/literal}{$name}{literal}'][0]) && isset($formval['{/literal}{$name}{literal}'])[1]}
                        data-valmin="{$formval['{/literal}{$name}{literal}'][0]}" data-valmax="{$formval['{/literal}{$name}{literal}'][1]}" 
                    {else}{/literal}
                        data-valmin="{$extra.3}" data-valmax="{$extra.4}" 
                        {literal}
                    {/if}
                    {/literal}
                {/if} 
                {if isset($multi) && $multi} 
                    value="{literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && isset($formval['{/literal}{$name}{literal}'][0]) && isset($formval['{/literal}{$name}{literal}'][1])}{$formval['{/literal}{$name}{literal}'][0]}-{$formval['{/literal}{$name}{literal}'][1]}{else}{/literal}{$extra.3}-{$extra.4}{literal}{/if}{/literal}" 
                {else}
                    value="{literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}{$formval['{/literal}{$name}{literal}']}{else}{/literal}{$extra.3}{literal}{/if}{/literal}"
                {/if}
                class="form-control {$classatt} " id="{$idatt}" placeholder="{$placeholder}"  name="{$name}"  {if $required} required="required" {/if} />
            <div id="{$idatt}-range-min" data-id="{$idatt}" class="{if isset($multi) && $multi}slider-range-multi{else}slider-range{/if}"></div>
                <div class="slider_max_min_box">
                    <span class="slider_min_box">{$extra.0}</span>
                    <span class="slider_max_box">{$extra.1}</span>
                </div>
               {if $description!=''}<p class="help-block">{$description}</p>{/if}
               {literal}
                {/if}
                {/literal}
            </div>
            {if $labelpos == 2}
            <div class="col-xs-12 col-md-4">
        	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label} : 
                <span id="{$idatt}-value">
                {literal}
                {if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}
                {/literal}
                    {if isset($multi) && $multi}
                    {literal}
                        {if isset($formval['{/literal}{$name}{literal}'][0]) && isset($formval['{/literal}{$name}{literal}'][1])} 
                            {$formval['{/literal}{$name}{literal}'][0]}-{$formval['{/literal}{$name}{literal}'][1]}
                        {/if}
                    {/literal}
                    {else}
                        {literal}
                            {$formval['{/literal}{$name}{literal}']}
                        {/literal}
                    {/if}
                    {literal}
                {else}
                    {/literal}
                    {if isset($multi) && $multi}
                        {$extra.3}-{$extra.4}
                    {else}
                        {$extra.3}
                    {/if}
                {literal}
                {/if}
                {/literal}
            </span>
               
               </label>
            </div> 
            {/if}
        </div>
    </div>
{/if}