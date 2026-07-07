{**
* 2010-2021 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through LICENSE.txt file inside our module
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to CustomizationPolicy.txt file inside our module for more information.
*
* @author Webkul IN
* @copyright 2010-2021 Webkul IN
* @license LICENSE.txt
*}

<style type="text/css">
div.radio input
{
	background: none repeat scroll 0 0 rgba(0, 0, 0, 0);
	border: medium none;
	display: inline-block;
	opacity: unset !important;
	text-align: center;
}
</style>
{if isset($setinput)}
	{foreach $setinput as $customfield }
		{if $customfield.type ==1}
			<div class="required form-group">
				<label for="label_name">{$customfield.value['label_name']|escape:'htmlall':'UTF-8'}{if $customfield.value['field_req']==1}<sup> * </sup>{/if}</label>
				<input type="text" class="is_required validate form-control" name="{if isset($customfield.value['attribute_name'])}{$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}{/if}" value="{if isset($cookie->$customfield.value['attribute_name'])}{$cookie->$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}{else if isset($customfield.value['default_value'])}{$customfield.value['default_value']|escape:'htmlall':'UTF-8'}{/if}" placehofieldlder="{if $customfield.value['asplaceholder']==1}{$customfield.value['default_value']|escape:'htmlall':'UTF-8'}{/if}" {if $customfield.value['validation_type']==2}data-validate="isEmail"{/if}>
				</div>
		{/if}
		{if $customfield.type ==2}
			<div class="required form-group">
				<label for="label_name">{$customfield.value['label_name']|escape:'htmlall':'UTF-8'}{if $customfield.value['field_req']==1}<sup> * </sup>{/if}</label>
				<textarea name="{if isset($customfield.value['attribute_name'])}{$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}{/if}" class="form-control" placeholder="{if isset($customfield.value['asplaceholder']) && $customfield.value['asplaceholder']==1}{$customfield.value['default_value']|escape:'htmlall':'UTF-8'}{/if}">{if !empty($cookie->$customfield.value['attribute_name'])}{$cookie->$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}{else if !empty($customfield.value['default_value'])}{$customfield.value['default_value']|escape:'htmlall':'UTF-8'}{/if}</textarea>
			</div>
		{/if}
		{if $customfield.type ==3}
			<div class="clearfix">
				<label for="label_name">{$customfield.value['label_name']|escape:'htmlall':'UTF-8'}{if $customfield.value['field_req']==1}<sup> * </sup>{/if}</label><br>
				<div class="radio-inline">
					<label for="gender1">
						<div><input type="radio" name="{if isset($customfield.value['attribute_name'])}{$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}{/if}" value="1" {if isset($cookie->$customfield.value['attribute_name']) && $cookie->$customfield.value['attribute_name']==1}checked="checked"{/if}>
						{if isset($customfield.radio.0.left_value)}{$customfield.radio.0.left_value|escape:'htmlall':'UTF-8'}{/if}</div>
					</label>
				</div>
				<div class="radio-inline">
					<label for="gender2">
						<div><input type="radio" name="{if isset($customfield.value['attribute_name'])}{$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}{/if}" value="2" {if isset($cookie->$customfield.value['attribute_name']) && $cookie->$customfield.value['attribute_name']==2}checked="checked"{/if}>
						{if isset($customfield.radio.0.right_value)}{$customfield.radio.0.right_value|escape:'htmlall':'UTF-8'}{/if}</div>
					</label>
				</div>
			</div>
		{/if}
		{if $customfield.type ==4}
			<div class="clearfix">
				<label for="label_name">{$customfield.value['label_name']|escape:'htmlall':'UTF-8'}{if $customfield.value['field_req']==1}<sup> * </sup>{/if}</label><br>
				{assign var="chk" value=","|explode:$cookie->$customfield.value['attribute_name']}
				{assign var="i" value="0"}
				{foreach $customfield.checkbox as $checkbox}
				<div class="checkbox">
					<label for="id_check">
						<input type="checkbox" name="{$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}[]" value="{$checkbox.id|escape:'html':'UTF-8'}"{if isset($chk[$i])}{if $chk[$i] == $checkbox.id}checked="checked"{/if}{/if}>
							{$checkbox.display_value|escape:'html':'UTF-8'}
					</label>
				</div>
				{math assign="i" equation="x+1" x=$i}
				{/foreach}
			</div>
		{/if}
		{if $customfield.type ==5}
			<div class="required form-group">
				<label for="label_name">{$customfield.value['label_name']|escape:'htmlall':'UTF-8'}{if $customfield.value['field_req']==1}<sup> * </sup>{/if}</label>
				<input type="file" value="{if $customfield.value['file_type']=='1'}1{else if $customfield.value['file_type']=='2'}2{else if $customfield.value['file_type']=='3'}3{else}0{/if}" name="{if isset($customfield.value['attribute_name'])}{$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}{/if}">
				{if $customfield.value['file_type']=='1'}
				<p class="help-block">{l s='Valid image extensions are jpg,jpeg and png.' mod='wkcustomregistrationfield'}</p>
				{else if $customfield.value['file_type']=='2'}
				<p class="help-block">{l s='Valid image extensions are doc,zip and pdf.' mod='wkcustomregistrationfield'}</p>
				{else}
				<p class="help-block">{l s='Valid image extensions are jpg,jpeg,png,zip,pdf,doc.' mod='wkcustomregistrationfield'}</p>
				{/if}
			</div>
		{/if}
		{if $customfield.type ==6}
			<div class="form-group">
					<label for="label_name">{$customfield.value['label_name']|escape:'htmlall':'UTF-8'}{if $customfield.value['field_req']==1}<sup> * </sup>{/if}</label>
					<div class="row">
						<div class="col-xs-4">
							<div class="" id="" style="width: 82px;">
								<select name="{if isset($customfield.value['attribute_name'])}{$customfield.value['attribute_name']|escape:'htmlall':'UTF-8'}[]{/if}" class="form-control" {if $customfield.value['multiple']==1}multiple{/if}>
									{if $customfield.value['multiple']==0}
										<option value="">-</option>
									{/if}>
									{foreach $customfield.dropdown as $dropdown}
										<option value="{$dropdown.id|intval}" {if isset($cookie->$customfield.value['attribute_name']) && $dropdown.id == $cookie->$customfield.value['attribute_name']}selected="selected"{/if}>{$dropdown.display_value|escape:'htmlall':'UTF-8'}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>
				</div>
			{/if}
	{/foreach}
{/if}
<script>
$(document).ready(function(){
	$('#account-creation_form').attr('enctype','multipart/form-data');
});
</script>