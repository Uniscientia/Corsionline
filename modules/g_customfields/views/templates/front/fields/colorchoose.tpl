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
    <div class="form-group colorchoose_box">
    	{if $labelpos == 0}
    	<label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
        {/if}
        <div class="checkbox_item_wp">
            {literal}
                {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
            {/literal}
                {if $extra}
                    {foreach $extra as $key=>$_value}
                        {if isset($multi) && $multi}
                            {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}|in_array:$formval['{/literal}{$name}{literal}']}{/literal}
                            <div class="colorchoose_item_wp" style="background-color:{$_value};">
                                <div class="colorchoose_item_content"></div>
                            </div>
                            {literal}{/if}{/literal}
                        {else}
                            {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}== $formval['{/literal}{$name}{literal}']}{/literal}
                            <div class="colorchoose_item_wp" style="background-color:{$_value};">
                                <div class="colorchoose_item_content"></div>
                            </div>
                            {literal}{/if}{/literal}
                        {/if}
                    {/foreach}
                {/if}
            {literal}
                {else}
            {/literal}
                {if $extra}
                    {foreach $extra as $key=>$_value}
                        <div class="colorchoose_item_wp" style="background-color:{$_value};">
                            <div class="colorchoose_item_content">
                                {if isset($multi) && $multi}
                                <input autocomplete="off"  {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}|in_array:$formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  id="colorchoose_{$name}_{$key}" type="checkbox" name="{$name}[]" class="{$classatt}" value="{$_value}" /><label for="colorchoose_{$name}_{$key}">{$_value}</label>
                                {else}
                                <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} id="colorchoose_{$name}_{$key}" type="radio" name="{$name}" value="{$_value}" /><label for="colorchoose_{$name}_{$key}">{$_value}</label>
                                {/if}
                            </div>
                        </div>
                    {/foreach}
                {/if}
            {literal}
                {/if}
            {/literal}
        </div>
        
        {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
        {else}
        {/literal}
        {if $description!=''}<p class="help-block">{$description}</p>{/if}
        {literal}
            {/if}
        {/literal}
    </div>
{else}
    <div class="form-group colorchoose_box">
        <div class="row">
            {if $labelpos == 1}
            <div class="col-xs-12 col-md-4">
        	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
            </div> 
            {/if}
            <div class="col-xs-12 col-md-8">
                <div class="checkbox_item_wp">
                    {literal}
                        {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                    {/literal}
                        {if $extra}
                            {foreach $extra as $key=>$_value}
                                {if isset($multi) && $multi}
                                    {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}|in_array:$formval['{/literal}{$name}{literal}']}{/literal}
                                    <div class="colorchoose_item_wp" style="background-color:{$_value};">
                                        <div class="colorchoose_item_content"></div>
                                    </div>
                                    {literal}{/if}{/literal}
                                {else}
                                    {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}== $formval['{/literal}{$name}{literal}']}{/literal}
                                    <div class="colorchoose_item_wp" style="background-color:{$_value};">
                                        <div class="colorchoose_item_content"></div>
                                    </div>
                                    {literal}{/if}{/literal}
                                {/if}
                            {/foreach}
                        {/if}
                    {literal}
                        {else}
                    {/literal}
                        {if $extra}
                            {foreach $extra as $key=>$_value}
                                <div class="colorchoose_item_wp" style="background-color:{$_value};">
                                    <div class="colorchoose_item_content">
                                        {if isset($multi) && $multi}
                                        <input autocomplete="off"  {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}|in_array:$formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  id="colorchoose_{$name}_{$key}" type="checkbox" name="{$name}[]" class="{$classatt}" value="{$_value}" /><label for="colorchoose_{$name}_{$key}">{$_value}</label>
                                        {else}
                                        <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && {/literal}"{$_value}"{literal}== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal} id="colorchoose_{$name}_{$key}" type="radio" name="{$name}" value="{$_value}" /><label for="colorchoose_{$name}_{$key}">{$_value}</label>
                                        {/if}
                                    </div>
                                </div>
                            {/foreach}
                        {/if}
                    {literal}
                        {/if}
                    {/literal}
                </div>
                {literal}
                    {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                {else}
                {/literal}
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