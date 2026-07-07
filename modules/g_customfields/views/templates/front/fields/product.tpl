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
    <div class="form-group product_box">
    	{if $labelpos == 0}
    	<label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
        {/if}
        {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
            <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
        {else}
        {/literal}
        <div class="product_item_wp owl-carousel">
        {literal}
            {if isset({/literal}${$name}product{literal})}
                {foreach {/literal}${$name}product{literal} as $product}
                    <div class="gform_product_item">
                        <a target="_blank" href="{$product.link}">
                            <img class="gform_product_image" src="{$product.image_link}" alt="{$product.name}" />
                        </a>
                        <p>{/literal}
                        {if isset($multi) && $multi}
                        <input autocomplete="off"  {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $product.id|in_array:$formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}   type="checkbox" id="product_box_{$name}{literal}_{$product.id}" name="{/literal}{$name}{literal}[]" class="{/literal}{$classatt}{literal}" value="{$product.id}" /><label for="product_box_{/literal}{$name}{literal}_{$product.id}">{$product.name}</label>{/literal}
                        {else}
                        <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $product.id== $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  type="radio" id="product_box_{$name}{literal}_{$product.id}" name="{/literal}{$name}{literal}" class="{/literal}{$classatt}{literal}" value="{$product.id}" /><label for="product_box_{/literal}{$name}{literal}_{$product.id}">{$product.name}</label>{/literal}
                        {/if}
                        {literal}
                        </p>
                    </div>
                {/foreach}
            {/if}
        {/literal}
        </div>
        {if $description!=''}<p class="help-block">{$description}</p>{/if}
        {literal}
        {/if}
        {/literal}
    </div>
{else}
    <div class="form-group product_box">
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
                <div class="product_item_wp owl-carousel">
                    {literal}
                        {if isset({/literal}${$name}product{literal})}
                            {foreach {/literal}${$name}product{literal} as $product}
                                <div class="gform_product_item">
                                    <a target="_blank" href="{$product.link}">
                                        <img class="gform_product_image" src="{$product.image_link}" alt="{$product.name}" />
                                    </a>
                                    <p>{/literal}
                                    {if isset($multi) && $multi}
                                    <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $product.id|in_array:$formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  type="checkbox" id="product_box_{$name}{literal}_{$product.id}" name="{/literal}{$name}{literal}[]" class="{/literal}{$classatt}{literal}" value="{$product.id}" /><label for="product_box_{/literal}{$name}{literal}_{$product.id}">{$product.name}</label>{/literal}
                                    {else}
                                    <input autocomplete="off" {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $product.id == $formval['{/literal}{$name}{literal}']} checked="checked" {/if}{/literal}  type="radio" id="product_box_{$name}{literal}_{$product.id}" name="{/literal}{$name}{literal}" class="{/literal}{$classatt}{literal}" value="{$product.id}" /><label for="product_box_{/literal}{$name}{literal}_{$product.id}">{$product.name}</label>{/literal}
                                    {/if}
                                    {literal}
                                    </p>
                                </div>
                            {/foreach}
                        {/if}
                    {/literal}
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