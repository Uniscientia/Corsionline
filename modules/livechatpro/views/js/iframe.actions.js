/*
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
*/

$(window).click(function() 
{ 
    if ($('#livechatpro_iframe_admin').is(':visible')) {
        $('#livechatpro_iframe_admin').css('display', 'none'); 
        $('#lcp_close').hide();
    }
}); 
$(document).on('click', '#lcp_chatwidget_dialog_a', function(e) 
{ 
    e.stopPropagation(); 
    if ($('#livechatpro_iframe_admin').is(':visible')) 
    { 
        $('#lcp_close').hide();
        $('#livechatpro_iframe_admin').css('display', 'none'); 
    } 
    else 
    { 
        $('#lcp_close').show();
        $('#livechatpro_iframe_admin').css('width', '100%').css('height', '100%').css('display', 'block').css('top', '36px'); 
        $('#livechatpro_iframe_admin').contents().find('#onlinevisitors_grid').trigger('click'); 
    } 
}); 