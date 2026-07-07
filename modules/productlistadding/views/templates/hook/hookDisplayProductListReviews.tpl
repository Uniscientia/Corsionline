{*
* 2007-2021 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2021 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}
{if  $product.available_for_order}
{if $show_hover == 1}
<div class="quant_add_att dis-none">
{/if}
    {if $show_attributes == 1}
	{if isset($groups) && $groups|@count != 0}
	    <!-- attributes -->
	    <div class="attributes-quantity">
		{foreach from=$groups key=id_attribute_group item=group}
		    {if $group.attributes|@count}
			{assign var="groupName" value="group_$id_attribute_group"}
			<div class="attribute_list" style="text-align:center;">
			    {if ($group.group_type == 'select')}
                               <select style="margin:0 auto;width:auto;height: auto;" name="{$groupName|escape:'html':'UTF-8'}" class="form-control attribute_select" data-product-attribute="{$product.id_product_attribute|intval}" data-id-product="{$product.id_product|intval}">
				    {foreach from=$group.attributes key=id_attribute item=group_attribute}
					<option value="{$id_attribute|intval}"{if (isset($smarty.get.$groupName) && $smarty.get.$groupName|intval == $id_attribute) || $group.default == $id_attribute} selected="selected"{/if} title="{$group_attribute|escape:'html':'UTF-8'}">{$group_attribute|escape:'html':'UTF-8'}</option>
				    {/foreach}
				</select>
			    {elseif ($group.group_type == 'color')}
	                        <div class="quantity-color">
                                    <ul>
					{assign var="default_colorpicker" value=""}
				        {foreach from=$group.attributes key=id_attribute item=group_attribute}
					    {assign var='img_color_exists' value=file_exists($col_img_dir|cat:$id_attribute|cat:'.jpg')}

					    <li class="input-container">
                                                <label>
                                                    <input type="radio" id="{$id_attribute|intval}" name="{$colors.$id_attribute.name|escape:'html':'UTF-8'}" class="input-color{if $group.default == $id_attribute} checked{/if}" title="{$colors.$id_attribute.name|escape:'html':'UTF-8'}" data-product-attribute="{$product.id_product_attribute|intval}" data-id-product="{$product.id_product|intval}" value="{$id_attribute|intval}"/>
                                                    {if $img_color_exists}<span class="color" style="background-image:url({$col_theme_dir|escape:'html':'UTF-8'}{$id_attribute|intval}.jpg)" alt="{$colors.$id_attribute.name|escape:'html':'UTF-8'})"></span>{else}<span class="color" style="background:{$colors.$id_attribute.value|escape:'html':'UTF-8'};"/></span>{/if}
                                                </label>
					    </li>
					    {if ($group.default == $id_attribute)}
						{$default_colorpicker = $id_attribute}
					    {/if}
				        {/foreach}
                                    </ul>
                                </div>
				<input type="hidden" class="color_pick_hidden" name="{$groupName|escape:'html':'UTF-8'}" value="{$default_colorpicker|intval}" />
				{elseif ($group.group_type == 'radio')}
				    <div class="quantity-radio"><ul>
					{foreach from=$group.attributes key=id_attribute item=group_attribute}
					    <li class="input-container">
                                                <label><input type="radio" class="input-radio {if ($group.default == $id_attribute)} checked{/if}" name="{$groupName|escape:'html':'UTF-8'}" value="{$id_attribute}" data-product-attribute="{$product.id_product_attribute|intval}" data-id-product="{$product.id_product|intval}"/><span class="radio-label">{$group_attribute|escape:'html':'UTF-8'}</span></label>
					    </li>
					{/foreach}
                                        </ul></div>
			        {/if}
			    </div> <!-- end attribute_list -->

		    {/if}
		{/foreach}
                <div class="error-quantity"></div>
	    </div> <!-- end attributes -->
	{/if}
    {/if}
    <input type="hidden" value="{$id_product|intval}" name="id_product">
    <input type="hidden" value="{$product.allow_oosp|escape:'htmlall':'UTF-8'}" name="allow_oosp"/>
	
    {if $show_quantity == 1 && $show_add == 1}
	
		{if $show_only_attribute == 1 && isset($groups) && $groups|@count == 0}
		<div class="input-group bootstrap-touchspin quantity-container quantity-container-17">
		
            <input type="number" min="{if isset($product.product_attribute_minimal_quantity) && $product.product_attribute_minimal_quantity >= 1}{$product.product_attribute_minimal_quantity|intval}{else}{$product.minimal_quantity|intval}{/if}" class="qty_{$product.id_product|intval} input-group form-control number-quantity number-quantity-17" name="qty" value="{if isset($product.product_attribute_minimal_quantity) && $product.product_attribute_minimal_quantity >= 1}{$product.product_attribute_minimal_quantity|intval}{else}{$product.minimal_quantity|intval}{/if}" data_allow_order="{if $product.allow_oosp || !$is_stock_management}1{/if}">
			<span class="input-group-btn-vertical">
				<a href="#" data-field-qty="qty_{$product.id_product|intval}" class="btn btn-default button-plus product_quantity_up product_quantity_up-17"><span><i class="material-icons touchspin-up"></i></span></a>
				<a href="#" data-field-qty="qty_{$product.id_product|intval}" class="btn btn-default button-minus product_quantity_down1 product_quantity_down1-17"><span><i class="material-icons touchspin-down"></i></span></a>
			</span>
		</div>
		{elseif $show_only_attribute == 0}
			<div class="input-group bootstrap-touchspin quantity-container quantity-container-17">
		
            <input type="number" min="{if isset($product.product_attribute_minimal_quantity) && $product.product_attribute_minimal_quantity >= 1}{$product.product_attribute_minimal_quantity|intval}{else}{$product.minimal_quantity|intval}{/if}" class="qty_{$product.id_product|intval} input-group form-control number-quantity number-quantity-17" name="qty" value="{if isset($product.product_attribute_minimal_quantity) && $product.product_attribute_minimal_quantity >= 1}{$product.product_attribute_minimal_quantity|intval}{else}{$product.minimal_quantity|intval}{/if}" data_allow_order="{if $product.allow_oosp || !$is_stock_management}1{/if}">
			<span class="input-group-btn-vertical">
				<a href="#" data-field-qty="qty_{$product.id_product|intval}" class="btn btn-default button-plus product_quantity_up product_quantity_up-17"><span><i class="material-icons touchspin-up"></i></span></a>
				<a href="#" data-field-qty="qty_{$product.id_product|intval}" class="btn btn-default button-minus product_quantity_down1 product_quantity_down1-17"><span><i class="material-icons touchspin-down"></i></span></a>
			</span>
		</div>
		{/if}
    {/if}
	{if $show_add == 1}
		{if $animation_toggle_zoom == 1}
			<style>.button-quantity:hover {
  transform: scale(1.1);
}</style>
		{/if}
		{if $show_only_attribute == 1}
		{if isset($groups) && $groups|@count == 0}
			{if ($product.allow_oosp || $product.quantity > 0)}
				<button class="add_to_cart_quantity btn btn-primary button-quantity">{l s='Add to cart' mod='productlistadding'}</button>
			{else}
				<button class="add_to_cart_quantity btn btn-primary button-quantity" disabled data-id-product-attribute="{$product.id_product_attribute|intval}" data-id-product="{$product.id_product|intval}">{l s='Add to cart' mod='productlistadding'}</button>
			{/if}
		{/if}
	{else}
		{if ($product.allow_oosp || $product.quantity > 0)}
			<button class="add_to_cart_quantity btn btn-primary button-quantity">{l s='Add to cart' mod='productlistadding'}</button>
		{else}
			<button class="add_to_cart_quantity btn btn-primary button-quantity" disabled data-id-product-attribute="{$product.id_product_attribute|intval}" data-id-product="{$product.id_product|intval}">{l s='Add to cart' mod='productlistadding'}</button>
		{/if}
	{/if}
	{/if}
{/if}
{if $show_hover == 1}
</div>
{/if}

