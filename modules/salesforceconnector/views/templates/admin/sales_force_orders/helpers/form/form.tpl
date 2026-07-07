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
	cursor:pointer;
}
.wk_success_img {
	float: right;
	width: 16px;
	height: 16px;
	background-image: url("{$psImgDir}admin/enabled.gif");
	background-repeat: no-repeat;
	background-position: right center;
}
#arti{
	//margin-top:66px;
}
#example_length{
	//margin-top:-149px;
}
#example_filter{
	//margin-top:-149px;
}
.importIndividual{
	cursor:pointer;
}
.wkheadings{
	padding-left:11px!important;
}
</style>

{block name="defaultForm"}
	<div class="alert alert-info" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_order_msg_top_info"></span>
	</div>
	<div class="alert alert-success" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_order_msg_top_success"></span>
	</div>
	<div class="alert alert-danger" style="display:none;">
		<button class="close" data-dismiss="alert" type="button">×</button>
		<span class="wk_order_msg_top_failed"></span>
	</div>

	<div class="wk_warning">
		<div class="wk_warning_msg">
			<img src="{$psImgDir}admin/error2.png"/>
			<p>{l s='Warning : Do not refresh or back the page until the process is complete' mod='salesforceconnector'}</p>
		</div>
		<div class="wk_warning_load wk_loader"></div>
	</div>

	<div class="wkSyncMsg" style="display:none;"></div>
	{if $blockName == 'tosalesforce'}
		<div class="wk_add_conf">
			<div class="panel">
				<div class="panel-heading">
					<i class="icon-info-circle"></i>{l s=' Be sure before adding orders to salesforce' mod='salesforceconnector'}
				</div>
				<ul>
					<li>{l s='If customer is not available on salesforce, then a new account and contact has been created by the help of customer details.' mod='salesforceconnector'}</li>
					<li>{l s='If order\'s product(s) is not available on salesforce, then a new product has been created by the help of product details.' mod='salesforceconnector'}</li>
				</ul>
			</div>
			<form action="{$link->getAdminLink('AdminSalesForceOrders')}&submitAdd{$table}=1" class="form-horizontal" method="post" autocomplete="off">
				<div class="panel">
					<div class="panel-heading">
						<i class="icon-wrench"></i>{l s=' Action' mod='salesforceconnector'}
					</div>
					<div class="panel-body">
					<div class="form-wrapper">
						<div class="form-group">
							<label class="control-label col-lg-3 required">{l s='Select' mod='salesforceconnector'}</label>
							<div class="col-lg-3">
								<select name="wk_p_options" class="form-control" id="wk_p_options">
									<option value="0">{l s='Select' mod='salesforceconnector'}</option>
									<option value="1">{l s='Sync First 1000 PrestaShop Orders' mod='salesforceconnector'}</option>
									<option value="2">{l s='Sync Selected PrestaShop Orders' mod='salesforceconnector'}</option>
								</select>
								
								{* <table id="arti">
									<tr>
										<td>ddd</td>
									</tr>
								</table> *}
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
									<i class="icon-arrows-alt"></i> {l s='Sync all orders to salesforce' mod='salesforceconnector'}
								</div>
							{/block}
							{if $psOrders|@count gt 0}
							{else}
								<div class="alert alert-warning">{l s='Either all orders synchronized or no order found.' mod='salesforceconnector'}</div>
							{/if}
							<div class="panel-footer">
								<a href="{$link->getAdminLink('AdminSalesForceOrders')}" class="btn btn-default">
									<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
								</a>
								{if  $psOrders|@count gt 0}
									<button type="button" name="submitAdd{$table}" class="btn btn-default pull-right" id="wk_submit_all_orders_to_salesforce">
										<i class="process-icon-save"></i> {l s='Start Adding Orders to SalesForce' mod='salesforceconnector'}
									</button>
								{/if}
							</div>
						</div>
					{/block}
				</div>
				{* <div class="wk_form_selected_to_sf"> *}
					{* {block name="fieldset"}
						<div class="panel">
							{block name="legend"}
								<div class="panel-heading">
									<i class="icon-bars"></i> {l s='Sync Selected orders to salesforce' mod='salesforceconnector'}
								</div>
							{/block}
							<div class="form-wrapper">
								<div class="form-group">
									{if  $psOrders|@count gt 0}
										<div class="row">
											<label class="control-label col-lg-3 required">{l s='Select Orders' mod='salesforceconnector'}</label>
											<select name="wk_order_list" id="wk_order_list" class="col-lg-9" multiple="multiple" size="10">
												{foreach $psOrders as $order}
													<option value="{$order.idOrder|intval}">({$order.idOrder}) (#{$order.reference})  {$order.customerName}</option>
												{/foreach}
											</select>
										</div>
										<p class="help-block">{l s='First bracket display Shop Name”, second bracket display “order reference” and then customer name  is displayed who has placed the order.' mod='salesforceconnector'}</p>
									{else}
										<div class="alert alert-warning">{l s='Either all orders synchronized or no order found.' mod='salesforceconnector'}</div>
									{/if}
								</div>
							</div>
							<div class="panel-footer">
								<a href="{$link->getAdminLink('AdminSalesForceOrders')}" class="btn btn-default">
									<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
								</a>
								{if  $psOrders|@count gt 0}
									<button type="button" name="submitAdd{$table}" class="btn btn-default pull-right" id="wk_submit_selected_orders_to_salesforce">
										<i class="process-icon-save"></i> {l s='Start Adding Orders to SalesForce' mod='salesforceconnector'}
									</button>
								{/if}
							</div>
						</div>
					{/block} *}
				{* </div> *}
			</form>
		</div>
	{else if $blockName == 'fromsalesforce'}

		<div class="wk_add_conf">
			<form action="{$link->getAdminLink('AdminSalesForceOrders')}&submitAdd{$table}=1" class="form-horizontal" method="post" autocomplete="off">
				
			</form>
		</div>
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
					<th class="wkheadings"><input type="checkbox" name="ckbCheckAll" id="ckbCheckAll"/></th>
					<th class="wkheadings" >Salesforce Order Id</th>
					
					<th class="wkheadings">Import Option</th>
				</tr>
			</thead>
			<tbody>
				
			</tbody>
		</table>
				</div>
	
								{* ////////////////// *}
		<div class="panel-footer import-data-footer">
			<button type="button" class="btn btn-default hide" id="wk_load_prev_salesforce_orders">
				<i class="process-icon-save"></i> {l s='Prev' mod='salesforceconnector'}
			</button>
			<button type="button" class="btn btn-default" id="wk_load_next_salesforce_orders">
				<i class="process-icon-save"></i> {l s='Next' mod='salesforceconnector'}
			</button>
			
			<input type="text" name="next_records_url" id="next_records_url" style="display:none;"/>
			<button type="button"  class="btn btn-default pull-right" id="wk_submit_selected_orders_to_salesforce">
				<i class="process-icon-save"></i> {l s='Import Selected Orders to Prestashop' mod='salesforceconnector'}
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
 
$(document).ready(function() {

	var configNextRecordsUrl = '{Configuration::get("WK_SALESFORCE_NEXT_RECORD_URL")}';
	
	var configPrevRecordsUrl = '{Configuration::get("WK_SALESFORCE_PREV_RECORD_URL")}';
	
	var totalFail = 0;
	var totalOrders = 0;
	var totalSuccess = 0;
	var alertMsg = "{l s='please select order' mod='salesforceconnector'}";
	var orderIdMsg = "{l s='Order ID: ' js=1 mod='salesforceconnector'}";
	var totalMsg = "{l s='Total ' js=1 mod='salesforceconnector'}";
	var orderSyncMsg = "{l s=' Order(s) was syncronized.' js=1 mod='salesforceconnector'}";
	var orderSyncSuccessMsg = "{l s=' Order(s) have been syncronized successfully.' js=1 mod='salesforceconnector'}";
	var orderSyncFailMsg = "{l s=' Order(s) failed to syncronized.' js=1 mod='salesforceconnector'}";
	var msgText = "{l s='Message: ' js=1 mod='salesforceconnector'}";
	var statusText = "{l s='Status: ' js=1 mod='salesforceconnector'}";

	$('.wkSyncImportMsg').on('click', '.wk_failed_img', function(){
		$(this).parent().css('display', 'none');
	});
	$("#ckbCheckAll").click(function () {
		$(".salesforceOrderId").attr('checked', this.checked);
	});
	//$('.import-data-footer').css('display', 'none');
	var pageCount = '{$sfPageCount}';
	//if (pageCount>1) {
	//$('#example').css('display', 'none');
	//}
	
    //$('#example').DataTable();
	//$("input[class^='global_']").css('display', 'none');
	//$('#col'+i+'_regex').css('display', 'none');
	//$('#col'+i+'_smart').css('display', 'none');

    $('input.global_filter').on( 'keyup click', function () {
		
        filterGlobal();
    } );
 
    $('input.column_filter').on( 'keyup click', function () {
        filterColumn( $(this).parents('td').attr('data-column') );
    } );

	$('#example').on('click', '.importIndividual', function(){

		sfOrderId = $(this).prev().text();
		selected_order = new Array();
		selected_order[0] = sfOrderId;

		var wkSyncMsg = $(".wkSyncImportMsg");
		//check if corporate currency of salesforce exist on Prestashop
		$.ajax({
			type:"POST",
			url: "{$link->getAdminLink('AdminSalesForceOrders')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "checkForCorporateCurrency"
			},
			success: function(result){
			
				if (result != 'exist') {
				
					//shown confirmation popup to admin if he wants to continues without creating currency or not.
					continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
				}
				if (result == 'exist' || continueResponse) {
					wkSyncMsg.show();
					wkSyncMsg.append("<div id='wkSyncItem_0' class='wk_status_msg'><div class='wk_item_id'><b>"+orderIdMsg+"</b>"+selected_order[0]+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");
					addSalesForceOrderToPrestashopRequest(sfOrderId, 0);
					
					totalOrders++;
				}
			}
		});
			
		
		showMessageDone(); 
	});

	function showMessageDone(){
		$(".wk_warning").hide();
		
		var totalOrdersMsg = totalMsg+totalOrders+orderSyncMsg;
		$(".wk_order_msg_top_info").append(totalOrdersMsg);
		
		$(".alert-success").show();
		var totalSuccessMsg = totalSuccess+orderSyncSuccessMsg;
		$(".wk_order_msg_top_success").append(totalSuccessMsg);
		
		$(".alert-danger").show();
		var totalFailedMsg = totalFail+orderSyncFailMsg;
		$(".wk_order_msg_top_failed").append(totalFailedMsg);		
	}

	function addPrestashopOrderToSalesForceBulk(idOrderList){
		var msg;
		var response = false;
		var wkSyncMsg = $(".wkSyncMsg");

		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceOrders')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddPrestashopOrderToSalesForceBulk",
				idOrderList: idOrderList
			},
			success: function(result){
				
				if (result.status == 'Success'){
					
					$.each(result.response, function(index, value){
						wkSyncMsg.append("<div id='wkSyncItem_"+index+"' class='wk_status_msg'><div class='wk_item_id'><b>"+orderIdMsg+"</b>"+value.id_order+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");

						msg = "<ul>";
						$.each(value.msg, function(msgIndexx, message){
							msg += "<li>"+message+"</li>";
						});
						msg += "</ul>";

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
						totalOrders++;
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

	function addSalesForceOrderToPrestashopRequest(sfIdOrder, i, length=1){
		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceOrders')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddSalesForceOrderToPrestashop",
				sfIdOrder: sfIdOrder
			},
			success: function(result){
				
				msg = "<ul>"
				$(result.msg).each(function(index, value){
					msg += "<li>"+value+"</li>";
				});
				msg += "</ul>";

				$("#wkSyncItem_"+i+" .wk_status").append("<b>"+statusText+"</b><span class='wk_st'>"+result.status+"</span>");
				$("#wkSyncItem_"+i+" .wk_msg").html("<b>"+msgText+"</b>"+msg);
				$("#wkSyncItem_"+i+".wk_status_msg").addClass('wk_'+result.status);
			
				if (result.status == 'Success') {
					//$('#example').dataTable().fnClearTable();
					$("#wkSyncItem_"+i+" .wk_sign_img").removeClass('wk_loader');
					totalSuccess++;
					
					if(i == length-1) {
						//window.location.reload();
						$('#example').dataTable().fnClearTable();
						$('#example').css('display', 'none');
						//$('#example').DataTable();
						listSalesforceOrders();
					}
				} else if (result.status == 'Failed') {
					$("#wkSyncItem_"+i+" .wk_sign_img").removeClass('wk_loader');
					totalFail++;
				}
			}
		});		
	}

	$("#wk_submit_selected_orders_to_salesforce").on("click", function(e){
		e.preventDefault();
	
		idOrderList = new Array();
		mapBoxes = $('input[name="salesforceOrderId"');

		$.each(mapBoxes, function(index, value){
			if (this.checked) {
				idOrderList.push($(this).parent().next().text().trim());
			} 		
		});	
		if (idOrderList.length) {
			//check if corporate currency of salesforce exist on Prestashop
			$.ajax({
				type:"POST",
				url: "{$link->getAdminLink('AdminSalesForceOrders')}",
				async: false,
				dataType: "json",
				data: {
					ajax: "1",
					action: "checkForCorporateCurrency"
				},
				success: function(result){
				
					if (result != 'exist') {
					
						//shown confirmation popup to admin if he wants to continues without creating currency or not.
						continueResponse = confirm('A mismatch is observed in the Corporate currency of the connected Salesforce Org and the primary currency of the Prestashop Site. Would you like to continue as it is? No currency conversion will be done if you continue.');
					}
					if (result == 'exist' || continueResponse) {
						var wkSyncMsg = $(".wkSyncImportMsg");
						$.each(idOrderList, function(index, value){

							wkSyncMsg.show();
							wkSyncMsg.append("<div id='wkSyncItem_"+index+"' class='wk_status_msg'><div class='wk_item_id'><b>"+orderIdMsg+"</b>"+value+"</div><div class='wk_status'></div><div class='wk_msg'></div><div class='wk_sign_img wk_loader'></div></div>");
							addSalesForceOrderToPrestashopRequest(value, index, idOrderList.length);
							totalOrders++;
						});
						showMessageDone(); 
					}
				}
			});
		}
		
		return false;
	});

	//Add PrestaShop order(s) to salesforce
	$("#wk_submit_all_orders_to_salesforce").on("click", function(e){
		e.preventDefault();
		var response = true;
		$(".wk_add_conf").hide();
		$(".wk_warning").show();
		$(".wkSyncMsg").show();

		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceOrders')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "GetPrestashopOrderDetails"
			},
			beforeSend: function() {
				$('.wkSyncImportMsg').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
			},
			success: function(result){
				$.each(result, function(index, value){
					response = addPrestashopOrderToSalesForceBulk(value);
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

	if (configPrevRecordsUrl) {
		$("#wk_load_prev_salesforce_orders").removeClass('hide');
	} else {
		$("#wk_load_prev_salesforce_orders").addClass('hide');
	}

	if (configNextRecordsUrl) {
		$("#wk_load_next_salesforce_orders").removeClass('hide');
	} else {
		$("#wk_load_next_salesforce_orders").addClass('hide');
	}
	$("#wk_load_prev_salesforce_orders").on("click", function(e){
		
		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceOrders')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddSalesForceOrderList",
				prevClicked: 1,
			},
			success: function(result){
				
				if (result.isError=='0') {
					sfOrders = result.orders;
					nextRecordsUrl = result.nextRecordsUrl;
					prevRecordsUrl = result.prevRecordsUrl;
					tData = new Array();
					
					if (nextRecordsUrl) {
						$("#next_records_url").val(nextRecordsUrl);
						$("#wk_load_next_salesforce_orders").removeClass('hide');
						if (prevRecordsUrl) {
							$("#wk_load_prev_salesforce_orders").removeClass('hide');
						}
					}
					
					$('#sfOrderData').css('display', 'block');
					
					$('.import-data-footer').css('display', 'block');
					
					$('#example').dataTable().fnClearTable();
										
					$.each(sfOrders, function(index, value){
						tData[index] = ['<input type="checkbox" class="salesforceOrderId" name="salesforceOrderId" value="'+value.Id+'" />', ''+value.Id+'', 'Import']						
					});	
				//	$('#example').dataTable().fnAddData(tData);
				//	$('#example').dataTable().fnDraw();
				//	$('#example').DataTable();
						
				}			
			}	
		});
	});

	$("#wk_load_next_salesforce_orders").on("click", function(e){
		
		nextRecordsUrl = $("#next_records_url").val();
		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceOrders')}",
			async: false,
			dataType: "json",
			data: {
				ajax: "1",
				action: "AddSalesForceOrderList",
				nextRecordsUrl: nextRecordsUrl,
				nextClicked: 1,
			},
			beforeSend: function() {
				$('.wkSyncImportMsg').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
			},
			success: function(result){
				
				if (result.isError=='0') {
					sfOrders = result.orders;
					nextRecordsUrl = result.nextRecordsUrl;
					prevRecordsUrl = result.prevRecordsUrl;
					tData = new Array();
					
					if (prevRecordsUrl) {
						$("#wk_load_prev_salesforce_orders").removeClass('hide');
					}
					if (nextRecordsUrl) {
						$("#next_records_url").val(nextRecordsUrl);
					
						$("#wk_load_prev_salesforce_orders").removeClass('hide');
					} else {
						$("#wk_load_next_salesforce_orders").addClass('hide');
					}
					
					$('#sfOrderData').css('display', 'block');
					
					$('.import-data-footer').css('display', 'block');
					
					$('#example').dataTable().fnClearTable();
					
					$.each(sfOrders, function(index, value){
						tData[index] = ['<input type="checkbox" class="salesforceOrderId" name="salesforceOrderId" value="'+value.Id+'" />', ''+value.Id+'', 'Import']						
					});	
					//$('#example').dataTable().fnAddData(tData);
					//$('#example').dataTable().fnDraw();
					//$('#example').DataTable();	
				}			
			}
				
		});
	});
	
	listSalesforceOrders();
	function listSalesforceOrders(){
		var totalRecords = "{ if isset($sfOrderCount) $sfOrderCount}";
		var totalRecords = "";

		if (!configNextRecordsUrl) {
			configNextRecordsUrl = '';
		}
		var wkSyncImportMsg = $(".wkSyncImportMsg");
		$.ajax({
			type: "POST",
			url: "{$link->getAdminLink('AdminSalesForceOrders')}",
			async: true,
			dataType: "json",
			beforeSend: function() {
					// setting a timeout
					$('.wkSyncImportMsg').css({
							'overflow-y': 'auto',
							'max-height': '150px',
							'resize': 'vertical'
						});
					$(".panel-heading").after('<br/><span class="loadSpan"><span>Importing Orders from salesforce ...</span><span class="wk_warning_load wk_loader1"></span></span>');
					$('.wk_loader1').css('background-image', 'url("'+psImgDir+'/loader.gif")');
					$('.wk_loader1').css('width', '24px');
					$('.wk_loader1').css('height', '24px');
					$('.wk_loader1').css('left', '23%');
					$('.wk_loader1').css('margin-top', '-10px');
					$('.wk_loader1').css('position', 'absolute');
					$('.wk_loader1').css('background-repeat', 'no-repeat');
					$('.wk_loader1').css('background-position', 'right center');				
					$('#table-wk_salesforce_orders_mapping tbody').css('cursor', 'wait');	
					$('#table-wk_salesforce_orders_mapping tbody').click(false);	
				},
			data: {
				ajax: "1",
				action: "AddSalesForceOrderList",
				currentPage:1,
				//nextRecordsUrl: configNextRecordsUrl,
				//totalRecords: totalRecords
			},
			success: function(result){
				$('.loadSpan').remove();
								
				if (result.isError=='0') {
					sfOrders = result.orders;
					nextRecordsUrl = result.nextRecordsUrl;

					if (!nextRecordsUrl) {												
						$("#wk_load_next_salesforce_orders").addClass('hide');
					} else {
						$("#wk_load_next_salesforce_orders").removeClass('hide');
					}
					
					$('.pageCountBody').css('display', 'none');
					$('#sfOrderData').css('display', 'block');
					$('#example').css('display', 'table');
					$('.import-data-footer').css('display', 'block');
					//$("#next_records_url").val(nextRecordsUrl);
					
					$.each(sfOrders, function(index, value){
						$("#example tbody").append('<tr><td><input type="checkbox" class="salesforceOrderId" name="salesforceOrderId" value="'+value.Id+'" /></td><td role="row">'+value.Id+'</td><td class=" importIndividual"><b>Import </b>&nbsp<i class="icon-download"> </i></td></tr>');							
					});	
					$('#example').DataTable().columns.adjust();;	
				} else {
					$('.loadSpan').remove();
					
					wkSyncImportMsg.show();
					wkSyncImportMsg.append("<div id='wkSyncItem_' class='wk_status_msg'>No Salesforce Order found.</div>");
					$('#example').css('display', 'none');
				}								
			}					
		});
	}
		
});
</script>