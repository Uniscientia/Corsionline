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
{if $product.available_for_order}
<input type="hidden" value="{$product.allow_oosp|escape:'htmlall':'UTF-8'}" name="allow_oosp"/>
<div class="attributes-quantity">
    <div class="block-attributes">
        {if $show_attributes == 1}
	    <!-- attributes -->
	        <div id="attributes">
		        <div class="clearfix"></div>
		        {foreach from=$groups key=id_attribute_group item=group}
		            {if $group.attributes|@count}
			        <fieldset class="attribute_fieldset">
			            {assign var="groupName" value="group_$id_attribute_group"}
			            <div class="attribute_list" style="text-align:center;">
			                {if ($group.group_type == 'select')}
                                            <select name="{$groupName|escape:'htmlall':'UTF-8'}" id="group_{$id_attribute_group|intval}" class="form-control attribute_select">
                                                {foreach from=$group.attributes key=id_attribute item=group_attribute}
					            <option value="{$id_attribute|intval}"{if (isset($smarty.get.$groupName) && $smarty.get.$groupName|intval == $id_attribute) || $group.default == $id_attribute} selected="selected"{/if} title="{$group_attribute|escape:'html':'UTF-8'}">{$group_attribute|escape:'html':'UTF-8'}</option>
				                {/foreach}
				            </select>
			                {elseif ($group.group_type == 'color')}
	                                    <div class="color-list-container">
                                                <ul class="color_to_pick_list quantity-color" class="clearfix">
					            {assign var="default_colorpicker" value=""}
				                    {foreach from=$group.attributes key=id_attribute item=col_img_dirgroup_attribute}
					                {assign var='img_color_exists' value=file_exists($col_img_dir|cat:$id_attribute|cat:'.jpg')}
					                <li class="color-quantity">
					                    <a href="{$link->getProductLink($product)|escape:'html':'UTF-8'}" id="{$id_attribute|intval}" name="{$colors.$id_attribute.name|escape:'html':'UTF-8'}" class="color_pick{if ($group.default == $id_attribute)} selected{/if}"{if !$img_color_exists && isset($colors.$id_attribute.value) && $colors.$id_attribute.value} style="background:{$colors.$id_attribute.value|escape:'html':'UTF-8'};"{/if} title="{$colors.$id_attribute.name|escape:'html':'UTF-8'}">{if $img_color_exists}<img src="{$img_col_dir}{$id_attribute|intval}.jpg" alt="{$colors.$id_attribute.name|escape:'html':'UTF-8'}" title="{$colors.$id_attribute.name|escape:'html':'UTF-8'}" width="20" height="20" />{/if}
						            </a>
					                </li>
					                {if ($group.default == $id_attribute)}
						            {$default_colorpicker = $id_attribute}
					                {/if}
				                    {/foreach}
                                                </ul>
                                            </div>
				            <input type="hidden" class="color_pick_hidden" name="{$groupName|escape:'html':'UTF-8'}" value="{$default_colorpicker|intval}" />
				        {elseif ($group.group_type == 'radio')}
				            <div class="attribute_list quantity-radio"><ul>
					        {foreach from=$group.attributes key=id_attribute item=group_attribute}
					            <li>
						        <input type="radio" class="input-radio" name="{$groupName|escape:'html':'UTF-8'}" value="{$id_attribute}" {if ($group.default == $id_attribute)} checked="checked"{/if} /><span>{$group_attribute|escape:'html':'UTF-8'}</span>
					            </li>
					        {/foreach}
                                            </ul></div>
			                {/if}
			            </div> <!-- end attribute_list -->
			        </fieldset>
		            {/if}
		        {/foreach}
	        </div> <!-- end attributes -->
	    
        {/if}
    </div>
</div>
{/if}
