{**
 * E-Invoice
 *
 * @author    Ruggiero Marco
 * @copyright Copyright (c) 2019, PrestaBiz.com
 * @license   End User License Agreement (EULA)
 * @link      http://www.prestabiz.com
 * @email     info@prestabiz.com
 *
 * E' vietata la vendita, la distribuzione e la modifica anche parziale del codice sorgente
 * senza il consenso scritto del produttore.
*}

{extends file="helpers/form/form.tpl"}

{block name="input"}
    {if $input.type == 'password'}
        {assign var='value_text' value=$fields_value[$input.name]}
        <div class="input-group fixed-width-lg">
            <span class="input-group-addon">
                <i class="icon-key"></i>
            </span>
            <input type="password"
                id="{if isset($input.id)}{$input.id|escape:'html':'UTF-8'}{else}{$input.name|escape:'html':'UTF-8'}{/if}"
                name="{$input.name|escape:'html':'UTF-8'}"
                class="{if isset($input.class)}{$input.class|escape:'html':'UTF-8'}{/if}"
                value="{if isset($input.string_format) && $input.string_format}{$value_text|string_format:$input.string_format|escape:'html':'UTF-8'}{else}{$value_text|escape:'html':'UTF-8'}{/if}"
                {if isset($input.autocomplete) && !$input.autocomplete}autocomplete="off"{/if}
                {if isset($input.required) && $input.required } required="required" {/if} />
        </div>
    {elseif $input.type == 'button'}
        <div class="form-group">
            <div class="col-lg-10">
                <button type="button" id="{$input.name|escape:'html':'UTF-8'}" class="btn btn-default">
                    <i class="{$input.icon|escape:'html':'UTF-8'}"></i>
                    {$input.text|escape:'html':'UTF-8'}
                    <i class="icon-refresh icon-spin hidden"></i>
                </button>
                <div class="{$input.name|escape:'html':'UTF-8'}-result clearfix"></div>
            </div>
        </div>
    {elseif $input.type == 'logs'}
        {if isset($input.options.query) && !$input.options.query && isset($input.empty_message)}
            {$input.empty_message}
            {$input.required = false}
            {$input.desc = null}
        {else}
            <div class="col-lg-4 col-sm-6">
                <select name="{$input.name|escape:'html':'UTF-8'}"
                        class="{if isset($input.class)}{$input.class|escape:'html':'UTF-8'}{/if} fixed-width-xl"
                        id="{if isset($input.id)}{$input.id|escape:'html':'UTF-8'}{else}{$input.name|escape:'html':'UTF-8'}{/if}"
                        {if isset($input.multiple) && $input.multiple} multiple="multiple"{/if}
                        {if isset($input.size)} size="{$input.size|escape:'html':'UTF-8'}"{/if}
                        {if isset($input.onchange)} onchange="{$input.onchange|escape:'html':'UTF-8'}"{/if}
                        {if isset($input.disabled) && $input.disabled} disabled="disabled"{/if}>
                    {if isset($input.options.default)}
                        <option value="{$input.options.default.value|escape:'html':'UTF-8'}">{$input.options.default.label|escape:'html':'utf-8'}</option>
                    {/if}
                    {if isset($input.options.optiongroup)}
                        {foreach $input.options.optiongroup.query AS $optiongroup}
                            <optgroup label="{$optiongroup[$input.options.optiongroup.label]}">
                                {foreach $optiongroup[$input.options.options.query] as $option}
                                    <option value="{$option[$input.options.options.id]}"
                                        {if isset($input.multiple)}
                                            {foreach $fields_value[$input.name] as $field_value}
                                                {if $field_value == $option[$input.options.options.id]}selected="selected"{/if}
                                            {/foreach}
                                        {else}
                                            {if $fields_value[$input.name] == $option[$input.options.options.id]}selected="selected"{/if}
                                        {/if}
                                    >{$option[$input.options.options.name]}</option>
                                {/foreach}
                            </optgroup>
                        {/foreach}
                    {else}
                        {foreach $input.options.query AS $option}
                            {if is_object($option)}
                                <option value="{$option->$input.options.id}"
                                    {if isset($input.multiple)}
                                        {foreach $fields_value[$input.name] as $field_value}
                                            {if $field_value == $option->$input.options.id}
                                                selected="selected"
                                            {/if}
                                        {/foreach}
                                    {else}
                                        {if $fields_value[$input.name] == $option->$input.options.id}
                                            selected="selected"
                                        {/if}
                                    {/if}
                                >{$option->$input.options.name}</option>
                            {elseif $option == "-"}
                                <option value="">-</option>
                            {else}
                                <option value="{$option[$input.options.id]}"
                                    {if isset($input.multiple)}
                                        {foreach $fields_value[$input.name] as $field_value}
                                            {if $field_value == $option[$input.options.id]}
                                                selected="selected"
                                            {/if}
                                        {/foreach}
                                    {else}
                                        {if $fields_value[$input.name] == $option[$input.options.id]}
                                            selected="selected"
                                        {/if}
                                    {/if}
                                >{$option[$input.options.name]}</option>
    
                            {/if}
                        {/foreach}
                    {/if}
                </select>
            </div>
            <div class="col-xs-1">
                <button id="openlogs" class="btn btn-default">
                    <i class="icon-file"></i>
                    {l s='Show log' mod='einvoice'}
                </button>
            </div>
            <!-- Modal -->
            <div id="modal_log" class="modal fade" role="dialog">
                <div class="modal-dialog modal-lg">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">{l s='File log' mod='einvoice'}:&nbsp;<span class="file_name"></span></h4>
                        </div>
                        <div class="modal-body" style="white-space: pre-line;"></div>
                        <div class="modal-footer">
                            <button id="clear_log" type="button" class="btn btn-danger pull-left">Clear</button>
                            <button type="button" class="btn btn-default pull-right" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        {/if}
    {else}
        {$smarty.block.parent}
    {/if}
{/block}
