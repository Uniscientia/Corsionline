{*
* ProQuality (c) All rights reserved.
*
* DISCLAIMER
*
* Do not edit, modify or copy this file.
* If you wish to customize it, contact us at addons4prestashop@gmail.com.
*
* @author    Andrei Cimpean (ProQuality) <addons4prestashop@gmail.com>
* @copyright 2015-2019 ProQuality
* @license   Do not edit, modify or copy this file
*}
{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div class="component" id="lcp_chatwidget_dialog_ul">
    <a href="javascript:{}" id="lcp_chatwidget_dialog_a" style="text-decoration: none; margin: 0px 5px; float: left; color: #b3b3b3;" class="lcp blink-container">
        (<span id="lcp_awaiting_response_chats">0</span>) 
        <span class="icon-comment fa fa-comment" style="margin-top: 10px;"></span>
        <span id="lcp_close" style="color: red; display: none">&nbsp; close</span>
    </a>
</div>
<iframe scrolling="yes" src="{$module_path}ajax.php?type=adminChat" style="display: none; border: 0px; z-index: 9998; height: 1px; width: 1px; position: fixed !important;" name="livechatpro_iframe_admin" id="livechatpro_iframe_admin" scrolling="no" frameborder="0" marginheight="0px" marginwidth="0px" allowfullscreen></iframe>
