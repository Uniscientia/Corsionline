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
* @copyright Copyright 2020 © FMM Modules
* @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
* @category  FMM Modules
* @package   productcontact
*}
{if $ps_version < '1.7.0.0'}<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"> {else} <script>loadThemePlaceHolders();</script>{/if}
{if isset($sitekey) AND $sitekey}
    <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
{/if}
<div id="contact_product">
    <div id="mpm_faqs_form_header_content" {if $ps_version < '1.7.0.0'}style="padding:0px;"{/if}>
        <i class="material-icons" style="font-size: 100px!important;color:white;{if $ps_version < '1.7.0.0'} padding-top:0px;{else} padding-top:20px; {/if}">help</i>
        <h1 class="title" style="color:white;{if $ps_version < '1.7.0.0'} padding-top:0px;{else} padding-top:20px; {/if}">{l s='Product Request' mod='productcontact'}</h1>
        <i class="material-icons" style="font-size: 70px!important;width:100%;margin-bottom:-40px;text-align:center;color:#2fb5d2;">arrow_drop_down</i>
    </div> <br>
    <div class="product clearfix col-xs-12 col-sm-6">
        <center>
        <img src="{Context::getContext()->link->getImageLink($contact_product->link_rewrite, $contact_product_cover, 'home_default')|escape:'htmlall':'UTF-8'}" style="border: 1px solid #d6d4d4;" alt="{$contact_product->name|escape:'htmlall':'UTF-8'}" /><br>
        <div class="product_desc">
            <p class="product_name"><strong>{$contact_product->name|escape:'htmlall':'UTF-8'}</strong></p>
            {if isset($contact_product->description_short) AND $contact_product->description_short}
                <div class="contact_box">{$contact_product->description_short nofilter}</div>
                {* HTML variables can not be escaped *}
            {/if}
        </div>  
    </center>
    </div>
            <div class="contact_product_form_content col-xs-12 col-sm-6" id="contact_product_f_content">
                <div class="contact_loader" style="display:none;"></div>
                <form id="formproductcontact" enctype="multipart/form-data" action="{$url|escape:'htmlall':'UTF-8'}" method="post">
                <input type="hidden" name="ajax" value="1">
                <input type="hidden" name="action" value="submitRequest">
                <div id="send_request_form_error" class="alert alert-danger error" style="display:none;"></div>
                <div id="send_request_form_success" class="alert alert-success success" style="display:none;"></div>
                <div class="form_container contact_box">
                    
                    {if $enable_first}
                        <p class="text txt">    
                            <input id="first_name" class="form-control text txt ff"
                            placeholder="{l s='First Name' mod='productcontact'}"
                            name="first_name" type="text"  value="{if isset($customer) AND $customer}{$customer->firstname|escape:'htmlall':'UTF-8'}{/if}"/>
                        </p>
                    {/if}

                    {if $enable_last}
                        <p class="text txt">
                            <input id="last_name" name="last_name" 
                            placeholder="{l s='Last Name' mod='productcontact'}" 
                            class="form-control text txt ff" type="text" value="{if isset($customer) AND $customer}{$customer->lastname|escape:'htmlall':'UTF-8'}{/if}"/>
                        </p>
                    {/if}
                    
                    {if $enable_email}
                        <p class="text txt">
                            <input id="email" name="email" type="text" class="form-control text txt ff" 
                            placeholder="{l s='Email' mod='productcontact'}"
                            value="{if isset($customer) AND $customer}{$customer->email|escape:'htmlall':'UTF-8'}{/if}"/>
                        </p>
                    {/if}

                    {if $enable_phone}
                        <p class="text txt">
                            <input id="phone" name="phone" type="text" 
                            class="form-control text txt" placeholder="{l s='Phone' mod='productcontact'}" />
                            <span style="color:#7a7a7a" class="hint-block help-block inline-infos">{l s='do not include special characters' mod='productcontact'}<span>
                        </p>
                    {/if}
                    
                    {if $enable_file}
                        <p class="text txt">
                            {* <label for="files">{l s='Upload File' mod='productcontact'}</label> *}
                            <input id="files" name="attachment" type="file" class="form-control text" />
                            {if $file_types neq ""}
                                <span style="color:#7a7a7a" class="hint-block help-block inline-infos required">{l s='Supported Types: ' mod='productcontact'}{$file_types|escape:'htmlall':'UTF-8'}</span>
			                {/if}
                        </p>
                    {/if}

                    <p class="text txt">
                        <select class="form-control text" id="quick-request">
                            <option value="0">{l s='Please send me a quote' mod='productcontact'}</option> 
                            <option value="1">{l s='Please call me back' mod='productcontact'}</option> 
                        </select>
                        <span style="color:#7a7a7a" class="hint-block help-block inline-infos">{l s='select option for request' mod='productcontact'}<span>
                    </p>
                    {if $enable_message}
                        <p class="text">
                            <textarea id="comment" class="form-control text"
                            placeholder="{l s='Comment' mod='productcontact'}"
                            name="comment" rows="5" cols="40"></textarea>
                        </p>
                    {/if}

                    {if $enable_custom}
                        {foreach from=$data key=counts item=fields_data}
                            {if $fields_data.field_type == 'text' && $fields_data.active == 1}
                                <p class="text txt">
                                    <input type="hidden" name="label_input_{$counts|escape:'htmlall':'UTF-8'}" id="label_input_{$counts|escape:'htmlall':'UTF-8'}" value="{$fields_data.field_name|escape:'htmlall':'UTF-8'}" >
                                    <input id="field_input_{$counts|escape:'htmlall':'UTF-8'}"
                                        value="" placeholder="{$fields_data.field_name|escape:'htmlall':'UTF-8'}"
                                    class="form-control text txt" name="field_input[]" type="text" {if $fields_data.field_required} required="" {/if} />
                                    <input type="hidden" id="length_field" value="{$length}" name="length_field_data">
                                </p>
                            {/if}
                            {if $fields_data.field_type == 'textarea' && $fields_data.active == 1}
                                <p class="text">
                                    <input type="hidden" name="label_input_{$counts|escape:'htmlall':'UTF-8'}" id="label_input_{$counts|escape:'htmlall':'UTF-8'}" value="{$fields_data.field_name|escape:'htmlall':'UTF-8'}" >
                                    <textarea value="" id="field_input_{$counts|escape:'htmlall':'UTF-8'}" placeholder="{$fields_data.field_name|escape:'htmlall':'UTF-8'}" 
                                    class="form-control text" {if $fields_data.field_required} required="" {/if} name="field_input[]" rows="5" cols="40"></textarea>
                                </p>
                            {/if}
                        {/foreach}
                    {/if}
                </div>

                <p class='form-group text'>
                    <div class='g-recaptcha' id='Gcaptcha'></div>
                </p>
                <p class="submit" style="margin-top:10px">
                {hook h='displayGDPRConsent' mod='psgdpr' id_module=$id_module}
                    <input id="id_product_comment_send" name="id_product" type="hidden" value="{$contact_product->id|escape:'htmlall':'UTF-8'}" />
                    <input id="submit_cont" class="btn btn-primary btn-lg btn-block" name="submit_cont" type="submit" value="{l s='Send Request' mod='productcontact'}" {if isset($sitekey) AND $sitekey}style='display:none;'{/if}/>
                </p>
            </form>
        </div>
    </div>