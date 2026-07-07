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
	float: right;
	width: 24px;
	height: 24px;
	background-image: url("{$psImgDir}loader.gif");
	background-repeat: no-repeat;
	background-position: right center;
}
.wk_success_img{
	background-image: url("{$psImgDir}admin/enabled.gif");
}
.wk_failed_img{
	background-image: url("{$psImgDir}admin/disabled.gif");
}
#arti{
	display:none;
}

</style>
{block name="defaultForm"}
	<div class="alert alert-info" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_customer_msg_top_info"></span>
	</div>
	<div class="alert alert-success" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_customer_msg_top_success"></span>
	</div>
	<div class="alert alert-danger" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_customer_msg_top_failed"></span>
	</div>

	<div class="wk_warning">
		<div class="wk_warning_msg">
			<img src="{$psImgDir}admin/error2.png"/>
			<p>{l s='Warning : Do not refresh or back the page untill the process is complete' mod='salesforceconnector'}</p>
		</div>
		<div class="wk_warning_load wk_loader"></div>
	</div>

	<div class="wkSyncMsg" style="display:none;"></div>
	<div class="wk_add_conf">
		<form action="{$link->getAdminLink('AdminSalesForceCustomers')}&submitAdd{$table}=1" class="form-horizontal" method="post" autocomplete="off">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-wrench"></i> {l s='Action' mod='salesforceconnector'}
				</div>
				<div class="panel-body">
				<div class="form-wrapper">
					<div class="form-group">
						<label class="control-label col-lg-3 required">{l s='Select' mod='salesforceconnector'}</label>
						<div class="col-lg-3">
							<select name="wk_p_options" class="form-control" id="wk_p_options">
								<option value="0">{l s='Select' mod='salesforceconnector'}</option>
								<option value="1">{l s='Sync First 1000 PrestaShop Customers' mod='salesforceconnector'}</option>
								<option value="2">{l s='Sync Selected PrestaShop Customers' mod='salesforceconnector'}</option>
							</select>
						</div>
					</div>
				</div>
				</div>
			</div>
			<div class="wk_form_all_to_sf">
				{block name="fieldset"}
					<div class="panel">
						{block name="legend"}
							<div class="panel-heading">
								<i class="icon-arrows-alt"></i> {l s='Sync all customers to salesforce' mod='salesforceconnector'}
							</div>
						{/block}
						{if $psCustomers|@count gt 0}
						{else}
							<div class="alert alert-warning">{l s='Either all customers synchronized or no customer found.' mod='salesforceconnector'}</div>
						{/if}
						<div class="panel-footer">
							<a href="{$link->getAdminLink('AdminSalesForceCustomers')}" class="btn btn-default">
								<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
							</a>
							{if $psCustomers|@count gt 0}
								<button type="button" name="submitAdd{$table}" class="btn btn-default pull-right" id="wk_submit_all_customers_to_salesforce">
									<i class="process-icon-save"></i> {l s='Start Adding Customers to SalesForce' mod='salesforceconnector'}
								</button>
							{/if}
						</div>
					</div>
				{/block}
			</div>
			<div class="wk_form_selected_to_sf">
				{block name="fieldset"}
					<div class="panel">
						{block name="legend"}
							<div class="panel-heading">
								<i class="icon-bars"></i> {l s='Sync Selected customers to salesforce' mod='salesforceconnector'}
							</div>
						{/block}
						<div class="form-wrapper">
							<div class="form-group">
							
								{if $psCustomers|@count gt 0}
									<label class="control-label col-lg-3 required">{l s='Select Customers' mod='salesforceconnector'}</label>
									<div class="col-lg-3">
										<select name="wk_customer_list" id="wk_customer_list"  multiple size="10">
											{foreach $psCustomers as $customer}
												<option value="{$customer.id_customer}"> 
												{$customer.firstname}{' '}{$customer.lastname}
												</option>
											{/foreach}
										</select>
									</div>
								{else}
									<div class="alert alert-warning">{l s='Either all customers synchronized or no customer found.' mod='salesforceconnector'}</div>
								{/if}
							</div>
						</div>
						<div class="panel-footer">
							<a href="{$link->getAdminLink('AdminSalesForceCustomers')}" class="btn btn-default">
								<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
							</a>
							{if $psCustomers|@count gt 0}
								<button type="button" name="submitAdd{$table}" class="btn btn-default pull-right" id="wk_submit_selected_customers_to_salesforce">
									<i class="process-icon-save"></i> {l s='Start Adding Customers to SalesForce' mod='salesforceconnector'}
								</button>
							{/if}
						</div>
					</div>
				{/block}
			</div>
		</form>
	</div>
{/block}

