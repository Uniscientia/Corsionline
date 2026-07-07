{*
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 *  @author    FMM Modules
 *  @copyright 2021 FMM Modules
 *  @license   FMM Modules
*}
<div class="panel">
    <form class="form-horizontal" method="POST" action="{$action_url|escape:'htmlall':'UTF-8'}" enctype="multipart/form-data">
    <fieldset>
        <legend class="panel-heading"><i class="icon-cogs"></i> {l s='General Settings' mod='giftcard'}</legend>
        <div class="form-group">
            <label class="col-lg-4 control-label">{l s='Gift Voucher Code Prefix' mod='giftcard'}</label>
            <div class="col-lg-5">
                <input type="text" name="GIFTCARD_VOUCHER_PREFIX" value="{if isset($GIFTCARD_VOUCHER_PREFIX) AND $GIFTCARD_VOUCHER_PREFIX}{$GIFTCARD_VOUCHER_PREFIX|escape:'htmlall':'UTF-8'}{/if}">
                <p class="help-block hint-block margin-form">{l s='Prefix will be used in gift voucher code.(space and special characters are not allowed. use underscore only.)' mod='giftcard'}</p>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="form-group">
            <label class="control-label col-lg-4">
                <span title="" data-html="true" data-toggle="tooltip" class="label-tooltip" data-original-title="{l s='select order status for gift cards.' mod='giftcard'}">{l s='Approval status for gift cards' mod='giftcard'}</span>
            </label>
            <div class="col-lg-8">
                <div class="{if $ps_version >= 1.6}row{/if}">
                    <div class="col-lg-8">
                        <table class="table table-bordered well">
                            <thead>
                                <tr>
                                    <th class="fixed-width-xs">
                                        <span class="title_box">
                                            <input type="checkbox" onclick="checkDelBoxes(this.form, 'approval_states[]', this.checked)" id="checkme" name="checkme">
                                        </span>
                                    </th>
                                    <th>
                                        <span class="title_box">{l s='Order Status' mod='giftcard'}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                            {if isset($states) AND $states}
                                {foreach from=$states item=state}
                                <tr>
                                    <td>
                                        <input type="checkbox" value="{$state.id_order_state|escape:'htmlall':'UTF-8'}" id="affiliate_groups_{$state.id_order_state|escape:'htmlall':'UTF-8'}" class="approval_states" name="approval_states[]" {if isset($approval_states) AND $approval_states AND $approval_states AND in_array($state.id_order_state, $approval_states)}checked="checked"{/if}>
                                    </td>
                                    <td>
                                        <label for="affiliate_groups_{$state.id_order_state|escape:'htmlall':'UTF-8'}">{$state.name|escape:'htmlall':'UTF-8'}</label>
                                    </td>
                                </tr>
                                {/foreach}
                            {/if}
                            </tbody>
                        </table>
                        <p class="help-block hint-block margin-form">{l s='Gift cards will be accessible to customer(s) after validating specified selected order states.' mod='giftcard'}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="col-lg-4 control-label">{l s='Remove abandoned giftcards from last "X" hours' mod='giftcard'}</label>
            <div class="col-lg-5">
                <div class="col-lg-5">
                    <div class="input-group">
                        <input type="text" name="GIFTCARD_CRON_HOURS" value="{if isset($GIFTCARD_CRON_HOURS) AND $GIFTCARD_CRON_HOURS}{$GIFTCARD_CRON_HOURS|escape:'htmlall':'UTF-8'}{/if}">
                        <span class="input-group-addon">{l s='hours' mod='giftcard'}</span>
                    </div>
                </div><div class="clearfix"></div>
                <p class="help-block hint-block margin-form">{l s='gift cards that have been added to cart but not yet ordered for specific "X" hours, will be marked as abandoned gift cards.' mod='giftcard'}</p>
            </div>
        </div>

        <div class="clearfix"></div><br/>
        <div class="form-group">
            <label class="col-lg-4">&nbsp;</label>
            <div class="col-lg-8">
                <p class="alert alert-warning warning">{l s='Define settings and place this URL in crontab or call it manually daily to send scheduled gift cards (Send to Someone) on specified dates (Mandatory).' mod='giftcard'}</p>
                <strong><code>{$giftcard_sendtosomeone|escape:'htmlall':'UTF-8'}</code></strong>
            </div>
        </div>

        <div class="clearfix"></div><br/>
        <div class="form-group">
            <label class="col-lg-4">&nbsp;</label>
            <div class="col-lg-8">
                <p class="alert alert-info info">{l s='Define settings and place this URL in crontab or call it manually daily to flush abandoned gift cards.' mod='giftcard'}</p>
                <strong><code>{$giftcard_cron|escape:'htmlall':'UTF-8'}</code></strong>
            </div>
        </div>

        <div class="clearfix"></div><br/>
        <div class="form-group">
            <label class="col-lg-4">&nbsp;</label>
            <div class="col-lg-8">
                <p class="alert alert-info info">{l s='Use below link to add a menu in your top navigation.' mod='giftcard'}</p>
                <strong><i>{$gifts_controller|escape:'htmlall':'UTF-8'}</i></strong>
            </div>
        </div>

        <div class="panel-footer">
            <button class="btn btn-default button pull-right" type="submit" name="updateConfiguration"><span><i class="process-icon-save"></i></span> {l s='Save' mod='giftcard'}</button>
        </div>
    </fieldset>
    </form>
</div>