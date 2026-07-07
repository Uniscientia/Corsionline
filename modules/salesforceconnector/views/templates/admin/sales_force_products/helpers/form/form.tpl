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
.wk_loader {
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
.wk_success_img {
	float: right;
	width: 16px;
	height: 16px;
	background-image: url("{$psImgDir}admin/enabled.gif");
	background-repeat: no-repeat;
	background-position: right center;
}
.importIndividualProduct{
	cursor:pointer;
}
.wkheadings{
	padding-left:11px!important;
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
			<p>{l s='Warning : Do not refresh or back the page until the process is complete.' mod='salesforceconnector'}</p>
		</div>
		<div class="wk_warning_load wk_loader"></div>
	</div>
	<div class="wkSyncMsg" style="display:none;"></div>
	{if $blockName == 'toSalesforce'}
		<div class="wk_add_conf">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-info-circle"></i>{l s=' Be sure before adding products to salesforce' mod='salesforceconnector'}
				</div>
				<ul>
					<li>{l s='All categories which are associated with products must synchronized.' mod='salesforceconnector'}</li>
					<li>{l s='Before synchronizing products you must have selected folder for product image and pricebook for product price.' mod='salesforceconnector'}</li>
				</ul>
			</div>
			
			<form action="{$link->getAdminLink('AdminSalesForceProducts')}&submitAdd{$table}=1" class="form-horizontal" method="post" autocomplete="off">
				<div class="panel">
					<div class="panel-heading">
						<i class="icon-wrench"></i>{l s=' Action' mod='salesforceconnector'}
					</div>
					<div class="panel-body">
					<div class="form-wrapper">
						<div class="form-group">
							<label class="control-label col-lg-3 required">{l s='Select' mod='salesforceconnector'}</label>
							<div class="col-lg-9">
								<select name="wk_p_options" class="form-control" id="wk_p_options">
									<option value="0">{l s='Select' mod='salesforceconnector'}</option>
									<option value="1">{l s='Sync First 1000 PrestaShop Products' mod='salesforceconnector'}</option>
									<option value="2">{l s='Sync Selected PrestaShop Products' mod='salesforceconnector'}</option>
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
									<i class="icon-arrows-alt"></i> {l s='Sync all products to salesforce' mod='salesforceconnector'}
								</div>
							{/block}
							{if $productList|@count gt 0}
							{else}
								<div class="alert alert-warning">{l s='Either all products synchronized or no product found.' mod='salesforceconnector'}</div>
							{/if}
							<div class="panel-footer">
								<a href="{$link->getAdminLink('AdminSalesForceProducts')}" class="btn btn-default">
									<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
								</a>
								{if  $productList|@count gt 0}
								
									<button type="button" name="submitAdd{$table}" class="btn btn-default pull-right" id="wk_submit_all_products_to_salesforce">
										<i class="process-icon-save"></i> {l s='Start Adding Products to SalesForce' mod='salesforceconnector'}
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
									<i class="icon-bars"></i> {l s='Sync Selected products to salesforce' mod='salesforceconnector'}
								</div>
							{/block}
							<div class="form-wrapper">
								<div class="form-group">
									{if  $productList|@count gt 0}
									
										<label class="control-label col-lg-3 required">{l s='Select Products' mod='salesforceconnector'}</label>
										<select name="wk_product_list" id="wk_product_list" class="col-lg-9" multiple="multiple" size="10">
											{foreach $productList as $product}
												<option value="{$product.id_product}_{$product.id_shop}">{$product.shopname}  :{$product.name}</option>
											{/foreach}
										</select>
									{else}
										<div class="alert alert-warning">{l s='Either all products synchronized or no product found.' mod='salesforceconnector'}</div>
									{/if}
								</div>
							</div>
							<div class="panel-footer">
								<a href="{$link->getAdminLink('AdminSalesForceProducts')}" class="btn btn-default">
									<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
								</a>
								{if  $productList|@count gt 0}
									<button type="button" name="submitAdd{$table}" class="btn btn-default pull-right" id="wk_submit_selected_products_to_salesforce">
										<i class="process-icon-save"></i> {l s='Start Adding Products to SalesForce' mod='salesforceconnector'}
									</button>
								{/if}
							</div>
						</div>
					{/block}
				</div>
			</form>
		</div>
	{else if $blockName == 'manualMap'}
		<div class="wk_add_conf">
			<form action="{$link->getAdminLink('AdminSalesForceProducts')}" class="form-horizontal" method="post" autocomplete="off">
				<div class="panel">
					<div class="panel-heading">
						<i class="icon-plus-sign"></i>{l s=' Manual Map' mod='salesforceconnector'}
					</div>
					<div class="panel-body">
						<div class="form-wrapper">
							<div class="form-group">
								<label class="control-label col-lg-2 required">{l s='Select Prestashop Product' mod='salesforceconnector'}</label>
								<div class="col-lg-4">
									<select name="psIdProduct" id="psIdProduct">
										{foreach $productList as $product}
											<option value="{$product.id_product}_{$product.id_shop}">{$product.shopname} : {$product.name}</option>
										{/foreach}
									</select>
								</div>
								<label class="control-label col-lg-2 required">{l s='Select Salesforce Product' mod='salesforceconnector'}</label>
								<div class="col-lg-4">
									<select name="sfIdProduct" id="sfIdProduct">
									
										{foreach $sfProductList as $product}
											<option value="{$product.Id}">({$product.Id}) {$product.Name}</option>
										{/foreach}
									</select>
								</div>
							</div>
						</div>
						<div class="panel-footer">
							<a href="{$link->getAdminLink('AdminSalesForceProducts')}" class="btn btn-default">
								<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
							</a>
							<button type="submit" name="submitManualMap" class="btn btn-default pull-right" id="submitManualMap">
								<i class="process-icon-save"></i> {l s='Map' mod='salesforceconnector'}
							</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	{else if $blockName == 'fromSalesforce'}
		
{else if $blockName == 'fromsalesforcenew'}
		{* ////////////////// *}
		
	<div class="panel pageCountHeader">
		<div class="panel-heading">
			<i class="icon-download"></i>{l s=' Sync From Salesforce' mod='salesforceconnector'}
		</div>
		<div class="wkSyncImportMsg" style="display:none;"></div>
		<div class="panel-body pageCountBody">
		</div>			
		<table id="example" class="display" style="width:100%">
			<thead>
				<tr>
					<th><input type="checkbox" name="ckbCheckAll" id="ckbCheckAll"/></th>
					<th class="wkheadings">Salesforce Product Id</th>
					<th class="wkheadings">Salesforce Product Name</th>
					<th class="wkheadings">Import Option</th>
				</tr>
			</thead>
			<tbody>
				
			</tbody>
		</table>
	</div>
	
								{* ////////////////// *}
		<div class="panel-footer import-data-footer">
			{* <a href="{$link->getAdminLink('AdminSalesForceProducts')}" class="btn btn-default">
				<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
			</a>			 *}
			<button type="button" class="btn btn-default hide" id="wk_load_prev_salesforce_products">
				<i class="process-icon-save"></i> {l s='Prev' mod='salesforceconnector'}
			</button>
			<button type="button" class="btn btn-default hide" id="wk_load_next_salesforce_products">
				<i class="process-icon-save"></i> {l s='Next' mod='salesforceconnector'}
			</button>
			
			<input type="text" name="next_records_url" id="next_records_url" style="display:none;"/>
			<button type="button"  class="btn btn-default pull-right" id="wk_submit_selected_products_to_salesforce">
				<i class="process-icon-save"></i> {l s='Import Selected Products to Prestashop' mod='salesforceconnector'}
			</button>
		</div>
	{/if}
{/block}

<script type="text/javascript">
function filterGlobal () {
    $('#example').DataTable().search(
        $('#global_filter').val(),
        $('#global_regex').prop('checked'),
        $('#global_smart').prop('checked')
    ).draw();
}
 
function filterColumn ( i ) {
	
    $('#example').DataTable().column( i ).search(
        $('#col'+i+'_filter').val(),
        $('#col'+i+'_regex').prop('checked'),
        $('#col'+i+'_smart').prop('checked')
    ).draw();
}
 
$(document).ready(function(){
	var configNextRecordsUrl = '{Configuration::get("WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL")}';
	var configPrevRecordsUrl = '{Configuration::get("WK_SALESFORCE_PRODUCT_PREV_RECORD_URL")}';
	var configCurrentRecordsUrl = '{Configuration::get("WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL")}';
	var totalProducts = 0;
	//var alertMsg = "{l s='please select product' mod='salesforceconnector'}";
	var productIdMsg = "{l s='Product ID: ' js=1 mod='salesforceconnector'}";
	var blockName = "{$blockName}";

   if(configCurrentRecordsUrl) {    
	   $("#wk_load_prev_salesforce_products").removeClass('hide');
   } 

	if (configNextRecordsUrl) {
		$("#wk_load_next_salesforce_products").removeClass('hide');
	} else {
		$("#wk_load_next_salesforce_products").addClass('hide');
	}
var wkSyncImportMsg = $(".wkSyncImportMsg");
	if (blockName == 'fromsalesforcenew') {
		listSalesforceProducts();
		function listSalesforceProducts(){
			
			$.ajax({
				type: "POST",
				url: "{$link->getAdminLink('AdminSalesForceProducts')}",
				async: true,
				dataType: "json",
				data: {
					ajax: "1",
					action: "AddSalesForceProductsList",
					currentPage:1,
				},
				beforeSend: function() {
					// setting a timeout
					$('.wkSyncImportMsg').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
					$('.panel-heading').after('<br/><span class="loadSpan"><span>Loading Salesforce Products ..</span><span class="wk_warning_load wk_loader1"></span></span>');
					$('.wk_loader1').css('background-image', 'url("{$psImgDir}/loader.gif")');
					$('.wk_loader1').css('width', '24px');
					$('.wk_loader1').css('height', '24px');
					$('.wk_loader1').css('left', '20%');
					$('.wk_loader1').css('margin-top', '-10px');
					$('.wk_loader1').css('position', 'absolute');
					$('.wk_loader1').css('background-repeat', 'no-repeat');
					$('.wk_loader1').css('background-position', 'right center');
					
				},
				success: function(result){
							
					if (result.isError=='0') {
						sfProducts = result.products;
						nextRecordsUrl = result.nextRecordsUrl;

						if (!nextRecordsUrl) {						
											
							$("#wk_load_next_salesforce_products").addClass('hide');
						} else {
							$("#wk_load_next_salesforce_products").removeClass('hide');
						}
						
						$('.pageCountBody').css('display', 'none');
						
						$('#example').css('display', 'table');
						$('.import-data-footer').css('display', 'block');
						
						$.each(sfProducts, function(index, value){
							$("#example tbody").append('<tr><td><input type="checkbox" class="salesforceProductId" name="salesforceProductId" value="'+value.Id+'" /></td><td role="row">'+value.Id+'</td><td role="row">'+value.Name+'</td><td class=" importIndividualProduct">Import <i class="icon-download"> </i></td></tr>');							
						});	
						$('#example').DataTable();	
						$('.loadSpan').remove();
					} else {
						$('.loadSpan').remove();
						
						wkSyncImportMsg.show();
						wkSyncImportMsg.append("<div id='wkSyncItem_' class='wk_status_msg'>No Product Data found.</div>");
						$('#example').css('display', 'none');
					}								
				}					
			});
		}
		
	}

	$("#wk_load_prev_salesforce_products").on("click", function(e){
		
		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceProducts')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddSalesForceProductsList",
				prevClicked: 1,
			},
			success: function(result){
				
				if (result.isError=='0') {
					sfProducts = result.products;
					nextRecordsUrl = result.nextRecordsUrl;
					prevRecordsUrl = result.prevRecordsUrl;
					tData = new Array();
					
					if (nextRecordsUrl) {
						$("#next_records_url").val(nextRecordsUrl);
						$("#wk_load_next_salesforce_products").removeClass('hide');
						if (prevRecordsUrl) {
							$("#wk_load_prev_salesforce_products").removeClass('hide');
						}
					}
					
					$('.import-data-footer').css('display', 'block');
					
					$('#example').dataTable().fnClearTable();
				
					$.each(sfProducts, function(index, value){
						tData[index] = ['<input type="checkbox" class="salesforceProductId" name="salesforceProductId" value="'+value.Id+'" />', ''+value.Id+'', value.Name, 'Import']						
					});
							
					$('#example').dataTable().fnAddData(tData);
					$('#example').dataTable().fnDraw();
					$('#example').DataTable();						
				}			
			}	
		});
	});

	$("#wk_load_next_salesforce_products").on("click", function(e){
		
		nextRecordsUrl = $("#next_records_url").val();
		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceProducts')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddSalesForceProductsList",
				nextRecordsUrl: nextRecordsUrl,
				nextClicked: 1,
			},
			success: function(result){
				
				if (result.isError=='0') {
					sfProducts = result.products;
					nextRecordsUrl = result.nextRecordsUrl;
					prevRecordsUrl = result.prevRecordsUrl;
					tData = new Array();
					
					if (prevRecordsUrl) {
						$("#wk_load_prev_salesforce_products").removeClass('hide');
					}
					if (nextRecordsUrl) {
						$("#next_records_url").val(nextRecordsUrl);					
						$("#wk_load_prev_salesforce_products").removeClass('hide');
						
					} else {
						$("#wk_load_next_salesforce_products").addClass('hide');
					}
					
					$('#sfOrderData').css('display', 'block');					
					$('.import-data-footer').css('display', 'block');					
					$('#example').dataTable().fnClearTable();
					
					$.each(sfProducts, function(index, value){
						tData[index] = ['<input type="checkbox" class="salesforceProductId" name="salesforceProductId" value="'+value.Id+'" />', ''+value.Id+'', value.Name, 'Import']						
					});	
					$('#example').dataTable().fnAddData(tData);
					$('#example').dataTable().fnDraw();
					$('#example').DataTable();
				}							
			}
				
		});
	});
	
	$("#ckbCheckAll").click(function () {
		$(".salesforceProductId").attr('checked', this.checked);
	});

	$('#example').on('click', '.importIndividualProduct', function(){
		sfProductId = $(this).prev().prev().text();
		selected_product = new Array();
		selected_product[0] = sfProductId;
		
		var wkSyncMsg = $(".wkSyncImportMsg");
		//check if corporate currency of salesforce exist on Prestashop
		$.ajax({
			type:"POST",
			url: "{$link->getAdminLink('AdminSalesForceProducts')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "checkForCorporateCurrency"
			},
			beforeSend: function() {
				$('.wkSyncImportMsg').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
			},
			success: function(result){
				// 480
				if (result != 'exist') {
					continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
				}
			
				if (result == 'exist' || continueResponse) {
					wkSyncMsg.show();
					$( "#wkSyncItem_"+sfProductId ).remove();
					wkSyncMsg.append("<div id='wkSyncItem_"+sfProductId+"' class='wk_status_msg'><div class='wk_item_id'><b>"+productIdMsg+"</b>"+selected_product[0]+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");
					addSalesForceProductToPrestashopRequest(sfProductId, sfProductId);
					totalProducts++;
					//showMessageDone(); 
				}
			}
		});
		
	});

	function showMessageDone(){
		//$( ".alert-success" ).remove();
		//$( ".alert-danger" ).remove();
		$("p").remove();
		$(".wk_warning").hide();
		var totalProductsMsg = totalMsg+totalProducts+productSyncMsg;
		$(".wk_product_msg_top_info").append(totalProductsMsg);
		
		$(".alert-success").show();
		var totalSuccessMsg = totalSuccess+productSyncSuccessMsg;
		$(".wk_product_msg_top_success").append("<p>"+totalSuccessMsg+"</p>");
		
		$(".alert-danger").show();
		var totalFailedMsg = totalFail+productSyncFailMsg;
		$(".wk_product_msg_top_failed").append("<p>"+totalFailedMsg+"</p>");
	}

	function addSalesForceProductToPrestashopRequest(sfIdProduct, i, length=1){
		
		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceProducts')}",
			async: true,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddSalesForceProductToPrestashop",
				sfIdProduct: sfIdProduct
			},
			success: function(result){
				msg = "<ul>"
				$(result.msg).each(function(index, value){
					msg += "<li>"+value+"</li>";
				});
				msg += "</ul>";
				$("#wkSyncItem_"+i+" .wk_item_id").append("<br /><b>{l s='Prestashop Product ID: ' js=1 mod='salesforceconnector'}</b> <span>"+result.psProductId+"</span>");
				$("#wkSyncItem_"+i+" .wk_status").append("<b>"+statusText+"</b> <span class='wk_st'>"+result.status+"</span>");
				$("#wkSyncItem_"+i+" .wk_msg").html(msgText+msg);
				$("#wkSyncItem_"+i+".wk_status_msg").addClass('wk_'+result.status);
				if (result.status == 'Failed') {
					$("#wkSyncItem_"+i+" .wk_sign_img").removeClass('wk_loader');
					totalFail++;
				} else {
					$("#wkSyncItem_"+i+" .wk_sign_img").removeClass('wk_loader');
					totalSuccess++;
					if(i == length-1) {
						//window.location.reload();
						$('#example').dataTable().fnClearTable();
						$('#example').css('display', 'none');
						$('#example').DataTable();
						listSalesforceProducts();
					}
				}
				showMessageDone(); 
			}
		});				
		
		
	}

	$(document).on('click', '#wk_submit_selected_products_to_salesforce', function(e){
		e.preventDefault();
		idProductList = new Array();
		mapBoxes = $('input[name="salesforceProductId"');
		$.each(mapBoxes, function(index, value){
			if (this.checked) {
				idProductList.push($(this).parent().next().text().trim());
			} 		
		});	
		if (idProductList.length) {
			var wkSyncMsg = $(".wkSyncImportMsg");
			//check if corporate currency of salesforce exist on Prestashop
			$.ajax({
				type:"POST",
				url: "{$link->getAdminLink('AdminSalesForceProducts')}",
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "checkForCorporateCurrency"
				},
				beforeSend: function() {
					$('.wkSyncImportMsg').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
				},
				success: function(result){
					
					if (result != 'exist') {
						continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
					}
				
					if (result == 'exist' || continueResponse) {
						$.each(idProductList, function(index, value){
							wkSyncMsg.show();
							wkSyncMsg.append("<div id='wkSyncItem_"+index+"' class='wk_status_msg'><div class='wk_item_id'><b>"+productIdMsg+"</b>"+value+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");
							addSalesForceProductToPrestashopRequest(value, index, idProductList.length);
							totalProducts++;
						});
						showMessageDone(); 
					}
				},
				complete:function(){
					//window.location.reload();
				}
			});
		}else{
			alert('Select atleast one product');
		}
		
		
		return false;
	});

	//$(document).on('click', '#wk_submit_all_products_to_salesforce', function(e){
	//	e.preventDefault();
	//	var response = true;
	//	$(".wk_add_conf").hide();
	//	$(".wk_warning").show();
	//	$(".wkSyncMsg").show();
	//
	//	$.ajax({
	//		type: "POST",
	//		url: "{$link->getAdminLink('AdminSalesForceProducts')}",
	//		async: false,
	//		dataType: "json",
	//		data: {
	//			ajax: "1",
	//			action: "GetPrestashopProductDetails"
	//		},
	//		success: function(result){
	//			$.each(result, function(index, value){
	//				response = addPrestashopProductToSalesforceBulk(value);
	//				if (response == false) {
	//					return false;
	//				}
	//			});
	//
	//			if (response) {
	//				showMessageDone();
	//			} else {
	//				$(".wk_warning").hide();
	//			}
	//		}
	//	});

		//return false;
	//});

	//$(document).on('click', '#wk_submit_selected_products_from_salesforce', function(e){
	//	e.preventDefault();
	//	var selectedProduct = $("#wk_sf_product_list").val();
	//	if (selectedProduct == null) {
	//		alert(alertMsg);
	//		return false;
	//	}

	//	var i;
	//	$(".wk_warning").show();
	//	$(".wk_add_conf").hide();
	//	var wkSyncMsg = $(".wkSyncMsg");
		
	//	for(i=0;i<selectedProduct.length;i++) {
	//		wkSyncMsg.show();
	//		wkSyncMsg.append("<div id='wkSyncItem_"+i+"' class='wk_status_msg'><div class='wk_item_id'><b>{l s='Salesforce Product ID: ' js=1 mod='salesforceconnector'}</b>"+selectedProduct[i]+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");
	//		1addSalesForceProductToPrestashopRequest(selectedProduct[i], i);
	//		totalProducts++;
	//	}
	//	showMessageDone();
	//	return false;
	//});
});
</script>