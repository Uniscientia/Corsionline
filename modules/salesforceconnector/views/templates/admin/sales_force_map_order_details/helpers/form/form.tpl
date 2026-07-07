{**
* 2010-2022 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through this link for complete license : https://store.webkul.com/license.html
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to https://store.webkul.com/customisation-guidelines/ for more information.
*
* @author Webkul IN <support@webkul.com>
	* @copyright 2010-2022 Webkul IN
	* @license https://store.webkul.com/license.html
	*}

	{if isset($changeOrderStatusMap)}
	<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal"
		method="post" enctype="multipart/form-data">
		<div class="wk_add_conf">
			<div class="wk_form_bulk_to_ebay">
				{block name="fieldset"}
				<div class="panel">
					{block name="legend"}
					<div class="panel-heading">
						<i class="icon-arrows-alt"></i> {l s='Map Order Status' mod='salesforceconnector'}
					</div>
					{/block}
					<div class="panel-body">
						<div class="row">
							<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
								<label class="control-label">{l s='Prestashop Order Status'
									mod='salesforceconnector'}</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
								<select name="ps_status">
									{foreach $ps_status_list as $ps_status}
									<option value="{$ps_status.id_order_state}">{$ps_status.name}</option>
									{/foreach}
								</select>
							</div>
							<div class="col-lg-1 col-md-1 col-sm-1"></div>
							<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
								<label class="control-label">{l s='SalesForce Order Status'
									mod='salesforceconnector'}</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
								<select name="sf_status">
									{foreach $sf_status_list as $sf_status}
									<option value="{$sf_status.value}">{$sf_status.name}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>
					<div class="panel-footer">
						<a href="{$link->getAdminLink('AdminSalesForceMapOrderDetails')}" class="btn btn-default">
							<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
						</a>
						<button type="submit" name="submit_status_map" class="btn btn-default pull-right"
							id="submit_status_map">
							<i class="process-icon-save"></i> {l s='Save Status Map' mod='salesforceconnector'}
						</button>
					</div>
				</div>
				{/block}
			</div>
		</div>
	</form>
	{else if isset($changeOrderFieldMap)}
	<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal"
		method="post" enctype="multipart/form-data">
		<div class="wk_add_conf">
			<div class="wk_form_bulk_to_ebay">
				{block name="fieldset"}
				<div class="panel">
					{block name="legend"}
					<div class="panel-heading">
						<i class="icon-arrows-alt"></i> {l s='Map Order Fields' mod='salesforceconnector'}
					</div>
					{/block}
					<div class="panel-body">
						<div class="row">
							<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
								<label class="control-label">{l s='Prestashop Order Field'
									mod='salesforceconnector'}</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
								<select name="ps_field">
									{foreach $ps_fields_list as $ps_field}
									<option value="{$ps_field.Field}">{$ps_field.Field} [{$ps_field.Type}]</option>
									{/foreach}
								</select>
							</div>
							<div class="col-lg-1 col-md-1 col-sm-1"></div>
							<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
								<label class="control-label">{l s='SalesForce Order Field'
									mod='salesforceconnector'}</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
								<select name="sf_field">
									{foreach $sf_field_list as $sf_field}
									<option value="{$sf_field.value}">{$sf_field.name}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>
					<div class="panel-footer">
						<a href="{$link->getAdminLink('AdminSalesForceMapOrderDetails')}" class="btn btn-default">
							<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
						</a>
						<button type="submit" name="submit_order_field_map" class="btn btn-default pull-right"
							id="submit_order_field_map">
							<i class="process-icon-save"></i> {l s='Save Field Map' mod='salesforceconnector'}
						</button>
					</div>
				</div>
				{/block}
			</div>
		</div>
	</form>
	{else if isset($change_default_shipping_method)}
	<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal"
		method="post" enctype="multipart/form-data">
		<div class="wk_add_conf">
			<div class="wk_form_bulk_to_ebay">
				{block name="fieldset"}
				<div class="panel">
					{block name="legend"}
					<div class="panel-heading">
						<i class="icon-truck"></i> {l s='Prestashop Carrier List' mod='salesforceconnector'}
					</div>
					{/block}
					<div class="panel-body">
						{if isset($carrier_list)}
						<div class="row">
							<div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
								<label class="control-label pull-right">{l s='Select Carrier:'
									mod='salesforceconnector'}</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
								<select name="defaultCarrier">
									{foreach $carrier_list as $carrier}
									<option value="{$carrier.id_carrier}">{$carrier.name}</option>
									{/foreach}
								</select>
							</div>
						</div>
						{else}
						<div class="alert alert-warning">{l s='No carrier found.' mod='salesforceconnector'}</div>
						{/if}
					</div>
					<div class="panel-footer">
						<a href="{$link->getAdminLink('AdminSalesForceMapOrderDetails')}" class="btn btn-default">
							<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
						</a>
						<button type="submit" name="submit_default_carrier" class="btn btn-default pull-right"
							id="submit_default_carrier">
							<i class="process-icon-save"></i> {l s='Save' mod='salesforceconnector'}
						</button>
					</div>
				</div>
				{/block}
			</div>
		</div>
	</form>
	{else if isset($change_default_payment_method)}
	<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal"
		method="post" enctype="multipart/form-data">
		<div class="wk_add_conf">
			<div class="wk_form_bulk_to_ebay">
				{block name="fieldset"}
				<div class="panel">
					{block name="legend"}
					<div class="panel-heading">
						<i class="icon-money"></i> {l s='Prestashop Payment Method List' mod='salesforceconnector'}
					</div>
					{/block}
					<div class="panel-body">
						{if isset($payment_method_list)}
						<div class="row">
							<div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
								<label class="control-label pull-right">{l s='Select Payment Method'
									mod='salesforceconnector'}</label>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
								<select name="default_payment_method">
									{foreach $payment_method_list as $payment_method}
									<option value="{$payment_method.name}">{$payment_method.displayname}</option>
									{/foreach}
								</select>
							</div>
						</div>
						{else}
						<div class="alert alert-warning">{l s='No payment method found.' mod='salesforceconnector'}
						</div>
						{/if}
					</div>
					<div class="panel-footer">
						<a href="{$link->getAdminLink('AdminSalesForceMapOrderDetails')}" class="btn btn-default">
							<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
						</a>
						<button type="submit" name="submit_default_payment_method" class="btn btn-default pull-right"
							id="submit_default_payment_method">
							<i class="process-icon-save"></i> {l s='Save' mod='salesforceconnector'}
						</button>
					</div>
				</div>
				{/block}
			</div>
		</div>
	</form>
	{else}
	<div class="row">
		<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-truck"></i>
					<label class="control-label">
						<span title="" data-html="true" data-toggle="tooltip" class="label-tooltip"
							data-original-title="{l s='Default shipping Carrier for Order(s) which will synchronize from SalesForce to Prestashop.' mod='salesforceconnector'}">{l
							s='Default Shipping Carrier' mod='salesforceconnector'}</span>
					</label>
					<div class="panel-heading-action" style="position: absoulte; top: 1px">
						<a href=" {$current}&amp;change_default_shipping_method=1&amp;token={$token}"
							class="btn btn-default">
							<i class="icon-edit"></i>
							{l s='Edit' mod='salesforceconnector'}
						</a>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="row">
						<label class="control-label col-lg-4">
							{l s='Shipping Carrier:' mod='salesforceconnector'}
						</label>
						<div class="col-lg-6">
							<p class="form-control-static">
								{if isset($defaultCarrier)}
								{$defaultCarrier}
								{else}
								{l s='Not Found' mod='salesforceconnector'}
								{/if}
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-money"></i>
					<label class="control-label">
						<span title="" data-html="true" data-toggle="tooltip" class="label-tooltip"
							data-original-title="{l s='Default payment method for Order(s) which will synchronize from SalesForce to Prestashop.' mod='salesforceconnector'}">{l
							s='Payment Method Name' mod='salesforceconnector'} :</span>
					</label>
					<div class="panel-heading-action" style="position: absoulte; top: 1px">
						<a href="{$current}&amp;change_default_payment_method=1&amp;token={$token}"
							class="btn btn-default">
							<i class="icon-edit"></i>
							{l s='Edit' mod='salesforceconnector'}
						</a>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="row">
						<label class="control-label col-lg-4">{l s='Payment Method' mod='salesforceconnector'} :</label>
						<div class="col-lg-6">
							<p class="form-control-static">
								{if $default_apyment_method != NULL}
								{$default_apyment_method}
								{else}
								{l s='Not Found' mod='salesforceconnector'}
								{/if}
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-time"></i>
					<label class="control-label">
						<span title="" data-html="true" data-toggle="tooltip" class="label-tooltip"
							data-original-title="{l s='When you synchronize order from SalesForce to Prestashop, Order status will be updated according to the set status mapping.' mod='salesforceconnector'}">{l
							s='Order Status Map' mod='salesforceconnector'}</span>
					</label>
					<div class="panel-heading-action" style="position: static;">
						<a href="{$current}&amp;changeOrderStatusMap=1&amp;token={$token}" class="btn btn-default">
							<i class="icon-plus"></i>
							{l s='Add New Map' mod='salesforceconnector'}
						</a>
					</div>
				</div>
				<div class="table-responsive-row clearfix">
					<table class="table wk_salesforce_products_mapping">
						<thead>
							<tr class="row">
								<th class="col-lg-6">
									<span class="title_box">{l s='Prestashop Status' mod='salesforceconnector'}</span>
								</th>
								<th class="col-lg-6 ">
									<span class="title_box">{l s='SalesForce Status' mod='salesforceconnector'}</span>
								</th>
							</tr>
						</thead>
						<tbody>
							{if $WK_SALESFORCE_ORDER_STATUS_MAP != NULL}
							{foreach $WK_SALESFORCE_ORDER_STATUS_MAP as $status_map}
							<tr class="row">
								<td class="col-lg-6">{$status_map.ps_status_name}</td>
								<td class="col-lg-6 ">
									<span>{$status_map.sf_status}</span>
									<button type="button" status-val="{$status_map.sf_status}"
										class="status_map_delete btn btn-default pull-right">
										<i class="icon-trash"></i>
										{l s='Delete' mod='salesforceconnector'}
										</a>
								</td>
							</tr>
							{/foreach}
							{else}
							<tr class="row">
								<td colspan="2" class="col-lg-12 text-center">{l s='No map found.'
									mod='salesforceconnector'}</td>
							</tr>
							{/if}
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-time"></i>
					<label class="control-label">
						<span title="" data-html="true" data-toggle="tooltip" class="label-tooltip"
							data-original-title="{l s='When you synchronize orders from SalesForce to Prestashop, orders fields will be updated according to the set field mapping.' mod='salesforceconnector'}">{l
							s='Order Fields Mapping' mod='salesforceconnector'}</span>
					</label>
					<div class="panel-heading-action" style="position: static;">
						<a href=" {$current}&amp;changeOrderFieldMap=1&amp;token={$token}" class="btn btn-default">
							<i class="icon-plus"></i>
							{l s='Add New Map' mod='salesforceconnector'}
						</a>
					</div>
				</div>
				<div class="table-responsive-row clearfix">
					<table class="table wk_salesforce_products_mapping">
						<thead>
							<tr class="row">
								<th class="col-lg-6 text-center">
									<span class="title_box">{l s='Prestashop Fields' mod='salesforceconnector'}</span>
								</th>
								<th class="col-lg-6 text-center">
									<span class="title_box">{l s='SalesForce Fields' mod='salesforceconnector'}</span>
								</th>
							</tr>
						</thead>
						<tbody>
							{if $WK_SALESFORCE_ORDER_FIELD_MAP != NULL}
							{foreach $WK_SALESFORCE_ORDER_FIELD_MAP as $field_map}
							<tr class="row">
								<td class="col-lg-6 text-center">{$field_map.ps_field}</td>
								<td class="col-lg-6 text-center">
									<span>{$field_map.sf_field}</span>
									<button type="button" status-val="{$field_map.sf_field}"
										class="order_map_delete btn btn-default pull-right">
										<i class="icon-trash"></i>
										{l s='Delete' mod='salesforceconnector'}
										</a>
								</td>
							</tr>
							{/foreach}
							{else}
							<tr class="row">
								<td colspan="2" class="col-lg-12 text-center">{l s='No map found.'
									mod='salesforceconnector'}</td>
							</tr>
							{/if}
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	{/if}

	<script>
		var alert_msg = "{l s='Delete selected item?' mod='salesforceconnector'}";
		$(document).ready(function () {
			$(document).on('click', '.status_map_delete', function () {
				var sf_status = $(this).attr('status-val');
				if (confirm(alert_msg)) {
					window.location.href = "{$current}&delete_status_map=1&sf_status=" + sf_status +
						"&token={$token}";
				}
			});
			$(document).on('click', '.order_map_delete', function () {
				var sf_field = $(this).attr('status-val');
				if (confirm(alert_msg)) {
					window.location.href = "{$current}&delete_field_map=1&sf_field=" + sf_field +
						"&token={$token}";
				}
			});
		});
	</script>