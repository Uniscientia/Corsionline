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
</style>
{block name="defaultForm"}
	<div class="alert alert-info" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_product_msg_top_info"></span>
	</div>
	<div class="alert alert-success" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_product_msg_top_success"></span>
	</div>
	<div class="alert alert-danger" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_product_msg_top_failed"></span>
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
		<div class="panel">
			<div class="panel-heading">
				<i class="icon-info-circle"></i>{l s=' Be sure before adding categories to salesforce' mod='salesforceconnector'}
			</div>
			<ul>
				<!-- <li>{l s='Before synchronizing categories you have to select folder in configuration for saving category images.' mod='salesforceconnector'}</li> -->
				<li>{l s='All categories will be added on salesforce.' mod='salesforceconnector'}</li>
			</ul>
		</div>

		{block name="fieldset"}
			<div class="panel">
				{block name="legend"}
					<div class="panel-heading">
						<i class="icon-arrows-alt"></i> {l s='Sync all categories to salesforce' mod='salesforceconnector'}
					</div>
				{/block}
				<div class="panel-body">
					{if $categoryInfo|@count gt 0}
						<div class="table-responsive">
						
							<table class="table table-hover table-bordered">
								<thead>
									<tr>
										<th>{l s='Prestashop ID Category' mod='salesforceconnector'}</th>
										<th>{l s='Category Name' mod='salesforceconnector'}</th>
										<th>{l s='Parent ID' mod='salesforceconnector'}</th>
									</tr>
								</thead>
								<tbody>
									{foreach $categoryInfo as $category}
										<tr>
											<td>{$category.id_category}</td>
											<td>{$category.name}</td>
											<td>{$category.id_parent}</td>
										</tr>
									{/foreach}
								</tbody>
							</table>
						</div>
					{else}
						<div class="alert alert-warning">{l s='Either all categories has been synchronized or no category is found.' mod='salesforceconnector'}</div>
					{/if}
				</div>
				<div class="panel-footer">
					<a href="{$link->getAdminLink('AdminSalesForceCategories')}" class="btn btn-default">
						<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
					</a>
					{if $categoryInfo|@count gt 0}
						<button type="button" name="submitAdd{$table}" class="btn btn-default pull-right" id="wk_submit_categories_to_salesforce">
							<i class="process-icon-save"></i> {l s='Start Adding Categories to SalesForce' mod='salesforceconnector'}
						</button>
					{/if}
				</div>
			</div>
		{/block}
	</div>
{/block}

<script type="text/javascript">
$(document).ready(function(){
	var totalFail = 0;
	var totalSuccess = 0;
	var totalCategories = 0;

	var totalMsg = "{l s='Total ' js=1 mod='salesforceconnector'}";
	var categoryIdMsg = "{l s='Category ID: ' js=1 mod='salesforceconnector'}";
	var categorySalesforceIdMsg = "{l s='Salesforce Category ID: ' js=1 mod='salesforceconnector'}";
	var successMsg = "{l s='Category created successfully.' js=1 mod='salesforceconnector'}";
	var categorySyncMsg = "{l s=' Category(s) was syncronized.' js=1 mod='salesforceconnector'}";
	var categorySyncSuccessMsg = "{l s=' Category(s) have been syncronized successfully.' js=1 mod='salesforceconnector'}";
	var categorySyncFailMsg = "{l s=' Category(s) failed to syncronized.' js=1 mod='salesforceconnector'}";
	var msgText = "{l s='Message: ' js=1 mod='salesforceconnector'}";
	var categoryNameMsg = "{l s='Category Name: ' js=1 mod='salesforceconnector'}";
	var statusText = "{l s='Status: ' js=1 mod='salesforceconnector'}";

	function showMessageDone(){
		$(".wk_warning").hide();
		var msgInfo = totalMsg+totalCategories+categorySyncMsg;
		$(".wk_product_msg_top_info").append(msgInfo);
		
		$(".alert-success").show();
		var msgSuccess = totalSuccess+categorySyncSuccessMsg;
		$(".wk_product_msg_top_success").append(msgSuccess);
		
		$(".alert-danger").show();
		var msgFailed = totalFail+categorySyncFailMsg;
		$(".wk_product_msg_top_failed").append(msgFailed);
	}

	function addPrestashopCategoryToSalesForceRequestBulk(categoryList){
		var msg;
		var response = false;
		var wkSyncMsg = $(".wkSyncMsg");
		
		var i,j,temparray,chunk = 10;
		for (i=0,j=categoryList.length; i<j; i+=chunk) {
			temparray = categoryList.slice(i,i+chunk);
			
			/////
			$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceCategories')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddPrestashopCategoryToSalesForceBulk",
				categoryList: temparray
			},
			success: function(result){
				
				if (result.status == 'Success'){
					$.each(result.response, function(index, value){
					
						wkSyncMsg.append("<div id='wkSyncItem_"+index+"' class='wk_status_msg'><div class='wk_item_id'><b>"+categoryIdMsg+"</b>"+value.id_category+"</div><div class='wk_item_id'><b>"+categorySalesforceIdMsg+"</b>"+value.sfCategoryId+"</div><div class='wk_item_id'><b>"+categoryNameMsg+"</b>"+value.name+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");

						msg = "<ul>";							
						msg += "<li>"+value.msg+"</li>";						
						msg += "</ul>";

						$("#wkSyncItem_"+index+" .wk_sign_img").removeClass('wk_loader');
						
						if (value.status == 'Success') {
							$("#wkSyncItem_"+index+" .wk_msg").html("<b>"+msgText+"</b>"+successMsg);
							$("#wkSyncItem_"+index+" .wk_sign_img").addClass('wk_status_img wk_success_img');
							totalSuccess++;
						} else if (value.status == 'Failed') {
							$("#wkSyncItem_"+index+" .wk_msg").html("<b>"+msgText+"</b>"+msg);
							$("#wkSyncItem_"+index+" .wk_sign_img").addClass('wk_status_img wk_failed_img');
							totalFail++;
						}
						totalCategories++;						
					});

					response = true;
				} else {
					$.each(result.response, function(index, value){
					
					msg = "<ul>";					
					msg += "<li>"+value.msg+"</li>";					
					msg += "</ul>";
					wkSyncMsg.append("<div id='wkSyncItem_x"+index+"' class='wk_status_msg wk_Failed'><div class='wk_status'><b>"+statusText+"</b><span class='wk_st'>Failed</span></div><div class='wk_item_id'><b>"+categoryIdMsg+"</b>"+value.id_category+"</div><div class='wk_msg'><b>"+msgText+"</b>"+msg+"</div></div>");
					});
				}
			}
		});		
		}
		return response;
	}

	//Add PrestaShop Category to salesforce
	$(document).on('click', '#wk_submit_categories_to_salesforce',function(e){
		e.preventDefault();
		var response = true;
		$(".wk_add_conf").hide();
		$(".wk_warning").show();
		$(".wkSyncMsg").show();
		setTimeout(function(){
			$.ajax({
				type: "POST",
				url: "{$link->getAdminLink('AdminSalesForceCategories')}",
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "GetPrestashopCategoriesDetails"
				},
				success: function(result){
					$.each(result, function(index, value){
						response = addPrestashopCategoryToSalesForceRequestBulk(value);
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
		}, 50);
		return false;
	});
});
</script>