<script type="text/javascript">
	var totalFail = 0;
	var totalSuccess = 0;
	var totalCustomers = 0;
	var alertMsg = "{l s='please select customer' js=1 mod='salesforceconnector'}";
	var customerIdMsg = "{l s='Customer ID: ' js=1 mod='salesforceconnector'}";
	var totalMsg = "{l s='Total ' js=1 mod='salesforceconnector'}";
	var customerSyncMsg = "{l s=' Customer(s) was syncronized.' js=1 mod='salesforceconnector'}";
	var customerSyncSuccessMsg = "{l s=' Customer(s) have been syncronized successfully.' js=1 mod='salesforceconnector'}";
	var customerSyncFailMsg = "{l s=' Customer(s) failed to syncronized.' js=1 mod='salesforceconnector'}";
	var msgText = "{l s='Message: ' js=1 mod='salesforceconnector'}";
	var customerNameMsg = "{l s='Customer Name: ' js=1 mod='salesforceconnector'}";
	var accountIdMsg = "{l s='Salesforce Account Id: ' js=1 mod='salesforceconnector'}";
	var statusText = "{l s='Status: ' js=1 mod='salesforceconnector'}";

	$(document).ready(function(){
		function showMessageDone(){
			$(".wk_warning").hide();
			{* $(".alert-info").show();
			var totalCustomersMsg = totalMsg+totalCustomers+customerSyncMsg;
			$(".wk_customer_msg_top_info").append(totalCustomersMsg); *}
			//$(".wkSyncMsg").append(totalCustomersMsg);

			
			 $(".alert-success").show();
			var totalSuccessMsg = totalSuccess+customerSyncSuccessMsg;
			$(".wk_customer_msg_top_success").append(totalSuccessMsg);
			//$(".wkSyncMsg").append(totalSuccessMsg); 
			
			$(".alert-danger").show();
			var totalFailedMsg = totalFail+customerSyncFailMsg;
			$(".wk_customer_msg_top_failed").append(totalFailedMsg);
			//$(".wkSyncMsg").append(totalFailedMsg);
		}

		function addPrestashopCustomerToSalesforceBulk(customerList){
			var msg;
			var response = false;
			var wkSyncMsg = $(".wkSyncMsg");

			$.ajax({
				type: "POST",
				url: "{$link->getAdminLink('AdminSalesForceCustomers')}",
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "AddPrestashopCustomerToSalesforceBulk",
					customerList: customerList
				},
				success: function(result){
					
					if (result.status == 'Success'){
						$.each(result.response, function(index, value){
							wkSyncMsg.append("<div id='wkSyncItem_"+index+"' class='wk_status_msg'><div class='wk_item_id'><b>"+customerIdMsg+"</b>"+value.id_customer+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");

							msg = "<ul>";
							$.each(value.msg, function(msgIndexx, message){
								msg += "<li>"+message+"</li>";
							});
							msg += "</ul>";

							$("#wkSyncItem_"+index+" div:first-child").after("<div class='wk_item_id'><b>"+customerNameMsg+"</b>"+value.customer_name+"</div>");
							$("#wkSyncItem_"+index+" div:first-child").after("<div class='wk_item_id'><b>"+customerNameMsg+"</b>"+value.accountId+"</div>");
							$("#wkSyncItem_"+index+" .wk_status").append("<b>"+statusText+"</b><span class='wk_st'>"+value.status+"</span>");
							$("#wkSyncItem_"+index+" .wk_msg").html("<b>"+msgText+"</b>"+msg);
							$("#wkSyncItem_"+index+".wk_status_msg").addClass('wk_'+value.status);
						
							if (value.status == 'Success') {
								$("#wkSyncItem_"+index+" .wk_sign_img").addClass('wk_status_img wk_success_img');
								totalSuccess++;
							} else if (value.status == 'Failed') {
								$("#wkSyncItem_"+index+" .wk_sign_img").addClass('wk_status_img wk_failed_img');
								totalFail++;
							}
							totalCustomers++;
						});

						response = true;
					} else {
						index = Math.floor(Math.random() * 1000)
						msg = "<ul>";
						$.each(result.msg, function(msgIndexx, message){
							msg += "<li>"+message+"</li>";
						});
						msg += "</ul>";
						wkSyncMsg.append("<div id='wkSyncItem_x"+index+"' class='wk_status_msg wk_Failed'><div class='wk_status'><b>"+statusText+"</b><span class='wk_st'>Failed</span></div><div class='wk_msg'><b>"+msgText+"</b>"+msg+"</div></div>");
					}
				}
			});

			return response;
		}

		//Add Selected PrestaShop Customers To Salesforce
		$("#wk_submit_selected_customers_to_salesforce").on("click", function(e){
			
			e.preventDefault();
			var selectedCustomer = $("#wk_customer_list").val();
		
			if (selectedCustomer == null) {
				alert(alertMsg);
				return false;
			}

			var i;
			var response = true;
			
			$(".wk_add_conf").hide();
			$(".wk_warning").show();
			$(".wkSyncMsg").show();
			setTimeout(function(){
				var encodedList = new Array();
				var x = 0, y = 0;
				encodedList[x] = new Array();
				
				var customerListEncoded = jQuery.parseJSON(customerListJSON);
				
				for(i=0;i<selectedCustomer.length;i++) {
					$.each(customerListEncoded, function(index, value){
						if (value.id_customer == selectedCustomer[i]) {
							if (y == 200) {
								y = 0;
								x++;
								encodedList[x] = new Array();
							}
							encodedList[x][y] = value;
							y++;
						}
					});
				}

				for(i=0;i<=x;i++) {
					response = addPrestashopCustomerToSalesforceBulk(encodedList[i]);
					if (response == false) {
						return false;
					}
				}
				
				if (response) {
					showMessageDone();
				} else {
					
					$(".wk_warning").hide();
				}
			}, 50);

			return false;
		});

		//Add All PrestaShop Customers To Salesforce
		$(document).on('click', '#wk_submit_all_customers_to_salesforce', function(e){
			e.preventDefault();
			var response = true;
			$(".wk_add_conf").hide();
			$(".wk_warning").show();
			$(".wkSyncMsg").show();

			$.ajax({
				type: "POST",
				url: "{$link->getAdminLink('AdminSalesForceCustomers')}",
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "GetPrestashopCustomerDetailsBulk"
				},
				success: function(result){
					$.each(result, function(index, value){
						response = addPrestashopCustomerToSalesforceBulk(value);
						if (response == false) {
							return false;
						}
					});

					if (response) {
						showMessageDone();
					} else {
						$(".wk_warning").hide();
					}
				}
			});

			return false;
		});
	});
</script>