{*
* Product Contact
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
*
* @author    FMM Modules
* @copyright Copyright 2018 © FMM Modules
* @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
* @category  FMM Modules
* @package   productcontact
*}

{if isset($sitekey) AND $sitekey}
    <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
{/if}
<div id="contact_product">
    <h2 class="title">{l s='Product Request' mod='productcontact'}</h2><hr>
        <div class="product clearfix col-xs-12 col-sm-6">
            <img src="{Context::getContext()->link->getImageLink($contact_product->link_rewrite, $contact_product_cover, 'home_default')|escape:'htmlall':'UTF-8'}" style="border: 1px solid #d6d4d4;" alt="{$contact_product->name|escape:'htmlall':'UTF-8'}" /><br>
            <div class="product_desc">
                <p class="product_name"><strong>{$contact_product->name|escape:'htmlall':'UTF-8'}</strong></p>
                {if isset($contact_product->description_short) AND $contact_product->description_short}
                    <div class="contact_box">{$contact_product->description_short nofilter}</div>
                    {* HTML variables can not be escaped *}
                {/if}
            </div>  
        </div>
        <div class="contact_product_form_content col-xs-12 col-sm-6" id="contact_product_f_content">
        <div class="contact_loader" style="display:none"></div>
        <form id="formproductcontact" enctype="multipart/form-data" action="{$url|escape:'htmlall':'UTF-8'}" method="post">
            <input type="hidden" name="ajax" value="1">
            <input type="hidden" name="action" value="submitRequest">
                <div id="send_request_form_error" class="alert alert-danger error" style="display:none;"></div>
                <div id="send_request_form_success" class="alert alert-success success" style="display:none;"></div>
                <div class="form_container contact_box">
                    {if $enable_first}
                        <p class="text">
                            <label for="first_name">{l s='First Name:' mod='productcontact'} <sup class="required">*</sup> :</label>
                            <input id="first_name" class="form-control text" name="first_name" type="text"  value="{if isset($customer) AND $customer}{$customer->firstname|escape:'htmlall':'UTF-8'}{/if}"/>
                        </p>
                    {/if}

                    {if $enable_last}
                        <p class="text">
                            <label for="last_name">{l s='Last Name:' mod='productcontact'} <sup class="required">*</sup> :</label>
                            <input id="last_name" name="last_name" class="form-control text" type="text" value="{if isset($customer) AND $customer}{$customer->lastname|escape:'htmlall':'UTF-8'}{/if}"/>
                        </p>
                    {/if}
                    {if $enable_email}
                        <p class="text">
                            <label for="email">{l s='E-mail:' mod='productcontact'} <sup class="required">*</sup> :</label>
                            <input id="email" name="email" type="text" class="form-control text" value="{if isset($customer) AND $customer}{$customer->email|escape:'htmlall':'UTF-8'}{/if}"/>
                        </p>
                    {/if}

                    {if $enable_phone}
                        <p class="text">
                            <label for="phone">{l s='Phone#:' mod='productcontact'} </label>
                            <input id="phone" name="phone" type="text" class="form-control text" />
                            <span class="hint-block help-block inline-infos">{l s='do not include special characters' mod='productcontact'}<span>
                        </p>
                    {/if}

                    {if $enable_file}
                        <p class="text">
                            <label for="files">{l s='Upload File' mod='productcontact'}</label>
                            <input id="files" name="attachment" type="file" class="form-control text" />
                            {if $file_types neq ""}
                                <span style="color:#7a7a7a" class="hint-block help-block inline-infos required">{l s='Supported Types: ' mod='productcontact'}{$file_types|escape:'htmlall':'UTF-8'}</span>
			                {/if}
                        </p>
                    {/if}

                    <p class="text">
                        <label for="quick-request">{l s='Quick Request:' mod='productcontact'}</label>
                        <select class="form-control text" id="quick-request" name="quick_request">
                            <option value="0">{l s='Please send me a quote' mod='productcontact'}</option> 
                            <option value="1">{l s='Please call me back' mod='productcontact'}</option> 
                        </select>
                    </p>

                    {if $enable_message}
                        <p class="text">
                            <label for="comment">{l s='Request Message' mod='productcontact'} <sup class="required">*</sup> :</label>
                            <textarea id="comment" class="form-control text" name="comment" rows="5" cols="40"></textarea>
                        </p>
                    {/if}

                    {if $enable_custom}
                        {foreach from=$data key=counts item=fields_data}
                            {if $fields_data.field_type == 'text' && $fields_data.active == 1}
                                <p class="text">
                                    <input type="hidden" name="label_input_{$counts|escape:'htmlall':'UTF-8'}" id="label_input_{$counts|escape:'htmlall':'UTF-8'}" value="{$fields_data.field_name|escape:'htmlall':'UTF-8'}" >
                                    <label id="label_inputs_{$counts|escape:'htmlall':'UTF-8'}" for="field_input_{$counts|escape:'htmlall':'UTF-8'}">{$fields_data.field_name|escape:'htmlall':'UTF-8'} {if $fields_data.field_required}<sup class="required">*</sup>{/if} : </label>
                                    <input id="field_input_{$counts|escape:'htmlall':'UTF-8'}" class="form-control text" name="field_input[]" {if $fields_data.field_required} required="" {/if} type="text" />
                                    <input type="hidden" id="length_field" value="{$length|escape:'htmlall':'UTF-8'}" name="length_field_data">
                                </p>
                            {/if}
                            {if $fields_data.field_type == 'textarea' && $fields_data.active == 1}
                                <p class="text">
                                    <input type="hidden" name="label_input_{$counts|escape:'htmlall':'UTF-8'}" id="label_input_{$counts|escape:'htmlall':'UTF-8'}" value="{$fields_data.field_name|escape:'htmlall':'UTF-8'}" >
                                    <label id="label_inputs_{$counts|escape:'htmlall':'UTF-8'}" for="field_input_{$counts|escape:'htmlall':'UTF-8'}"> {$fields_data.field_name|escape:'htmlall':'UTF-8'}{if $fields_data.field_required}<sup class="required">*</sup>{/if}:</label>
                                    <textarea id="field_input_{$counts|escape:'htmlall':'UTF-8'}" {if $fields_data.field_required} required="" {/if} class="form-control text" name="field_input[]" rows="5" cols="40"></textarea>
                                </p>
                            {/if}
                        {/foreach}
                    {/if}
                    <p class="inline-infos required"><sup class="required">*</sup> {l s='Required fields' mod='productcontact'}</p>
                </div>

                <p class='form-group text'>
                    <div class='g-recaptcha' id='Gcaptcha'></div>
                </p>
                <p class="submit" style="margin-top:10px">
                {hook h='displayGDPRConsent' mod='psgdpr' id_module=$id_module}
                    <input id="id_product_comment_send" name="id_product" type="hidden" value="{$contact_product->id|escape:'htmlall':'UTF-8'}" />
                    <a href="#" onclick="$.fancybox.close();" class="btn btn-primary btn-default button button-small"><span>{l s='Cancel' mod='productcontact'}</span></a>&nbsp;
                    <input id="submit_cont" class="button btn btn-primary" name="submit_cont" type="submit" value="{l s='Send Request' mod='productcontact'}" {if isset($sitekey) AND $sitekey}style='display:none;'{/if}/>
                </p>
        </form>
        </div>
    </div>