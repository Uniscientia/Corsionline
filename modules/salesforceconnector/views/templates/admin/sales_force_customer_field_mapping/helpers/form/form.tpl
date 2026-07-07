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
*  @author    Webkul IN <support@webkul.com>
*  @copyright 2010-2022 Webkul IN
*  @license   https://store.webkul.com/license.html
*}

{if isset($customerFieldMap)}
	<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal" method="post" enctype="multipart/form-data">
		<div class="wk_add_conf">
			<div class="wk_form_bulk_to_ebay">
				{block name="fieldset"}
					<div class="panel">
						{block name="legend"}
							<div class="panel-heading">
								<i class="icon-arrows-alt"></i> {l s='Map Customer Fields' mod='salesforceconnector'}
							</div>
						{/block}
						<div class="panel-body">
							<div class="row">
								<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
									<label class="control-label">{l s='Prestashop Address Field' mod='salesforceconnector'}</label>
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
									<label class="control-label">{l s='SalesForce Contact Field' mod='salesforceconnector'}</label>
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
							<a href="{$link->getAdminLink('AdminSalesForceCustomerFieldMapping')}" class="btn btn-default">
								<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
							</a>
							<button type="submit" name="submit_customer_field_map" class="btn btn-default pull-right" id="submit_customer_field_map">
								<i class="process-icon-save"></i> {l s='Save Field Map' mod='salesforceconnector'}
							</button>
						</div>
					</div>
				{/block}
			</div>
		</div>
	</form>
{elseif isset($customerAccountFieldMap)}
	<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal" method="post" enctype="multipart/form-data">
		<div class="wk_add_conf">
			<div class="wk_form_bulk_to_ebay">
				{block name="fieldset"}
					<div class="panel">
						{block name="legend"}
							<div class="panel-heading">
								<i class="icon-arrows-alt"></i> {l s='Map Customer Fields' mod='salesforceconnector'}
							</div>
						{/block}
						<div class="panel-body">
							<div class="row">
								<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
									<label class="control-label">{l s='Prestashop Customer Field' mod='salesforceconnector'}</label>
								</div>
								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
									<select name="ps_account_field">
										{foreach $ps_fields_list as $ps_field}
											<option value="{$ps_field.Field}">{$ps_field.Field} [{$ps_field.Type}]</option>
										{/foreach}
									</select>
								</div>
								<div class="col-lg-1 col-md-1 col-sm-1"></div>
								<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
									<label class="control-label">{l s='SalesForce Account Field' mod='salesforceconnector'}</label>
								</div>
								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
									<select name="sf_account_field">
										{foreach $sf_field_list as $sf_field}
											<option value="{$sf_field.value}">{$sf_field.name}</option>
										{/foreach}
									</select>
								</div>
							</div>
						</div>
						<div class="panel-footer">
							<a href="{$link->getAdminLink('AdminSalesForceCustomerFieldMapping')}" class="btn btn-default">
								<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
							</a>
							<button type="submit" name="submit_customer_account_field_map" class="btn btn-default pull-right" id="submit_customer_account_field_map">
								<i class="process-icon-save"></i> {l s='Save Field Map' mod='salesforceconnector'}
							</button>
						</div>
					</div>
				{/block}
			</div>
		</div>
	</form>
{else}
	{if SALESFORCE_ORG==B}
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="panel">
					<div class="panel-heading">
						<i class="icon-time"></i>
						<label class="control-label">
							<span title="" data-html="true" data-toggle="tooltip" class="label-tooltip" data-original-title="{l s='When you synchronize Customer Address from Prestashop to Salesforce, Contact fields will be updated according to the set field mapping.' mod='salesforceconnector'}">{l s='Customer Address to Salesforce Contact Fields Mapping' mod='salesforceconnector'}</span>
						</label>
						<div class="panel-heading-action" style="position: static; top: 15px">
							<a href="{$current}&amp;customerFieldMap=1&amp;token={$token}" class="btn btn-default">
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
										<span class="title_box">{l s='Prestashop Address Fields' mod='salesforceconnector'}</span>
									</th>
									<th class="col-lg-6 text-center">
										<span class="title_box">{l s='SalesForce Contact Fields' mod='salesforceconnector'}</span>
									</th>
								</tr>
							</thead>
							<tbody>
								{if $WK_SALESFORCE_CUSTOMER_FIELD_MAP != NULL}
									{foreach $WK_SALESFORCE_CUSTOMER_FIELD_MAP as $field_map}
										<tr class="row">
											<td class="col-lg-6 text-center">{$field_map.ps_field}</td>
											<td class="col-lg-6 text-center">
												<span>{$field_map.sf_field}</span>
												<button type="button" status-val="{$field_map.sf_field}" class="status_map_delete btn btn-default pull-right">
													<i class="icon-trash"></i>
													{l s='Delete' mod='salesforceconnector'}
												</a>
											</td>
										</tr>
									{/foreach}
								{else}
									<tr class="row">
										<td colspan="2" class="col-lg-12 text-center">{l s='No map found.' mod='salesforceconnector'}</td>
									</tr>
								{/if}
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	{/if}
	<div class="row">
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-time"></i>
					<label class="control-label">
						<span title="" data-html="true" data-toggle="tooltip" class="label-tooltip" data-original-title="{l s='When you synchronize Customer from Prestashop to Salesforce Account fields will be updated according to the set field mapping.' mod='salesforceconnector'}">{l s='Customer to Salesforce Account Fields Mapping' mod='salesforceconnector'}</span>
					</label>
					<div class="panel-heading-action" style="position: static; top: 15px">
						<a href="{$current}&amp;customerAccountFieldMap=1&amp;token={$token}" class="btn btn-default">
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
									<span class="title_box"><u>{l s='Prestashop Customer Fields' mod='salesforceconnector'}</u></span>
								</th>
								<th class="col-lg-6 text-center">
									<span class="title_box"><u>{l s='SalesForce Account Fields' mod='salesforceconnector'}</u></span>
								</th>
							</tr>
						</thead>
						<tbody>
							{if $WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP != NULL}
								{foreach $WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP as $field_map}
									<tr class="row">
										<td class="col-lg-6 text-center">{$field_map.ps_field}</td>
										<td class="col-lg-6 text-center">
											<span>{$field_map.sf_field}</span>
											<button type="button" status-vall="{$field_map.sf_field}" class="status_account_map_delete btn btn-default pull-right">
												<i class="icon-trash"></i>
												{l s='Delete' mod='salesforceconnector'}
											</a>
										</td>
									</tr>
								{/foreach}
							{else}
								<tr class="row">
									<td colspan="2" class="col-lg-12 text-center">{l s='No map found.' mod='salesforceconnector'}</td>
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
	$(document).ready(function(){
		$(document).on('click', '.status_map_delete', function(){
			var sf_field = $(this).attr('status-val');
			if (confirm(alert_msg)) {
				window.location.href = "{$current}&delete_field_map=1&sf_field="+sf_field+"&token={$token}";
			}
		});
		$(document).on('click', '.status_account_map_delete', function(){
			var sf_field = $(this).attr('status-vall');
			if (confirm(alert_msg)) {
				window.location.href = "{$current}&delete_account_field_map=1&sf_field="+sf_field+"&token={$token}";
			}
		});
	});
</script>