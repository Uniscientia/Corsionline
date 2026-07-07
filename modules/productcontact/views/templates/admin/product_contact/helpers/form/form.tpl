{*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
*
* @category  FMM Modules
* @package   productcontact
* @author    FMM Modules
* @copyright Copyright 2016 © FMM Modules
* @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*}
{extends file="helpers/form/form.tpl"}
{if $ps_version >= 1.6}     
    {block name="fieldset"}
    <!-- modifying -->
    <script type="text/javascript">
    var ad = "{$ad|escape:'htmlall':'UTF-8'}";
    var iso = "{$iso|escape:'htmlall':'UTF-8'}";
    var pathCSS = "{$smarty.const._THEME_CSS_DIR_|escape:'htmlall':'UTF-8'}";
    $(document).ready(function()
    {
        tinySetup({
            editor_selector :"autoload_rte"
        });
    });
    </script>
    {if $currentObject->quick_request == 1}
        <div class="alert alert-warning">
            {l s='It is a quick request. Call him on given number.' mod='productcontact'}
        </div> 
    {/if}

    <div class="panel">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-lg-5">
                    <h3>{l s='Product Detail' mod='productcontact'}</h3>
                    <img style="width:20%" class="img-thumbnail" src="{$productImages|escape:'htmlall':'UTF-8'}">
                    <span style="color:#00aff0; padding-left:20px;" class="lead">{$productNames|escape:'htmlall':'UTF-8'}</span>
                </div>
                <div class="col-lg-7">
                    <h3>{l s='Customer Detail' mod='productcontact'}</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                {if $enable_first}<th>{l s='First Name' mod='productcontact'}</th>{/if}
                                {if $enable_last}<th>{l s='Last Name' mod='productcontact'}</th>{/if}
                                <th>{l s='User Type' mod='productcontact'}</th>
                                {if $enable_phone}<th>{l s='Phone' mod='productcontact'}</th>{/if}
                                {if $enable_file}<th>{l s='Attachment' mod='productcontact'}</th>{/if}
                                {if !empty($field_val) && $enable_custom}
                                    {foreach $field_val as $custom_fields}
                                        <th>{$custom_fields.label_values|escape:'htmlall':'UTF-8'}</th>
                                    {/foreach}
                                {/if}
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                {if $enable_first}
                                    <td>
                                        {$currentObject->fname|escape:'htmlall':'UTF-8'}
                                    </td>
                                {/if}
                                {if $enable_last}
                                    <td>
                                        {$currentObject->lname|escape:'htmlall':'UTF-8'}
                                    </td>
                                {/if}
                                <td>
                                    {$userStatus|escape:'htmlall':'UTF-8'}
                                </td>
                                {if $enable_phone}
                                    <td>
                                        {$currentObject->phone|escape:'htmlall':'UTF-8'}
                                    </td>
                                {/if}
                                {if $enable_file && !empty($currentObject->files)}
                                    <td>
                                        {* {$currentObject->files|escape:'htmlall':'UTF-8'} *}
                                        <a href="../img/productcontact/{$currentObject->files|escape:'htmlall':'UTF-8'}" target="_blank">{l s='Download' mod='productcontact'}</a>
                                    </td>
                                {/if}
                                {if !empty($field_val) && $enable_custom}
                                    {foreach $field_val as $custom_fields}
                                        <td>{$custom_fields.field_values|escape:'htmlall':'UTF-8'}</td>
                                    {/foreach}
                                {/if}
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    
    </div>
    <div class="panel">
        <fieldset>
        <h3>{l s='Product Contact Request' mod='productcontact'}</h3>   
        <div class="well">
            <div class="separation"></div>
            <!-- Client -->
            <div class="row" style="margin-left:-50px !important">
                <div class="message-item">
                    <div class="message-avatar">
                        <div class="avatar-md">
                            <img src="{$smarty.const.__PS_BASE_URI__|escape:'htmlall':'UTF-8'}modules/productcontact/views/img/icon-user-default.png" />
                        </div>
                    </div>
                    <div class="message-body">
                        <a class="imgm img-thumbnail" href="#">{$currentObject->email|escape:'htmlall':'UTF-8'} : </a>
                        <span class="message-date">&nbsp;
                            <i class="icon-calendar"></i> - 
                            {$currentObject->req_date|date_format:'%A, %b %d'|escape:'htmlall':'UTF-8'} - 
                            <i class="icon-time"></i> 
                            {$currentObject->req_date|date_format:'%H:%M:%S'|escape:'htmlall':'UTF-8'}
                        </span><br><br>
                        
                        <p class="message-item-text">{nl2br($currentObject->comment|escape:'htmlall':'UTF-8')}</p>
                    </div>
                </div><div class="clearfix"></div>
            </div>
            <!-- Admin -->
            <div class="row">
                <div class="message-item">
                    <div class="message-avatar">
                        <div class="avatar-md" style="border:1px solid #e4e4e4;">
                            <img src="{$smarty.const.__PS_BASE_URI__|escape:'htmlall':'UTF-8'}modules/productcontact/views/img/admin_ico.jpg" />
                        </div>
                    </div>
                    <div class="message-body">
                        <a class="imgm img-thumbnail" href="#">{l s='You' mod='productcontact'} : </a>
                        <span class="message-date">&nbsp;
                            <i class="icon-calendar"></i> - 
                            {if $currentObject->reply_date neq '0000-00-00 00:00:00'}{$currentObject->reply_date|date_format:'%A, %b %d'|escape:'htmlall':'UTF-8'}{/if} - 
                            <i class="icon-time"></i> 
                            {if $currentObject->reply_date neq '0000-00-00 00:00:00'}{$currentObject->reply_date|date_format:'%H:%M:%S'|escape:'htmlall':'UTF-8'}{/if}
                        </span><br><br>
                        
                        {if isset($currentObject->reply) AND $currentObject->reply}
                            <p class="message-item-text">{nl2br($currentObject->reply)}{*html content*}</p>
                        {/if}<br><br>
                        <textarea class="col-lg-10 rte autoload_rte" cols="5" rows="10" name="reply"></textarea>
                    </div>
                </div><div class="clearfix"></div>
            </div>
        </div>
        <div class="panel-footer">
            <a class="btn btn-default button" href="{$link->getAdminLink('AdminProductContact')|escape:'htmlall':'UTF-8'}">
                <span><i class="process-icon-cancel"></i></span> {l s='Cancel' mod='productcontact'}
            </a>
            <button class="btn btn-default button pull-right" name="submitReply">
                <span><i class="process-icon-envelope"></i></span> {l s='Send Reply' mod='productcontact'}
            </button>
        </div>
        </fieldset>
    </div>
{/block}
{else}
    {block name="other_input"}
    {literal}
    <style type="text/css">
    .avatar-md {
        border-radius: 32px;
        display: inline-block;
        height: 48px;
        overflow: hidden;
        text-align: center;
        width: 48px;
    }
    .message-body{
        margin-left:50px;

    }
    .message-content {
        background-color: #f8f8f8;
        border: 1px solid #cccccc;
        border-radius: 3px;
        margin-bottom: 10px;
        padding: 5px 10px;
        position: relative;
        width: 580px;
    }
    </style>
    {/literal}
    <!-- modifying -->
    <script type="text/javascript">
    $(document).ready(function()
    {
        tinyMCE.init({
                        mode : "textareas",
                        theme : "advanced",
                        plugins : "safari,pagebreak,style,layer,table,advimage,advlink,inlinepopups,media,searchreplace,contextmenu,paste,directionality,fullscreen",
                        theme_advanced_buttons1 : "newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,styleselect,formatselect,fontselect,fontsizeselect",
                        theme_advanced_buttons2 : "cut,copy,paste,pastetext,pasteword,|,search,replace,|,bullist,numlist,|,outdent,indent,blockquote,|,undo,redo,|,link,unlink,anchor,image,cleanup,help,code,,|,forecolor,backcolor",
                        theme_advanced_buttons3 : "tablecontrols,|,hr,removeformat,visualaid,|,sub,sup,|,charmap,media,|,ltr,rtl,|,fullscreen",
                        theme_advanced_buttons4 : "insertlayer,moveforward,movebackward,absolute,|,styleprops,|,cite,abbr,acronym,del,ins,attribs,|,pagebreak",
                        theme_advanced_toolbar_location : "top",
                        theme_advanced_toolbar_align : "left",
                        theme_advanced_statusbar_location : "bottom",
                        theme_advanced_resizing : false,
                        content_css : "{$smarty.const.__PS_BASE_URI__|escape:'htmlall':'UTF-8'}themes/{$smarty.const._THEME_NAME_|escape:'htmlall':'UTF-8'}/css/global.css",
                        document_base_url : "{$smarty.const.__PS_BASE_URI__|escape:'htmlall':'UTF-8'}",
                        width: "600",
                        height: "auto",
                        font_size_style_values : "8pt, 10pt, 12pt, 14pt, 18pt, 24pt, 36pt",
                        template_external_list_url : "lists/template_list.js",
                        external_link_list_url : "lists/link_list.js",
                        external_image_list_url : "lists/image_list.js",
                        media_external_list_url : "lists/media_list.js",
                        elements : "nourlconvert",
                        entity_encoding: "raw",
                        convert_urls : false,
                        language : "{$iso|escape:'htmlall':'UTF-8'}"
                    });
                    id_language = Number("{$id_lang_default|escape:'htmlall':'UTF-8'}");
    });
    </script>
    <div class="panel">
        <fieldset>
        <h3>{l s='Product Contact Request' mod='productcontact'}</h3>   
        <div class="well">
            <div class="separation"></div>
            <!-- Client -->
            <div class="row margin-form">
                <div class="message-item">
                    <div class="message-avatar">
                        <div class="avatar-md">
                            <img width="48" src="{$smarty.const.__PS_BASE_URI__|escape:'htmlall':'UTF-8'}modules/productcontact/views/img/icon-user-default.png" />
                        </div>
                    </div>
                    <div class="message-body message-content">
                        <a class="imgm img-thumbnail" href="#">{$currentObject->email|escape:'htmlall':'UTF-8'} : </a>
                        <span class="message-date">&nbsp;
                            <i class="icon-calendar"></i> - 
                            {$currentObject->req_date|date_format:'%A, %b %d'|escape:'htmlall':'UTF-8'} - 
                            <i class="icon-time"></i> 
                            {$currentObject->req_date|date_format:'%H:%M:%S'|escape:'htmlall':'UTF-8'}
                        </span><br>
                        <div class="separation"></div>
                        <p class="message-item-text">{nl2br($currentObject->comment|escape:'htmlall':'UTF-8')}</p>
                    </div>
                </div><div class="clearfix"></div>
            </div>
            <div class="separation"></div>
            <!-- Admin -->
            <div class="row margin-form">
                <div class="message-item">
                    <div class="message-avatar">
                        <div class="avatar-md" style="border:1px solid #e4e4e4;">
                            <img width="48" src="{$smarty.const.__PS_BASE_URI__|escape:'htmlall':'UTF-8'}modules/productcontact/views/img/admin_ico.jpg" />
                        </div>
                    </div>
                    <div class="message-body message-content">
                        <a class="imgm img-thumbnail" href="#">{l s='You' mod='productcontact'} : </a>
                        <span class="message-date">&nbsp;
                            <i class="icon-calendar"></i> - 
                            {if $currentObject->reply_date neq '0000-00-00 00:00:00'}{$currentObject->reply_date|date_format:'%A, %b %d'|escape:'htmlall':'UTF-8'}{/if} - 
                            <i class="icon-time"></i> 
                            {if $currentObject->reply_date neq '0000-00-00 00:00:00'}{$currentObject->reply_date|date_format:'%H:%M:%S'|escape:'htmlall':'UTF-8'}{/if}
                        </span><br>
                        <div class="separation"></div>
                        {if isset($currentObject->reply) AND $currentObject->reply}
                            <p class="message-item-text">{nl2br($currentObject->reply)}{*html content*}</p>
                        {/if}
                    </div>
                    <br><br>
                    <div class="message-body">
                        <textarea class="col-lg-10 rte autoload_rte" cols="5" rows="10" name="reply"></textarea>
                    </div>
                </div><div class="clearfix"></div>
            </div>
        </div><br>
        <div class="panel-footer margin-form clearfix">
                <input class="button" type="submit" name="submitReply" value="{l s='Send Reply' mod='productcontact'}">
        </div>
        </fieldset>
    </div>
    {/block}
{/if}