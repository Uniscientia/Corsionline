{*
* 2007-2017 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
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
*  @copyright  2007-2017 PrestaShop SA
*  @license    http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}
{if isset($smarty.post.saveCustomNumber)}
<div class="module_confirmation conf confirm alert alert-success">
	<button type="button" class="close" data-dismiss="alert">&times;</button>
	{l s='Update successful' mod='ba_prestashop_invoice'}
</div>
{/if}
<form action="" method="POST" id="custom-number-form" class="form-horizontal">

<div class="panel">
	<div class="panel-heading"><i class="icon-th"></i> <span class="header_text">
	{l s='General' mod='ba_prestashop_invoice'}
	</span></div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Enable Debug' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-9'>
			<div class="form-element">
				<input type="checkbox" name="invoice_debug" class="field-short" value="1" {if $setting.invoice_debug==1}checked{/if}/>
				<p class="description">{l s='Output as HTML to the browser instead of downloading a PDF.' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Start to use Custom Number Feature from' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-2'>
			<div class="form-element">
				<input type="text" name="start_numbering" class="field-short datetimepicker" value="{$setting.invoice_start_numbering|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class="panel-footer">
		<button type="submit" value="1" name="submitBaCancel" class="btn btn-default pull-left">
			<i class="process-icon-cancel"></i> {l s='Cancel' mod='ba_prestashop_invoice'}
		</button>
		<button type="submit" name="saveCustomNumber" class="btn btn-default pull-right"><i class="process-icon-save"></i> {l s='Save' mod='ba_prestashop_invoice'}</button>
	</div>
</div>
<!--  setting for Invoice number -->
<div class="panel">
	<div class="panel-heading"><i class="icon-th"></i> 
		<span class="header_text">
		{l s='Custom Invoice Number Setting' mod='ba_prestashop_invoice'}
		</span>
	</div>
	<div class="col-sm-12 form-group" style="margin-bottom: 10px;">
		<label class="col-sm-3 control-label">{l s='Enable' mod='ba_prestashop_invoice'}: </label>
		<div class="col-sm-5">
			<span class="switch prestashop-switch fixed-width-lg">
				<input onclick="toggleDraftWarning(false);showOptions(true);showRedirectProductOptions(false);" type="radio" name="invoice_number_status" id="invoice_number_status_active_on" value="1" {if $setting.invoice_number_status == 1}checked{/if}/>
				<label for="invoice_number_status_active_on" class="radioCheck">
					{l s='Yes' mod='ba_prestashop_invoice'}
				</label>
				<input onclick="toggleDraftWarning(true);showOptions(false);showRedirectProductOptions(true);" type="radio" name="invoice_number_status" id="invoice_number_status_active_off" value="0" {if $setting.invoice_number_status == 0}checked{/if}/>
				<label for="invoice_number_status_active_off" class="radioCheck">
					{l s='No' mod='ba_prestashop_invoice'}
				</label>
				<a class="slide-button btn"></a>
			</span>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Start Number' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="invoice_start" class="field-short" value="{$setting.invoice_start|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Step' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="invoice_step" class="field-short" value="{$setting.invoice_step|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Length' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="invoice_length" class="field-short" value="{$setting.invoice_length|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='The length of [counter]' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Invoice number format' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="invoice_format" class="field-short" value="{$setting.invoice_format|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='Shortcode: [counter] [m] [Y] [d] - month, year, day from date of invoice' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Reset?' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-9'>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="invoice_reset" class="field-short invoice_reset" value="0" {if $setting.invoice_reset ==0}checked{/if}/>
					{l s='None' mod='ba_prestashop_invoice'}
				</div>
			</div>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="invoice_reset" class="field-short invoice_reset" value="1" {if $setting.invoice_reset ==1}checked{/if}/>
					{l s='When number =' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="invoice_reset_value" class="field-short" value="{$setting.invoice_reset_value|escape:'htmlall':'UTF-8'}" />
				</div>
			</div>
			<div class="form-group col-sm-12 form-element">
				<div class='col-sm-2'>
					<input type="radio" name="invoice_reset" class="field-short invoice_reset" value="2" {if $setting.invoice_reset ==2}checked{/if}/>
					{l s='When date is' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="invoice_reset_date" class="field-short datetimepicker" value="{$setting.invoice_reset_date|escape:'htmlall':'UTF-8'}"/>
				</div>
			</div>
		</div>
	</div>
	<div class="panel-footer">
		<button type="submit" value="1" name="submitBaCancel" class="btn btn-default pull-left">
			<i class="process-icon-cancel"></i> {l s='Cancel' mod='ba_prestashop_invoice'}
		</button>
		<button type="submit" name="saveCustomNumber" class="btn btn-default pull-right"><i class="process-icon-save"></i> {l s='Save' mod='ba_prestashop_invoice'}</button>
	</div>
</div>
<!--  setting for Delivery number -->
<div class="panel">
	<div class="panel-heading"><i class="icon-th"></i> 
		<span class="header_text">
		{l s='Custom Delivery Number Setting' mod='ba_prestashop_invoice'}
		</span>
	</div>
	<div class="col-sm-12 form-group" style="margin-bottom: 10px;">
		<label class="col-sm-3 control-label">{l s='Enable' mod='ba_prestashop_invoice'}: </label>
		<div class="col-sm-5">
			<span class="switch prestashop-switch fixed-width-lg">
				<input onclick="toggleDraftWarning(false);showOptions(true);showRedirectProductOptions(false);" type="radio" name="delivery_number_status" id="delivery_number_status_active_on" value="1" {if $setting.delivery_number_status==1}checked{/if} />
				<label for="delivery_number_status_active_on" class="radioCheck">
					{l s='Yes' mod='ba_prestashop_invoice'}
				</label>
				<input onclick="toggleDraftWarning(true);showOptions(false);showRedirectProductOptions(true);" type="radio" name="delivery_number_status" id="delivery_number_status_active_off" value="0" {if $setting.delivery_number_status==0}checked{/if} />
				<label for="delivery_number_status_active_off" class="radioCheck">
					{l s='No' mod='ba_prestashop_invoice'}
				</label>
				<a class="slide-button btn"></a>
			</span>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Start Number' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="delivery_start" class="field-short" value="{$setting.delivery_start|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Step' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="delivery_step" class="field-short" value="{$setting.delivery_step|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Length' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="delivery_length" class="field-short" value="{$setting.delivery_length|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='The length of [counter]' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Invoice number format' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="delivery_format" class="field-short" value="{$setting.delivery_format|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='Shortcode: [counter] [m] [Y] [d] - month, year, day from date of delivery' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Reset?' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-9'>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="delivery_reset" class="field-short invoice_reset" value="0" {if $setting.delivery_reset==0}checked{/if} />
					{l s='None' mod='ba_prestashop_invoice'}
				</div>
			</div>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="delivery_reset" class="field-short invoice_reset" value="1" {if $setting.delivery_reset==1}checked{/if}/>
					{l s='When number =' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="delivery_reset_value" class="field-short" value="{$setting.delivery_reset_value|escape:'htmlall':'UTF-8'}" />
				</div>
			</div>
			<div class="form-group col-sm-12 form-element">
				<div class='col-sm-2'>
					<input type="radio" name="delivery_reset" class="field-short invoice_reset" value="2" {if $setting.delivery_reset==2}checked{/if}/>
					{l s='When date is' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="delivery_reset_date" class="field-short datetimepicker" value="{$setting.delivery_reset_date|escape:'htmlall':'UTF-8'}"/>
				</div>
			</div>
		</div>
	</div>
	<div class="panel-footer">
		<button type="submit" value="1" name="submitBaCancel" class="btn btn-default pull-left">
			<i class="process-icon-cancel"></i> {l s='Cancel' mod='ba_prestashop_invoice'}
		</button>
		<button type="submit" name="saveCustomNumber" class="btn btn-default pull-right"><i class="process-icon-save"></i> {l s='Save' mod='ba_prestashop_invoice'}</button>
	</div>
</div>
<!--  setting for Credit Slips number -->
<div class="panel">
	<div class="panel-heading"><i class="icon-th"></i> 
		<span class="header_text">
		{l s='Custom Credit Slips Number Setting' mod='ba_prestashop_invoice'}
		</span>
	</div>
	<div class="col-sm-12 form-group" style="margin-bottom: 10px;">
		<label class="col-sm-3 control-label">{l s='Enable' mod='ba_prestashop_invoice'}: </label>
		<div class="col-sm-5">
			<span class="switch prestashop-switch fixed-width-lg">
				<input onclick="toggleDraftWarning(false);showOptions(true);showRedirectProductOptions(false);" type="radio" name="credit_number_status" id="credit_number_status_active_on" value="1" {if $setting.credit_number_status==1}checked{/if}/>
				<label for="credit_number_status_active_on" class="radioCheck">
					{l s='Yes' mod='ba_prestashop_invoice'}
				</label>
				<input onclick="toggleDraftWarning(true);showOptions(false);showRedirectProductOptions(true);" type="radio" name="credit_number_status" id="credit_number_status_active_off" value="0" {if $setting.credit_number_status==0}checked{/if} />
				<label for="credit_number_status_active_off" class="radioCheck">
					{l s='No' mod='ba_prestashop_invoice'}
				</label>
				<a class="slide-button btn"></a>
			</span>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Start Number' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="credit_start" class="field-short" value="{$setting.credit_start|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Step' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="credit_step" class="field-short" value="{$setting.credit_step|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Length' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="credit_length" class="field-short" value="{$setting.credit_length|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='The length of [counter]' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Credit number format' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="credit_format" class="field-short" value="{$setting.credit_format|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='Shortcode: [counter] [m] [Y] [d] - month, year, day from date of Credit' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Reset?' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-9'>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="credit_reset" class="field-short invoice_reset" value="0" {if $setting.credit_reset==0}checked{/if} />
					{l s='None' mod='ba_prestashop_invoice'}
				</div>
			</div>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="credit_reset" class="field-short invoice_reset" value="1" {if $setting.credit_reset==1}checked{/if}/>
					{l s='When number =' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="credit_reset_value" class="field-short" value="{$setting.credit_reset_value|escape:'htmlall':'UTF-8'}"/>
				</div>
			</div>
			<div class="form-group col-sm-12 form-element">
				<div class='col-sm-2'>
					<input type="radio" name="credit_reset" class="field-short invoice_reset" value="2" {if $setting.credit_reset==2}checked{/if} />
					{l s='When date is' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="credit_reset_date" class="field-short datetimepicker" value="{$setting.credit_reset_date|escape:'htmlall':'UTF-8'}"/>
				</div>
			</div>
		</div>
	</div>
	<div class="panel-footer">
		<button type="submit" value="1" name="submitBaCancel" class="btn btn-default pull-left">
			<i class="process-icon-cancel"></i> {l s='Cancel' mod='ba_prestashop_invoice'}
		</button>
		<button type="submit" name="saveCustomNumber" class="btn btn-default pull-right"><i class="process-icon-save"></i> {l s='Save' mod='ba_prestashop_invoice'}</button>
	</div>
</div>
<!--  setting for Order Reference -->
<div class="panel">
	<div class="panel-heading"><i class="icon-th"></i> 
		<span class="header_text">
		{l s='Custom Order Reference Setting' mod='ba_prestashop_invoice'}
		</span>
	</div>
	<div class="col-sm-12 form-group" style="margin-bottom: 10px;">
		<label class="col-sm-3 control-label">{l s='Enable' mod='ba_prestashop_invoice'}: </label>
		<div class="col-sm-5">
			<span class="switch prestashop-switch fixed-width-lg">
				<input onclick="toggleDraftWarning(false);showOptions(true);showRedirectProductOptions(false);" type="radio" name="order_number_status" id="order_number_status_active_on" value="1" {if $setting.order_number_status == 1}checked{/if}/>
				<label for="order_number_status_active_on" class="radioCheck">
					{l s='Yes' mod='ba_prestashop_invoice'}
				</label>
				<input onclick="toggleDraftWarning(true);showOptions(false);showRedirectProductOptions(true);" type="radio" name="order_number_status" id="order_number_status_active_off" value="0" {if $setting.order_number_status == 0}checked{/if} />
				<label for="order_number_status_active_off" class="radioCheck">
					{l s='No' mod='ba_prestashop_invoice'}
				</label>
				<a class="slide-button btn"></a>
			</span>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Start Number' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="order_start" class="field-short" value="{$setting.order_start|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Step' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="order_step" class="field-short" value="{$setting.order_step|escape:'htmlall':'UTF-8'}" />
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Length' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="order_length" class="field-short" value="{$setting.order_length|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='The length of [counter]' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Order Reference format' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-3'>
			<div class="form-element">
				<input type="text" name="order_format" class="field-short" value="{$setting.order_format|escape:'htmlall':'UTF-8'}" />
				<p class="description">{l s='Shortcode: [counter] [m] [Y] [d] - month, year, day from date of order' mod='ba_prestashop_invoice'}</p>
			</div>
		</div>
	</div>
	<div class='form-group col-sm-12'>
		<label class='col-sm-3 control-label' style='text-align:right;'>
			{l s='Reset?' mod='ba_prestashop_invoice'}
		</label>
		<div class='col-sm-9'>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="order_reset" class="field-short invoice_reset" value="0" {if $setting.order_reset==0}checked{/if} />
					{l s='None' mod='ba_prestashop_invoice'}
				</div>
			</div>
			<div class="form-group col-sm-12">
				<div class='col-sm-2'>
					<input type="radio" name="order_reset" class="field-short invoice_reset" value="1" {if $setting.order_reset==1}checked{/if} />
					{l s='When number =' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="order_reset_value" class="field-short" value="{$setting.order_reset_value|escape:'htmlall':'UTF-8'}"/>
				</div>
			</div>
			<div class="form-group col-sm-12 form-element">
				<div class='col-sm-2'>
					<input type="radio" name="order_reset" class="field-short invoice_reset" value="2" {if $setting.order_reset==2}checked{/if} />
					{l s='When date is' mod='ba_prestashop_invoice'}
				</div>
				<div class="col-sm-3">
					<input type="text" name="order_reset_date" class="field-short datetimepicker" value="{$setting.order_reset_date|escape:'htmlall':'UTF-8'}"/>
				</div>
			</div>
		</div>
	</div>
	<div class="panel-footer">
		<button type="submit" value="1" name="submitBaCancel" class="btn btn-default pull-left">
			<i class="process-icon-cancel"></i> {l s='Cancel' mod='ba_prestashop_invoice'}
		</button>
		<button type="submit" name="saveCustomNumber" class="btn btn-default pull-right"><i class="process-icon-save"></i> {l s='Save' mod='ba_prestashop_invoice'}</button>
	</div>
</div>
<input type="hidden" name="task" class="field-short" value="customnumber" />
</form>
<script type="text/javascript">
	jQuery(document).ready(function () {
		jQuery(".datetimepicker").datepicker({
			dateFormat: dateFormat1
		});
		//console.log(dateFormat1);
	});
</script>