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

<div class="block card card-block">
    {if isset($smarty.get.msg) AND $smarty.get.msg == 1}
        <div class="success conf alert alert-success">
            <p>{l s='Your gift card has been sent successfully.' mod='giftcard'}</p>
        </div>
    {/if}


    <h4 class="block title_block giftcards_title">{l s='My Gift Cards' mod='giftcard'}</h4>
    <div id="block-giftcard" class="block-center table-responsive">
        {if count($coupens) > 0}
        <table class="table table-bordered {if $ps_version < 1.6}std{/if}" id="order-list">
                <thead>
                    <tr>
                        <th class="first_item">{l s='Card' mod='giftcard'}</th>
                        <th class="item">{l s='Code' mod='giftcard'}</th>
                        <th class="item">{l s='Qty' mod='giftcard'}</th>
                        <th class="item">{l s='Value' mod='giftcard'}</th>
                        <th class="item">{l s='Expire Date' mod='giftcard'}</th>
                        <th class="item">&nbsp;</th>
                    </tr>
                </thead>
            <tbody class="giftcard-list">
                {foreach from=$coupens item=card}
                        <tr id="gift-card-{$card.id_cart|escape:'htmlall':'UTF-8'}-{$card.id_product|escape:'htmlall':'UTF-8'}" class="my-gift-voucher" style="text-align:center">
                            <td>
                                <center>
                                    <span class="card_image" img-src="{$link->getImageLink($card.link_rewrite, $card.id_image, 'home_default')|escape:'htmlall':'UTF-8'}">
                                        <img style="height:50px;" src="{$link->getImageLink($card.link_rewrite, $card.id_image, 'small_default')|escape:'htmlall':'UTF-8'}">
                                    </span>
                                    <p class="card_name">{$card.name|escape:'htmlall':'UTF-8'}<p>
                                </center>
                            </td>
                            <td>
                                {$card.code|escape:'htmlall':'UTF-8'}
                            </td>
                            <td>
                                <span class="card_qty">{$card.quantity|escape:'htmlall':'UTF-8'}</span>
                            </td>
                            <td>
                                <span class="card_price">
                                    {if isset($card.reduction_percent) AND $card.reduction_percent != 0}
                                        {$card.reduction_percent|escape:'htmlall':'UTF-8'}{l s='%' mod='giftcard'}
                                    {elseif isset($card.reduction_amount) AND $card.reduction_amount != 0}
                                        {Tools::displayPrice($card.reduction_amount)|escape:'htmlall':'UTF-8'}
                                    {else}
                                        {l s='0' mod='giftcard'}
                                    {/if}
                                </span>
                            </td>
                            <td>
                                <span class="card_date">{$card.date_to|escape:'htmlall':'UTF-8'}</span>
                            </td>
                            <td class="send_someone">
                                <a href="javascript:;" class="show-form btn btn-primary">
                                    {if $ps_version <= 1.6}<i class="icon-chevron-down"></i>{else}<i class="material-icons">keyboard_arrow_down</i>{/if}
                                    {l s='Send to someone' mod='giftcard'}
                                </a>
                            </td>
                        </tr>
                        <tr class="form-row invisible_row">
                            <td class="send_someone" colspan="6">
                                <div class="send_someone_form">
                                    <form action="{$link->getModuleLink('giftcard','mygiftcards')|escape:'htmlall':'UTF-8'}" method="post" name="giftcard_send_to_friend" id="from_giftcard">
                                        <div class="form-group col-lg-12">
                                            <label class="control-label col-lg-3">{l s='To' mod='giftcard'}</label>
                                            <div class="col-lg-7">
                                                <input class="form-control" type="text" name="friend_name" required placeholder="John Doe" />
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="form-group col-lg-12">
                                            <label class="control-label col-lg-3">{l s='Email' mod='giftcard'}</label>
                                            <div class="col-lg-7">
                                                <input class="form-control" type="text" name="friend_email" required placeholder="demo@demo.com" />
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                        {if isset($templates) AND $templates}
                                            <div class="form-group col-lg-12">
                                                <label class="control-label col-lg-3">{l s='Email Template' mod='giftcard'}</label>
                                                <div class="col-lg-5">
                                                    <select class="email_template form-control" name="email_template">
                                                        {foreach from=$templates item=template}
                                                            <option
                                                            value="{$template.id_gift_card_template|escape:'htmlall':'UTF-8'}"
                                                            data-imagesrc="{$template.thumb|escape:'htmlall':'UTF-8'}"
                                                            data-content="{$template.content|base64_encode|escape:'htmlall':'UTF-8'}">
                                                                {$template.template_name|escape:'htmlall':'UTF-8'}
                                                            </option>
                                                        {/foreach}
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <a class="btn btn-info preview_template"
                                                    href="javascript:void(0);"
                                                    data-cart="{$card.id_cart|escape:'htmlall':'UTF-8'}"
                                                    data-pid="{$card.id_product|escape:'htmlall':'UTF-8'}">
                                                        {l s='Preview' mod='giftcard'}
                                                    </a>
                                                </div>
                                                <div class="clearfix"></div>
                                            </div>
                                        {/if}
                                        <div class="form-group col-lg-12">
                                            <label class="control-label col-lg-3">{l s='Message' mod='giftcard'}</label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" name="friend_message"/></textarea>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="form-group col-lg-10">
                                            <input class="button btn btn-primary float-xs-right" type="submit" name="send_giftcard" value="{l s='Send' mod='giftcard'}"/>
                                            <div class="clearfix"></div>
                                        </div>

                                        <input type="hidden" name="id_gift_product" value="{$card.id_product|escape:'htmlall':'UTF-8'}"/>
                                        <input type="hidden" name="giftcard_name" value="{$card.name|escape:'htmlall':'UTF-8'}"/>
                                        <input type="hidden" name="vcode" value="{$card.code|escape:'htmlall':'UTF-8'}"/>
                                        <input type="hidden" name="id_coupen" value="{$card.id_cart_rule|escape:'htmlall':'UTF-8'}"/>
                                        <input type="hidden" name="expire_date" value="{$card.date_to|escape:'htmlall':'UTF-8'}"/>
                                    </form>
                                </div>
                            </td>
                        </tr>
                {/foreach}
            </tbody>
        </table>
        <div id="gift-template-modal-account"></div>
        {else}
            <div class="alert alert-warning warning">
                <center>{l s='You did not purchased any Gift card yet.' mod='giftcard'}</center>
            </div>
        {/if}
    </div>

    <ul class="footer_links">
        <li>
        {if $ps_version < 1.6}
            <a href="{$link->getPageLink('my-account', true)|escape:'htmlall':'UTF-8'}">
                <img src="{$img_dir|escape:'htmlall':'UTF-8'}icon/my-account.gif" alt="{l s='Back to Your Account' mod='giftcard'}" class="icon" />
            </a>
        {/if}
            <a href="{$link->getPageLink('my-account', true)|escape:'htmlall':'UTF-8'}" class="btn btn-primary">
                <span><i class="icon-chevron-left"></i> {l s='Back to Your Account' mod='giftcard'}</span>
            </a>
        </li>
        <li class="f_right">
        {if $ps_version < 1.6}
            <a href="{$base_dir|escape:'htmlall':'UTF-8'}">
                <img src="{$img_dir|escape:'htmlall':'UTF-8'}icon/home.gif" alt="{l s='Home' mod='giftcard'}" class="icon" />
            </a>
        {/if}
            <a href="{$base_dir|escape:'htmlall':'UTF-8'}" class="btn btn-primary">
                <span><i class="icon-home"></i> {l s='Home' mod='giftcard'}</span>
            </a>
        </li>
    </ul>
</div>