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

{block name="defaultForm"}
	<form action="{$current}{if isset($token) && $token}&amp;token={$token}{/if}" class="defaultForm form-horizontal" method="post" enctype="multipart/form-data">
	<div class="wk_add_conf">
		<div class="wk_form_bulk_to_ebay">
			{block name="fieldset"}
				<div class="panel">
					{block name="legend"}
						<div class="panel-heading">
							<i class="icon-arrows-alt"></i> {l s='Map Contact us message status with salesforce lead status' mod='salesforceconnector'}
						</div>
					{/block}
					<div class="panel-body">
						<div class="table-responsive">
							<table class="table table-hover table-bordered">
								<thead>
									<tr>
										<th>{l s='Prestashop Contact Us Status' mod='salesforceconnector'}</th>
										<th>{l s='Select Lead status' mod='salesforceconnector'}</th>
									</tr>
								</thead>
								<tbody>
								
									{if isset($status_map)}
									
										{foreach $status_map as $key => $status}
										{* {$leadInfo|dump} *}
											<tr> <!-- before change any thing here first change in install.sql file and controller of this file-->
												<td>
													{if $key == 1}
														{l s='Open' mod='salesforceconnector'}
												</td>
												<td>
													<div class="col-lg-4">
														<select name="for_open">
														
													{elseif $key == 2}
														{l s='Close' mod='salesforceconnector'}
												</td>
												<td>
													<div class="col-lg-4">
														<select name="for_close">
													{elseif $key == 3}
														{l s='Pending 1' mod='salesforceconnector'}
												</td>
												<td>
													<div class="col-lg-4">
														<select name="for_pending1">
													{else}
														{l s='Pending 2' mod='salesforceconnector'}
												</td>
												<td>
													<div class="col-lg-4">
														<select name="for_pending2">
													{/if}
														{foreach $leadInfo as $k=>$leadStatus}
													
															<option value='{$leadInfo[$k]['id']}' {if $status == $leadInfo[$k]['id']} selected="selected" {/if}>{l s=$leadInfo[$k]['label'] mod='salesforceconnector'}</option>
														{/foreach}
														</select>		
													</div>
												</td>
											</tr>
										{/foreach}
									{else}
										<tr><td colspan="2">
										<div class="alert alert-danger">{l s='Map not found' mod='salesforceconnector'}</div></td></tr>
									{/if}
								</tbody>
							</table>
						</div>
					</div>
					<div class="panel-footer">
						<a href="{$link->getAdminLink('AdminSalesForceContactUsStatus')}" class="btn btn-default">
							<i class="process-icon-cancel"></i> {l s='Cancel' mod='salesforceconnector'}
						</a>
						<button type="submit" name="submit_status_map" class="btn btn-default pull-right" id="submit_status_map">
							<i class="process-icon-save"></i> {l s='Save Status Map' mod='salesforceconnector'}
						</button>
					</div>
				</div>
			{/block}
		</div>
	</div>
	</form>
{/block} 
