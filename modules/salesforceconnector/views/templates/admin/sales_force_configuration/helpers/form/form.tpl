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

<style type="text/css">
.wk_loader{
	margin: 0 auto;
	width: 24px;
	height: 24px;
	text-align:center;
	background-image: url("{$psImgDir}loader.gif");
	background-repeat: no-repeat;
	background-position: right center;
}
.wk_loader1{
	width: 24px;
	height: 24px;
	background-image: url("{$psImgDir}loader.gif");
	background-repeat: no-repeat;
	margin:0 auto;
}
.wk_success_img{
	float: right;
	width: 16px;
	height: 16px;
	background-image: url("{$psImgDir}admin/tick.png");
	background-repeat: no-repeat;
	background-position: right center;
}
#conf_details_client{
	text-align:center;
}
.sfConfigValue{
	display:inline;
}
.sfConfiglabel{
	display:inline-block;
}
.tabview{
	display:inline;
	padding: 10px;
}
</style>
{* <div class="wk_loader"></div> *}
{assign var="isPersonOrg" nofilter value=Configuration::get('WK_SALESFORCE_PERSON_RECORD_TYPE')}
{* {print_r($isPersonOrg)} *}
<div class="row">
	<div class="col-lg-12">
		<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal" method="post" enctype="multipart/form-data" accept-charset="UTF-8,ISO-8859-1,UTF-16">
			<div id="configuration_fieldset_api" class="panel">
				<div class="panel-heading">
					<i class="icon-key"></i>
					{l s='API Settings' mod='salesforceconnector'}
				</div>
				<div class="form-wrapper">
				
					<div class="form-group">
						<div id="conf_id_WK_SALESFORCE_CONNECT">
							{assign var="sfTokenData" nofilter value=Configuration::get('WK_SALESFORCE_TOKEN_DATA')}
							{if isset($sfTokenData) && !empty($sfTokenData)}

							{assign var="sfOrgData" nofilter value=Configuration::get('WK_SALESFORCE_ORG_DETAILS')}
							{assign var="sfOrgDataD" value=$sfOrgData|json_decode:1}
							
							{assign var="sfTokenDataD" value=$sfTokenData|json_decode:1} 
							
							{assign var="sfRefreshToken" value=$sfTokenDataD.refresh_token}						
							{assign var="sfInstanceUrl" value=$sfTokenDataD.instance_url}
							{else}
								{assign var="sfRefreshToken" value=''}					
								{assign var="sfInstanceUrl" value=''}
							{/if}									
							<div class="form-wrapper">
								<table class="table" style="text-align:center" >
									{if isset($sfTokenDataD.refresh_token)}
									<tr>
										<td>
											<label class="control-label ">
												<span data-html="true" data-original-title="{l s='Select WSDL file' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Salesforce Organization ID111' mod='salesforceconnector'}">
													{l s='Organization ID' mod='salesforceconnector'}
												</span>
											</label>
										</td>
										<td>{$sfOrgDataD['org_id']}</td>
									</tr>
									<tr>
										<td><label class="control-label ">
												<span data-html="true" data-original-title="{l s='Select WSDL file' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Salesforce User Info' mod='salesforceconnector'}">
													{l s='Name' mod='salesforceconnector'}
												</span>
											</label></td>
										<td>{$sfOrgDataD['name']}</td>
									</tr>
									<tr>
										<td><label class="control-label ">
												<span data-html="true" data-original-title="{l s='Select WSDL file' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Salesforce User Email' mod='salesforceconnector'}">
													{l s='Email' mod='salesforceconnector'}
												</span>
											</label></td>
										<td>{$sfOrgDataD['email']}</td>
									</tr>
									<tr>
										<td><label class="control-label ">
												<span data-html="true" data-original-title="{l s='Select WSDL file' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Salesforce Username' mod='salesforceconnector'}">
													{l s='Username' mod='salesforceconnector'}
												</span>
											</label></td>
										<td>{$sfOrgDataD['username']}</td>
									</tr>
									{else}
									{/if}
									<tr >
										<td style="text-align:center" colspan="2">
											{if isset($sfTokenDataD.refresh_token)}
									<div class="col-lg-12">
										<input type="hidden" class="sfRefreshToken" value='{$sfRefreshToken}'/>
										<input type="hidden" class="sfInstanceUrl" value='{$sfInstanceUrl}'/>
										<br><hr>
										<button type="button" data-toggle="modal" data-target="#exampleModal" onclick="deactivateConnection('P')" id="sfConnect" class="btn btn-primary intializeP">{l s='Disconnect Salesforce Org' mod='salesforceconnector'}</button>

										<button type="button" onclick="resetMapping()" id="sfConnect" class="btn btn-primary resetMapping">{l s='Reset All Mapping' mod='salesforceconnector'}</button>

										<button type="button" id="deleteLogs" class="btn btn-primary deleteLogs">{l s='Delete Logs' mod='salesforceconnector'}</button>

									</div>
									{else}
									<div class="col-lg-10">
										<button type="button" onclick="initilaizeConnection('P')" id="sfConnect" class="btn intializeP">{l s='Connect Salesforce Production' mod='salesforceconnector'}</button>
										<button type="button" onclick="initilaizeConnection('S')" class="btn intializeS">{l s='Connect Salesforce Sandbox' mod='salesforceconnector'}</button>

									</div>
									{/if}
										</td>
									</tr>
								</table>
							</div>							
						</div>
					</div>
				</div>
				<div class="panel-footer">
					<button name="apisettings" class="btn btn-default pull-right" type="submit">
						<i class="process-icon-save"></i>
						{l s='Save' mod='salesforceconnector'}
					</button>
				</div>
			</div>
			
			{if isset($isPersonOrg) && !empty($isPersonOrg) && SALESFORCE_ORG==B && isset($sfTokenDataD.refresh_token) && $sfTokenDataD.refresh_token}
				<div class="alert alert-danger">{l s=' Org Mismatch Error: :   Person account is enabled in the connected org, please use a non-person account org or install Person Account version of Webkul Woocommerce Salesforce Connector' mod='salesforceconnector'}</div>	
				{assign var="disableSetting" nofilter value=false}
			{else}		
				{assign var="disableSetting" nofilter value=true}
			{/if}
			{if isset($isPersonOrg)  && empty($isPersonOrg)  && SALESFORCE_ORG==P && isset($sfTokenDataD.refresh_token) && $sfTokenDataD.refresh_token}
				{* <div class="alert alert-danger">{l s=' Org Mismatch Error: :  Person account is not enabled in the connected org, please use a person account org' mod='salesforceconnector'}</div> *}
				{assign var="disableSetting" nofilter value=true}
			{else}		
				{assign var="disableSetting" nofilter value=true}
			{/if}
			{if isset($disableSetting) && $disableSetting && isset($sfTokenDataD.refresh_token) && $sfTokenDataD.refresh_token}
				{if isset($folders) && isset($priceBooks)}
				{else}
						<div class="alert alert-danger">{l s='Error : Create Pricebook or check installed App on salesforce for Folder value.' mod='salesforceconnector'}</div>
				{/if}
				<div id="configuration_fieldset_settings" class="panel">
					<div class="panel-heading">
						<i class="icon-AdminTools"></i>
						{l s='Settings' mod='salesforceconnector'}
					</div>
					<ul class="nav nav-tabs">
						<li><a href="#configOptions" data-toggle="tab">Configuration Options</a></li>
						<li><a href="#userMappingFields" data-toggle="tab">Default User Mapping Fields</a></li>
						<li><a href="#productMappingFields" data-toggle="tab">Default Product Mapping Fields</a></li>
						<li><a href="#orderMappingFields" data-toggle="tab">Default Order Mapping Fields</a></li>
					</ul>
					<div class="tab-content panel">
						<div id="configOptions" class="tab-pane active">
							<div class="well well-sm">
								<a class="btn btn-primary" href="{$link->getAdminLink('AdminSalesForceConfiguration')}&refreshAPI=1&client=1">
									{l s='Click here' mod='salesforceconnector'}
								</a>
								{if SALESFORCE_ORG==P}
									{l s=' to refresh Folder, Price book and Salesforce person record types.' mod='salesforceconnector'}
									{l s=' Select and Save Salesforce person record types.' mod='salesforceconnector'}
								{else}
									{l s=' to refresh Folder, Price book.' mod='salesforceconnector'}
								
								{/if}
								
							</div>
						
							<div class="form-wrapper">
								<div class="form-group" id="save_image_in_folder">
									<div id="conf_id_account_creation">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If you select Real time your contact us data will synchronized in real time when any visitor will contact.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If you select Yes your images will be saved as file at salesforce end.' mod='salesforceconnector'}">
											{l s='Sync Category/Product Thumbnail Image to Files' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $wksf_save_images_in_file == 1} checked="checked" {/if} value="1" id="saveImageinFile_on" name="saveImageinFile">
												<label class="radioCheck" for="saveImageinFile_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $wksf_save_images_in_file == 0} checked="checked" {/if} value="0" id="saveImageinFile_off" name="saveImageinFile">
												<label class="radioCheck" for="saveImageinFile_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_folder">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='Select folder to upload image' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Select Salesforce folder to upload image on export' mod='salesforceconnector'}">
											{l s='Select Folder' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<select id="folder" name="folder" class="form-control fixed-width-xxl ">
											{if isset($folders)}
												{foreach from=$folders item=folder}
													<option value="{$folder.id}" {if $folder.active == 1} selected="selected" {/if}>{$folder.name}</option>
												{/foreach}
											{/if}
											</select>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='Select a Salesforce Pricebook to sync product prices into' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Select a Salesforce Pricebook to sync product prices into' mod='salesforceconnector'}">
											{l s='Select Price Book' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<select id="price_book" name="price_book" class="form-control fixed-width-xxl ">
											{if isset($priceBooks)}
												{foreach from=$priceBooks item=price_book}
													<option value="{$price_book.id}" {if $price_book.active == 1} selected="selected" {/if}>{$price_book.name}</option>
												{/foreach}
											{/if}
											</select>
										</div>
									</div>
								</div>

								{if isset($updateStandardPricebook)}
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If category sync set to real time, then category will be created or updated on salesforce whenever new category is created or updated.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If Set to Yes, then Standard Salesforce Pricebook will also be updated along with Selected Pricebook in the Select Pricebook Field. This helps in maintaining updated prices value in Standard Pricebook.' mod='salesforceconnector'}">
											{l s='Update Standard Pricebook' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
											
												<input type="radio" {if $updateStandardPricebook == 1} checked="checked" {/if} value="1" id="updateStandardPricebook_on" name="updateStandardPricebook">
												<label class="radioCheck" for="updateStandardPricebook_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $updateStandardPricebook == 0} checked="checked" {/if} value="0" id="updateStandardPricebook_off" name="updateStandardPricebook">
												<label class="radioCheck" for="updateStandardPricebook_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											
											</span>
										</div>
									</div>
								</div>
								{/if}
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='Select address from where we can get company name to update account' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Select address from where we can get company name to update account' mod='salesforceconnector'}">
											{l s='Select Address to Update Company Name' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<select id="WK_SALESFORCE_COMPANY_ADDRESS" name="WK_SALESFORCE_COMPANY_ADDRESS" class="form-control fixed-width-xxl ">
												<option value="1" {if $WK_SALESFORCE_COMPANY_ADDRESS == 1} selected="selected" {/if}>
												{l s='Delivery Address' mod='salesforceconnector'}</option>
												<option value="2" {if $WK_SALESFORCE_COMPANY_ADDRESS == 2} selected="selected" {/if}>
												{l s='Billing Address' mod='salesforceconnector'}</option>
											</select>
										</div>
									</div>
								</div>					
												<!-- ddddd -->
								{if SALESFORCE_ORG==P}
									<div class="form-group" id="synch_individual_account">
										<div id="conf_id_account_creation">
											<label class="control-label col-lg-6 required">
												<span data-html="true" data-original-title="{l s='Select Record Type that you want the synced accounts to be associated with'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Select Record Type that you want the synced accounts to be associated with'}">
												{l s='Select Record Type' mod='salesforceconnector'}
												</span>
											</label>
											<div class="col-lg-6">
												<select id="personRecordTypeId" name="personRecordTypeId" class="form-control fixed-width-xxl ">
												{if $personRecordTypes}
													{foreach from=$personRecordTypes item=$personRecordType}				
														<option value={$personRecordType->Id} {if $personRecordType->Id == $wksfpersonRecordType} selected="selected" {/if}>
														{$personRecordType->Name}
														</option>
													{/foreach}
												{/if}
												</select>
											</div>
										</div>
									</div>
								{/if}
								{if SALESFORCE_ORG==B}
									<div class="form-group" id="synch_individual_account">
										<div id="conf_id_account_creation">
											<label class="control-label col-lg-6 required">
												<span data-html="true" data-original-title="{l s='If Set to Yes, PrestaShop Customers will be synced as individual Salesforce Accounts' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If Set to Yes, PrestaShop Customers will be synced as individual Salesforce Accounts' mod='salesforceconnector'}">
												{l s='Sync all contacts to Individual Account' mod='salesforceconnector'}
												</span>
											</label>
											<div class="col-lg-6">
												<span class="switch prestashop-switch fixed-width-lg">
													<input type="radio" {if $wksf_sync_contact_to_individual == 1} checked="checked" {/if} value="1" id="synchAllContactToAccount_on" name="synchAllContactToAccount">
													<label class="radioCheck" for="synchAllContactToAccount_on">{l s='Yes' mod='salesforceconnector'}</label>
													<input type="radio" {if $wksf_sync_contact_to_individual == 0} checked="checked" {/if} value="0" id="synchAllContactToAccount_off" name="synchAllContactToAccount">
													<label class="radioCheck" for="synchAllContactToAccount_off">{l s='No' mod='salesforceconnector'}</label>
													<a class="slide-button btn"></a>
												</span>
											</div>
										</div>
									</div>
									
										<div class="form-group" id="synch_individual_account_id">
											<div id="conf_id_account_list">
												<label class="control-label col-lg-6 required">
													<span data-html="true" data-original-title="{l s='Enter Salesforce Account ID in which Prestashop registered customer will be synced' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Enter Salesforce Account ID in which Prestashop registered customer will be synced' mod='salesforceconnector'}">
													{l s='Salesforce Main Account' mod='salesforceconnector'}
													</span>
												</label>
												<div class="col-lg-6">	
												{if isset($wksf_sync_contact_to_individual_account_id)}
													<input id="WK_SALESFORCE_COMPANY_ADDRESS" type="text" class="form-control fixed-width-xxl " name="WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER" value = "{$wksf_sync_contact_to_individual_account_id}"/>
												{else}
													<input id="WK_SALESFORCE_COMPANY_ADDRESS" type="text" class="form-control fixed-width-xxl " name="WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER" value = ""/>	
												{/if}
																
												</div>
											</div>
										</div>
										<!-- For Guest user -->
									<div class="form-group">
										<div id="conf_id_account_list_for_guest">
											<label class="control-label col-lg-6 required">
												<span data-html="true" data-original-title="{l s='Enter AccountId in which you want to sync all prestashop guest user as contact' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='Enter AccountId in which you want to sync all prestashop guest user as contact' mod='salesforceconnector'}">
												{l s='Salesforce Guest Account' mod='salesforceconnector'}
												</span>
											</label>
											<div class="col-lg-6">	
												{if isset($wksf_sync_contact_to_account_id_for_guest)}
												<input id="WK_SALESFORCE_ACCOUNT_FOR_GUEST" type="text" class="form-control fixed-width-xxl " name="WK_SALESFORCE_ACCOUNT_FOR_GUEST" value = "{$wksf_sync_contact_to_account_id_for_guest}"/>
											{else}
												<input id="WK_SALESFORCE_ACCOUNT_FOR_GUEST" type="text" class="form-control fixed-width-xxl " name="WK_SALESFORCE_ACCOUNT_FOR_GUEST" value = ""/>	
											{/if}
																	
											<!--	<select id="WK_SALESFORCE_ACCOUNT_FOR_GUEST" name="WK_SALESFORCE_ACCOUNT_FOR_GUEST" class="form-control fixed-width-xxl ">
												{if $sfaccounts}			
														{foreach from=$sfaccounts item=$sfaccount}
															<option value={$sfaccount->Id} {if $sfaccount->Id == $wksf_sync_contact_to_account_id_for_guest} selected="selected" {/if}>{$sfaccount->Name}</option>
														{/foreach}
													{/if}
												</select> -->
											</div>
										</div>
									</div>
								{/if}
									
								<!--ffff -->
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If you select Yes lead will be created for Guest and Registered users.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If you select Yes lead will be created for Guest and Registered users' mod='salesforceconnector'}">
											{l s='Lead Creation for registered User' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $createLead == 1} checked="checked" {/if} value="1" id="createLead_on" name="createLead">
												<label class="radioCheck" for="createLead_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $createLead == 0} checked="checked" {/if} value="0" id="createLead_off" name="createLead">
												<label class="radioCheck" for="createLead_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div> 
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If you select Real time your contact us data will synchronized in real time when any visitor will contact.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If you select Yes your contact us data will be synchronized in real time when any visitor submit contact us form.' mod='salesforceconnector'}">
											{l s='Synchronize Product in Real Time' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $syncProd == 1} checked="checked" {/if} value="1" id="syncProd_on" name="syncProd">
												<label class="radioCheck" for="syncProd_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $syncProd == 0} checked="checked" {/if} value="0" id="syncProd_off" name="syncProd">
												<label class="radioCheck" for="syncProd_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If you select Real time your contact us data will synchronized in real time when any visitor will contact.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If you select Yes your contact us data will be synchronized in real time when any visitor submit contact us form.' mod='salesforceconnector'}">
											{l s='Synchronize Lead in Real Time' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $synchLead == 1} checked="checked" {/if} value="1" id="synchLead_on" name="synchLead">
												<label class="radioCheck" for="synchLead_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $synchLead == 0} checked="checked" {/if} value="0" id="synchLead_off" name="synchLead">
												<label class="radioCheck" for="synchLead_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div>
									</div>
								</div>
								<div class="form-group" id="synch_customer_switch">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If set to Yes, Prestashop customer will be synced as Salesforce Account in real-time' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If set to Yes, Prestashop customer will be synced as Salesforce Account in real-time' mod='salesforceconnector'}">
											{l s='Synchronize Customer in Real Time' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $syncCustomer == 1} checked="checked" {/if} value="1" id="synch_customer_on" name="syncCustomer">
												<label class="radioCheck" for="synch_customer_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $syncCustomer == 0} checked="checked" {/if} value="0" id="synch_customer_off" name="syncCustomer">
												<label class="radioCheck" for="synch_customer_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div>
									</div>
								</div>
								<div class="form-group" id="synch_address_switch">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If address sync set to Yes, then  contact will be created or updated on salesforce for a customer whenever new address is created or updated.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If address sync set to Yes, then  contact will be created or updated on salesforce for a customer whenever new address is created.' mod='salesforceconnector'}">
											{l s='Synchronize Address in Real Time' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $syncAddress == 1} checked="checked" {/if} value="1" id="synch_address_on" name="syncAddress">
												<label class="radioCheck" for="synch_address_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $syncAddress == 0} checked="checked" {/if} value="0" id="synch_address_off" name="syncAddress">
												<label class="radioCheck" for="synch_address_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If category sync set to real time, then category will be created or updated on salesforce whenever new category is created or updated.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If category sync set to Yes, then category will be created or updated on salesforce whenever new category is created or updated.' mod='salesforceconnector'}">
											{l s='Synchronize Category in Real Time' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $syncCategory == 1} checked="checked" {/if} value="1" id="synch_category_on" name="syncCategory">
												<label class="radioCheck" for="synch_category_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $syncCategory == 0} checked="checked" {/if} value="0" id="synch_category_off" name="syncCategory">
												<label class="radioCheck" for="synch_category_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div>
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If Set to Yes, Related contract gets created or updated on order sync' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If Set to Yes, Related contract gets created or updated on order sync' mod='salesforceconnector'}">
											{l s='Create Contract' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $createContract == 1} checked="checked" {/if} value="1" id="createContract_on" name="createContract">
												<label class="radioCheck" for="createContract_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $createContract == 0} checked="checked" {/if} value="0" id="createContract_off" name="createContract">
												<label class="radioCheck" for="createContract_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div> 
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If Set to Yes, Order Invoice will be Synced to Notes and Attachment in Salesforce for Delivered Orders' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If Set to Yes, Order Invoice will be Synced to Notes and Attachment in Salesforce for Delivered Orders' mod='salesforceconnector'}">
											{l s='Sync Order Invoice as PDF' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $createPDF == 1} checked="checked" {/if} value="1" id="createPDF_on" name="createPDF">
												<label class="radioCheck" for="createPDF_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $createPDF == 0} checked="checked" {/if} value="0" id="createPDF_off" name="createPDF">
												<label class="radioCheck" for="createPDF_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div> 
									</div>
								</div>
								<div class="form-group">
									<div id="conf_id_price_book">
										<label class="control-label col-lg-6 required">
											<span data-html="true" data-original-title="{l s='If order sync set to real time, then order will be created or updated on salesforce whenever new order is created or updated.' mod='salesforceconnector'}" class="label-tooltip" data-toggle="tooltip" title="{l s='If order sync set to Yes, then order will be created or updated on salesforce whenever new order is created or updated.' mod='salesforceconnector'}">
											{l s='Synchronize Order in Real Time' mod='salesforceconnector'}
											</span>
										</label>
										<div class="col-lg-6">
											<span class="switch prestashop-switch fixed-width-lg">
												<input type="radio" {if $syncOrder == 1} checked="checked" {/if} value="1" id="synch_order_on" name="syncOrder">
												<label class="radioCheck" for="synch_order_on">{l s='Yes' mod='salesforceconnector'}</label>
												<input type="radio" {if $syncOrder == 0} checked="checked" {/if} value="0" id="synch_order_off" name="syncOrder">
												<label class="radioCheck" for="synch_order_off">{l s='No' mod='salesforceconnector'}</label>
												<a class="slide-button btn"></a>
											</span>
										</div>
									</div>
								</div>
							</div><!-- /.form-wrapper -->
							<div class="panel-footer">
								<button name="configsettings" class="btn btn-default pull-right" type="submit">
									<i class="process-icon-save"></i>
									{l s='Save' mod='salesforceconnector'}
								</button>
							</div>
							
						</div>
						<div id="userMappingFields" class="tab-pane">			
							{assign var=user_fields value=$UserFields|json_decode:1}	
							<table class="table">
								<tr>
									<td><h4>Salesforce Account/Contact Fields</h4></td>
									<td><h4>Prestashop Field</h4></td>
								</tr>			
							{foreach $user_fields as $ind=>$fields}
								<tr>
									<td>{$ind}</td>
									<td>{$fields}</td>
								</tr>
							{/foreach}
							</table>
							{* dcsdfcdf sdfsdfsdfqweqwe qwewqewqe mnjknjhj fcsedfsedfsffdfdff sdfsdfs
							dfffffffffffff dcsdfcdf sdfsdfsdfqweqwe qwewqewqe mnjknjhj fcsedfsedfsffdfdff sdfsdfs dfffffffffffff dcsdfcdf sdfsdfsdfqweqwe qwewqewqe mnjknjhj fcsedfsedfsffdfdff sdfsdfsdfffffffffffff dcsdfcdf sdfsdfsdfqweqwe qwewqewqe mnjknjhj fcsedfsedfsffdfdff sdfsdfsdfffffffffffff dcsdfcdf sdfsdfsdfqweqwe qwewqewqe mnjknjhj fcsedfsedfsffdfdff sdfsdfs *}
						</div>
						<div id="productMappingFields" class="tab-pane">
							
							{assign var=productfields value=$productFields|json_decode:1}					
							<table class="table">
								<tr>
									<td><h4>Salesforce Product Field</h4></td>
									<td><h4>Prestashop Field</h4></td>
								</tr>
							
							{foreach $productfields as $ind=>$fields}
								
								<tr>
									<td>{$ind}</td>
									<td>{$fields}</td>
								</tr>
							{/foreach}
							</table>
							
						</div>
						<div id="orderMappingFields" class="tab-pane">
							{assign var=orderfields value=$orderFields|json_decode:1}	
							<table class="table">
								<tr>
									<td><h4>Salesforce Order Field</h4></td>
									<td><h4>Prestashop Field</h4></td>
								</tr>
							{foreach $orderfields as $ind=>$fields}							
								<tr>
									<td>{$ind}</td>
									<td>{$fields}</td>
								</tr>
							{/foreach}
							</table>
							
						</div>
					</div>				
				</div>
			{/if}			
			
		</form>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Delete Configuration Values?
      </div>
      <div class="modal-footer">
        <button type="button" class="hidePopup btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="leaveConfig btn btn-primary">No</button>
		<button type="button" class="deleteConfig btn btn-primary">Yes</button>
      </div>
    </div>
  </div>
</div>

{assign var="wkUrl" value=$link->getAdminLink('AdminSalesForceConfiguration')}
{assign var="psImgDir" value=$psImgDir}
<script>
var wkAjaxUrl = '{$wkUrl}';
var refreshToken1 = '{$sfRefreshToken}';
var psImgDir = '{$psImgDir}';
jQuery("button[name='apisettings']").css('display','none');	
jQuery( "<div id='mpopup_overlay'></div>").appendTo("body");

tokenByUrl = wkAjaxUrl.split('token=');
if (refreshToken1){

	jQuery.ajax({
		url: "index.php?controller=AdminSalesForceConfiguration&token="+tokenByUrl[1],
		type : 'POST',
		async: false,
		dataType: "json",
		data: {
			ajax: "1",
			action : 'showWkModuleTabs',
		},
		success : function (resultt) {
			
        }
	})
	//jQuery("#subtab-AdminSalesForceMapOrderDetails").css("display", "block");
	//jQuery("#subtab-AdminSalesForceContactUsStatus").css("display", "block");
	//jQuery("#subtab-AdminSalesForceContactUs").css("display", "block");
	//jQuery("#subtab-AdminSalesForceCustomers").css("display", "block");
	//jQuery("#subtab-AdminSalesForceCategories").css("display", "block");
	//jQuery("#subtab-AdminSalesForceProducts").css("display", "block");
	//jQuery("#subtab-AdminSalesForceOrders").css("display", "block");
} else {
	jQuery.ajax({
		url: "index.php?controller=AdminSalesForceConfiguration&token="+tokenByUrl[1],
		type : 'POST',
		async: false,
		dataType: "json",
		data: {
			ajax: "1",
			action : 'hideWkModuleTabs',
		},
		success : function (resultt) {
			
        }
	});
	//jQuery("#subtab-AdminSalesForceMapOrderDetails").css("display", "none");
	//jQuery("#subtab-AdminSalesForceContactUsStatus").css("display", "none");
	//jQuery("#subtab-AdminSalesForceContactUs").css("display", "none");
	//jQuery("#subtab-AdminSalesForceCustomers").css("display", "none");
	//jQuery("#subtab-AdminSalesForceCategories").css("display", "none");
	//jQuery("#subtab-AdminSalesForceProducts").css("display", "none");
	//jQuery("#subtab-AdminSalesForceOrders").css("display", "none");
}

{literal}
var appConsumerKey = '3MVG9ZL0ppGP5UrDA7HyDFxtDHuTz5Z68bMAEeQUGDk1.j6VEl7dx6FRgqF_w.YICMegF5JBVOg9zl1tgvGEW';
var productionAuthUri = "https://login.salesforce.com/services/oauth2/authorize?response_type=code&client_id="+appConsumerKey+"&redirect_uri="+encodeURIComponent("https://eshopsync.com/connector/auth.php");
        
var sandboxAuthUri = "https://test.salesforce.com/services/oauth2/authorize?response_type=code&client_id="+appConsumerKey+"&redirect_uri="+encodeURIComponent("https://eshopsync.com/connector/auth.php");
function resetMapping()
{	
	tokenByUrl = wkAjaxUrl.split('token=');
	jQuery.ajax({
		url: "index.php?controller=AdminSalesForceConfiguration&token="+tokenByUrl[1],
		type : 'POST',
		async: false,
		dataType: "json",
		data: {
			ajax: "1",
			action : 'resetMappingFromPrestashop',
		},
		beforeSend:function(){
			$('#configuration_fieldset_api .panel-heading').after('<br/><span class="loadSpan"><span>Deleting Mapping From Prestashop ..</span><span class="wk_warning_load wk_loader1"></span></span>');
			$('.wk_loader1').css('background-image', 'url("'+psImgDir+'/loader.gif")');
			$('.wk_loader1').css('width', '24px');
			$('.wk_loader1').css('height', '24px');
			$('.wk_loader1').css('left', '25%');
			$('.wk_loader1').css('margin-top', '-10px');
			$('.wk_loader1').css('position', 'absolute');
			$('.wk_loader1').css('background-repeat', 'no-repeat');
			$('.wk_loader1').css('background-position', 'right center');
		},		
		success : function (resultt) {
			if (!jQuery('div').hasClass('mappingSetMsg')) {
				jQuery('#configuration_fieldset_api .panel-heading').after('<div class="alert alert-success mappingSetMsg">Mapping successfully reset.</div>');
			} else {
				
			}
			
			$('.loadSpan').remove();
        }
    });
}
function deactivateConnection( aa)
{
}
function initilaizeConnection(target) {
	
    if (target == 'P') {
        window.open(productionAuthUri, 'popup', 'width=600,height=600');
        window.connectionType = 'production';
    } else {
        window.open(sandboxAuthUri, 'popup', 'width=600,height=600');
        window.connectionType = 'sandbox';
    }
}
window.addEventListener('message', initSave);
function initSave(event) {
	
    if (event.origin == 'https://eshopsync.com') {
      
        var obj = {code: event.data, instance:window.connectionType};
		tokenByUrl = wkAjaxUrl.split('token=');
        //ajax hit for creating access token and other details
        jQuery.ajax({
			url: "index.php?controller=AdminSalesForceConfiguration&token="+tokenByUrl[1],
            type : 'POST',
			async: false,
				dataType: "json",
				data: {
					ajax: "1",
        
                obj : obj,
                // variable_2 : var2,
                action : 'ConnectOrg',
            },
			beforeSend:function(){				
				jQuery('#configuration_fieldset_api').append('<div class="wk_loader"></div>');
			},
            success : function (resultt) {   
			          
				if (resultt == 'connected') {	
							
					jQuery("button[name='apisettings']").click();
				} else if (resultt == 'error') {
					
					jQuery('#configuration_fieldset_api').append('<div class="alert alert-warning">Error in Connection</div>');
					jQuery('.wk_loader').remove();
				}
            }
        });
    }
}
	$(document).ready(function () {
		//var refreshToken1 = {$sfRefreshToken};
		var sync_customer_is_checked = $('#synch_customer_on').is(":checked");
		var sync_all_customer_individual_is_checked = $('#synchAllContactToAccount_on').is(":checked");
		var save_image_in_folder = $('#saveImageinFile_on').is(":checked");

		var is_checked;
		var start_date;
		var end_date;
		var date;
		var alertMsg = "Before changing the default currency, we strongly recommend that first you check currency on salesforce because any change will change product and order price according currency";
		$('#lead_to').datetimepicker();
		$('#lead_from').datetimepicker();
		$("#lead_to").datepicker("option", "dateFormat", "yy-mm-dd");
		$("#lead_from").datepicker("option", "dateFormat", "yy-mm-dd");

		$('.deleteConfig, .leaveConfig').on('click', function () {
			$('.hidePopup').click();

			if ($(this).hasClass('deleteConfig')) {
				deleteConfig = 1;
			}
			if ($(this).hasClass('leaveConfig')) {
				deleteConfig = 0;
			}
			resfreshToken1 = $('.sfRefreshToken').val();
			instanceUrl = $('.sfInstanceUrl').val();

			var data = {
				refreshToken: refreshToken1,
				instanceUrl: instanceUrl
			};
			tokenByUrl = wkAjaxUrl.split('token=');

			jQuery.ajax({
				url: "index.php?controller=AdminSalesForceConfiguration&token=" + tokenByUrl[1],
				type: 'POST',
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					obj: data,
					deleteConfig: deleteConfig,
					// variable_2 : var2,
					action: 'disConnectApp',
				},
				beforeSend: function () {
					jQuery('body').append('<div class="wk_loader"></div>');
				},
				error: function (result) {

				},
				success: function (resultt) {
					if (resultt == 'revoked') {
						location.reload();
					}
				}
			});
		});

		if (sync_customer_is_checked == false) {
			$('#synch_address_switch').slideUp();
		} else {
			$('#synch_address_switch').slideDown();
		}

		if (sync_all_customer_individual_is_checked == true) {
			$('#synch_individual_account_id').slideUp();
		} else {
			$('#synch_individual_account_id').slideDown();
		}

		if (save_image_in_folder == true) {
			$('#conf_id_folder').slideUp();
		} else {
			$('#conf_id_folder').slideDown();
		}

		$('#save_image_in_folder').click(function () {
			sync_all_customer_individual_is_checked = $('#saveImageinFile_on').is(":checked");
			if (sync_all_customer_individual_is_checked == true) {
				$('#conf_id_folder').slideUp();
			} else {
				$('#conf_id_folder').slideDown();
			}
		});

		$('#synch_individual_account').click(function () {
			sync_all_customer_individual_is_checked = $('#synchAllContactToAccount_on').is(":checked");
			if (sync_all_customer_individual_is_checked == true) {
				$('#synch_individual_account_id').slideUp();
			} else {
				$('#synch_individual_account_id').slideDown();
			}
		});

		$('#synch_customer_switch').click(function () {
			sync_customer_is_checked = $('#synch_customer_on').is(":checked");
			if (sync_customer_is_checked == false) {
				$('#synch_address_switch').slideUp();
			} else {
				$('#synch_address_switch').slideDown();
			}
		});

		$('#select_all_lead').on('click', function () {
			if ($(this).is(":checked")) {
				$(".lead_checkbox").prop('checked', 'checked');
			} else {
				$(".lead_checkbox").removeProp('checked');
			}
		});

		function showMessageDone(s, f, totalProducts) {
			$(".wk_warning").hide();
			$(".alert-info").show();
			var message_info = "{l s='Total ' js=1 mod='salesforceconnector'}" + totalProducts + "{l s=' contact us was syncronized.' js=1 mod='salesforceconnector'}";
			$(".wk_product_msg_top_info").append(message_info);
			$(".wk_product_msg").append(message_info);

			$(".alert-success").show();
			var message_success = s + "{l s=' contact us have been syncronized successfully.' js=1 mod='salesforceconnector'}";
			$(".wk_product_msg_top_success").append(message_success);
			$(".wk_product_msg").append(message_success);

			$(".alert-danger").show();
			var message_failed = f + "{l s=' contact us failed to syncronized.' js=1 mod='salesforceconnector'}";
			$(".wk_product_msg_top_failed").append(message_failed);
			$(".wk_product_msg").append(message_failed);
		}

		$("#contact_us_filter").on("click", function () {
			start_date = $('#lead_from').val().trim();
			end_date = $('#lead_to').val().trim();

			if (start_date && end_date) {
				$("#reset_btn").show();
				start_date += ':00';
				end_date += ':00';
				$(".contact_us_date").each(function () {
					date = $(this).text().trim();
					if (date < start_date || date > end_date) {
						$(this).siblings(':first-child').children(':first-child').removeClass('lead_checkbox');
						$(this).parent().hide();
					}
				});
			} else if (start_date && !end_date) {
				$("#reset_btn").show();
				start_date += ':00';
				$(".contact_us_date").each(function () {
					date = $(this).text().trim();
					if (date < start_date) {
						$(this).siblings(':first-child').children(':first-child').removeClass('lead_checkbox');
						$(this).parent().hide();
					}
				});
			} else if (!start_date && end_date) {
				$("#reset_btn").show();
				end_date += ':00';
				$(".contact_us_date").each(function () {
					date = $(this).text().trim();
					if (date > end_date) {
						$(this).siblings(':first-child').children(':first-child').removeClass('lead_checkbox');
						$(this).parent().hide();
					}
				});
			} else {
				alert('Please select date range');
			}
		});

		$("#synch_prev_lead").on("click", function () {
			var wk_product_msg = $(".wk_product_msg");
			var status_id = $("#lead_status").val();
			var totalProducts = 0;
			var s = 0;
			var f = 0;
			var msg_id;
			$("#synch_prev_lead").attr('disabled', 'disabled');
			$(".wk_warning").show();
			$(".lead_checkbox:checked").each(function () {
				msg_id = $(this).val();
				$("#contact_us_" + msg_id + " .lead_checkbox").removeClass('lead_checkbox');
				$("#contact_us_" + msg_id).hide();
				wk_product_msg.show();
				wk_product_msg.append("<div id='wk_item_" + msg_id + "' class='wk_status_msg'><div class='wk_item_id'><b>Message ID:</b> " + msg_id + "</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");
				totalProducts = totalProducts + 1;
				$.ajax({
					type: "POST",
					url: "{$link->getAdminLink('AdminSalesForceConfiguration')}",
					async: false,
					dataType: "json",
					data: {
						ajax: "1",
						action: "addLeadToSalesForce",
						idCustomerMessage: msg_id,
						statusId: status_id
					},
					success: function (result) {
						$("#wk_item_" + msg_id + " .wk_status").append("<b>Status:</b> <span class='wk_st'>" + result.status + "</span>");
						$("#wk_item_" + msg_id + " .wk_msg").text("Message: " + result.msg);
						$("#wk_item_" + msg_id + ".wk_status_msg").addClass('wk_' + result.status);
						$("#wk_item_" + msg_id + " .wk_sign_img").removeClass('wk_loader');
						$("#wk_item_" + msg_id + " .wk_sign_img").addClass('wk_success_img');
						if (result.status == 'Success') {
							s = s + 1;
						} else if (result.status == 'Failed') {
							f = f + 1;
						}
					},
					error: function () {
						f = f + 1;
					}
				});
			});
			showMessageDone(s, f, totalProducts);
			$("#synch_prev_lead").removeAttr('disabled');
		});

		$(document).on('change', '#selectedCurrency', function () {
			alert(alertMsg);
		});

		$('#deleteLogs').on('click', function () {
			tokenByUrl = wkAjaxUrl.split('token=');
			jQuery.ajax({
				url: "index.php?controller=AdminSalesForceConfiguration&token=" + tokenByUrl[1],
				type: "POST",
				async: false,
				data: {
					ajax: 1,
					action: 'deleteLogs',
				},
				success: function (result) {
					alert('Log file entries older than 1 week have been deleted from the plugin\'s log files')
				},
				error: function () {

				}
			});
		});
	});
	{/literal}
</script>