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
{if $settings.button_size == 'small'} 
    {assign var="button_size" value="50"}
    {assign var="button_padding" value="10"}
    {assign var="svg_size" value="30"}

{elseif $settings.button_size == 'medium'} 
    {assign var="button_size" value="60"}
    {assign var="button_padding" value="12"}
    {assign var="svg_size" value="35"}

{else} 
    {assign var="button_size" value="70"} 
    {assign var="button_padding" value="15"}
    {assign var="svg_size" value="40"}
{/if}

<script>
    var lcp_button_orientation = '{$settings.button_orientation}';
    var lcp_button_offset_y = '{$settings.button_offset_y}';
    var lcp_button_offset_x = '{$settings.button_offset_x}';
    var lcp_prompt_messages = JSON.parse('{$prompt_messages nofilter}');
    var lcp_prompt_delay_first_message = '{$settings.prompt_delay_first_message}';
    var lcp_prompt_typing_animation_time = '{$settings.prompt_typing_animation_time}';
    var lcp_prompt_message_show_time = '{$settings.prompt_message_show_time}';
    var lcp_prompt_loop_messages = '{$settings.prompt_loop_messages}';
    var lcp_device_type = '{$settings.device_type}';
    var lcp_menu_width = '{$settings.menu_width}';
    var lcp_iso_code = '{$iso_code}';
</script>

<div id="lcp_chat_widget">

{if !empty($menu_items_active)}

    <div onclick="processMessageButtonClick(this, event)" class="lcp message_button pulse">

        {$settings.button_icon_svg_code nofilter}

        {if $settings.prompt_messages_enabled == 'Y'}
            <div class="lcp prompt_messages" id="prompt_messages_div" style=""><img src="{$module_path}views/img/3point_loader.svg" alt="" style="width: 80px; height: 18px;"></div>
        {/if}
        <div class="lcp menu" style="display: none;">
            {if $settings.menu_show_close_button_in_header == 'Y'}
            <div class="lcp menu_close" onclick="/*hideMenu(event)*/">
                <svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <path fill="" d="M 14 1.41L 12.59 0L 7 5.59L 1.41 0L 0 1.41L 5.59 7L 0 12.59L 1.41 14L 7 8.41L 12.59 14L 14 12.59L 8.41 7L 14 1.41Z"/>
                </svg>
            </div>
            {/if}
            {if $settings.menu_show_header == 'Y'}
            <div class="lcp menu_header">
                {$settings.menu_header_text->{$iso_code}}
            </div>
            {/if}
            <ul class="lcp menu_items" style="overflow-y: scroll; max-height: 410px !important;">
                {foreach from=$menu_items key=key item=item}
                {if $item.menu_item_status == 'not_closed' && $item.show_in_menu == 'Y'}
                    {if $settings.device_type != 'computer' && $item.menu_item_hide_on_mobile == 'Y'}
                    {else}
                    <li onclick="processMenuItemClick(this)" id="lcp_menu_item_{$key}" class="lcp menu_item" data-menuitem-action="{$item.menu_item_action}" data-menuitem-link="{$item.menu_item_link}" data-menuitem-target="{$item.menu_item_target}" data-menuitem-integration="{$item.menu_item_integration}">
                            {$item.menu_item_button_icon_svg_code nofilter}
                            <div class="lcp menu_item_label">
                                <div class="lcp menu_item_title">{$item.menu_item_title->{$iso_code}}</div>
                                <div class="lcp menu_item_subtitle">{$item.menu_item_subtitle->{$iso_code}}</div>
                            </div>
                            <style>#lcp_menu_item_{$key} svg path { fill: #{$item.menu_item_icon_color}; }</style>
                        </li>
                    {/if}
                {/if}
                {/foreach}
            </ul>
        </div>

        <!-- IFRAME SLIDE --> 
        <iframe name="livechatpro_iframe" 
            id="livechatpro_iframe" 
            src="{$module_path}ajax.php?type=frontChat" 
            scrolling="no" 
            frameborder="0" 
            marginheight="0px" 
            marginwidth="0px" 
            allowfullscreen></iframe>

    </div>

{/if}

</div>


<style>



#livechatpro_iframe {
    display: none;
    border: 0px; 
    height: {$primary_settings.height + 50}px; 
    width: {$primary_settings.width}px; 
    z-index: 9998; 
    position: absolute; 
    overflow: hidden;
    bottom: -5px;
    {$settings.button_orientation}: -5px;
}

.lcp.message_button {
    bottom: {$settings.button_offset_y}px;
    {$settings.button_orientation}: {$settings.button_offset_x}px;
    width: {$button_size}px;
    height: {$button_size}px;
    padding: {$button_padding}px;
    background-color: #{$settings.button_color};
    border-radius: 50px;
    box-sizing: border-box;
    text-align: center;
    align-items: center;
    cursor: pointer;
    position: fixed;
}

.lcp.message_button > svg {
    width: {$svg_size}px;
    height: {$svg_size}px;
}

.lcp.message_button > svg path {
    fill: white;
}

.pulse {
  animation: pulse {$settings.button_pulsate_speed}s infinite;
}
.pulse:hover {
  animation: none;
}

@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(204, 204, 204, 1); }
  70% { box-shadow: 0 0 0 10px rgba(204, 204, 204, 0); }
  100% { box-shadow: 0 0 0 0 rgba(204, 204, 204, 0); }
}

.lcp.prompt_messages {
    background: #fff;
    box-shadow: 0 0 {$settings.menu_shadow_size}px rgba(0,0,0,{$settings.menu_shadow_opacity});
    position: absolute;
    display: inline-block;
    margin: 0;
    padding: 10px;
    box-sizing: border-box;
    border-radius: 7px;
    font-family: Segoe UI, Frutiger, Frutiger Linotype, Dejavu Sans, Helvetica Neue, Arial, sans-serif;
    font-size: 15px;
    white-space:nowrap;
}

.lcp.prompt_messages:before {
    position: absolute;
    bottom: 16px;
    {$settings.button_orientation}: -15px;
    {if $settings.button_orientation == 'right'} left: auto; border-right: 8px solid transparent; border-left: 8px solid #fff;{else} right: auto; border-left: 8px solid transparent; border-right: 8px solid #fff; {/if}
    border-bottom: 8px solid transparent;    
    border-top: 8px solid transparent;
    display: inline-block !important;
    content: '';
}

.lcp.prompt_messages.hidden:before {
    display: none;
}


.lcp.menu {
    background: #{$settings.menu_background_color};
    box-shadow: 0 0 {$settings.menu_shadow_size}px rgba(0,0,0,{$settings.menu_shadow_opacity});
    width: {$settings.menu_width};
    position: absolute;
    display: inline-block;
    margin: 0;
    box-sizing: border-box;
    border-radius: 7px;
    font-family: Segoe UI, Frutiger, Frutiger Linotype, Dejavu Sans, Helvetica Neue, Arial, sans-serif;
    font-size: 15px;
}

.lcp.menu:before {
    position: absolute;
    bottom: -7px;
    {$settings.button_orientation}: 25px;
    {if $settings.button_orientation == 'right'}left: auto;{else}right: auto;{/if}
    display: inline-block !important;
    border-right: 8px solid transparent;
    border-top: 8px solid #{$settings.menu_background_color};
    border-left: 8px solid transparent;
    content: '';
}


.lcp.menu_header {
    border-top-left-radius: 7px;
    border-top-right-radius: 7px;
    background-color: #{$settings.button_color};
    color: white;
{if $settings.menu_size == 'large'}    
    padding: 20px 10px;
{else}
    padding: 10px 10px;
{/if}
}

.lcp.menu ul {
    
}

.lcp.menu li {
    cursor: pointer;
{if $settings.menu_size == 'large'}
    padding: 10px 10px;
{else}
    padding: 5px 10px;
{/if}    
    display: flex;
    line-height: 30px;
}

{if $settings.menu_item_border != 'none'}
.lcp.menu li:not(:last-child) {
    border-bottom: 1px {$settings.menu_item_border} #{$settings.menu_item_border_color};
}
{/if}
 

.lcp.menu li:hover {
    background-color: #{$settings.menu_hovered_item_background_color};
}

.lcp.menu li:hover .lcp.menu_item_title {
    color: #{$settings.menu_hovered_item_title_color} !important;
}

.lcp.menu li:hover .lcp.menu_item_subtitle {
    color: #{$settings.menu_hovered_item_subtitle_color} !important;
}

.lcp.menu li .menu_item_label {
    margin-left: 10px;
}

.lcp.menu_close {
    position: absolute;
    right: 0;
    top: -30px;
    width: 26px;
    height: 26px;
    cursor: pointer;
    background: #{$settings.menu_close_button_background_color};
    border-radius: 50%;
    text-align: center;
    padding: 6px;
}

.lcp.menu_close svg path {
    fill: #{$settings.menu_close_button_foreground_color};
}

.lcp.menu_item_title {
    color: #{$settings.menu_item_title_color};
    line-height: 15px !important;
    padding: 4px 0px;
    text-align: left;
}

.lcp.menu_item_subtitle {
    color: #{$settings.menu_item_subtitle_color};
    font-size: 13px;
    line-height: 13px !important;
    text-align: left;
}

.lcp.menu_items {
    margin: 5px 0px !important;
    padding: 0px !important;
}
.lcp.menu_items::-webkit-scrollbar-track
{
	/*-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);*/
	border-radius: 10px;
	background-color: transparent;
}

.lcp.menu_items::-webkit-scrollbar
{
	width: 10px;
	background-color: transparent;
}

.lcp.menu_items::-webkit-scrollbar-thumb
{
	border-radius: 10px;
	/*-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,.3);*/
	background-color: rgba(0,0,0,.4);
}

.lcp.menu_items li {
    margin: 0px !important;
}

.lcp.menu_items svg {
{if $settings.menu_size == 'large'}    
    width: 40px;
    height: 40px;
{else}
    width: 30px;
    height: 30px;
{/if}
}

#lcp_chat_widget, .lcp.menu {
    position: absolute;
    z-index: 9999 !important;
}



</style>




{if $settings.enable_tawkto_integration == 'Y'}

<script>
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    
    Tawk_API.onLoad = function()
    {
        if(!Tawk_API.isChatOngoing())
            Tawk_API.hideWidget();
        else
            $('#lcp_chat_widget').hide();
    };

    Tawk_API.onChatMinimized = function()
    {
        Tawk_API.hideWidget();
        $('#lcp_chat_widget').show();
    };
    
    Tawk_API.onChatEnded = function()
    {
        Tawk_API.hideWidget();
        $('#lcp_chat_widget').show();
    };

    {if $primary_settings.send_customer_info_to_tawkto == 'Y' && !empty($lcp_session.id_customer)}
        Tawk_API.visitor = {
            name : '{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}',
            email : '{$lcp_session.customer->email|default}'
        };
    {/if}

    (function() {
        var s1=document.createElement("script"),
            s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/{$primary_settings.tawkto_site_id->{$iso_code}}/{$primary_settings.tawkto_widget->{$iso_code}}';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
    })();

   
</script>

{/if}
{if $settings.enable_facebookmessenger_integration == 'Y'}

<script>
    window.fbAsyncInit = function() {
        FB.init({
        appId            : '912333495590130',
        autoLogAppEvents : true,
        xfbml            : true,
        version          : 'v2.11'
        });

        FB.Event.subscribe('customerchat.dialogShow', function(){
            $('#lcp_chat_widget').hide();
            FB.CustomerChat.show();
            //$('.fb_customer_chat_bubble_animated_no_badge,.fb_customer_chat_bubble_animated_no_badge .fb_dialog_content').show();
        });
        FB.Event.subscribe('customerchat.dialogHide', function(){
            $('#lcp_chat_widget').show();
            FB.CustomerChat.hide();
            //$('.fb_customer_chat_bubble_animated_no_badge,.fb_customer_chat_bubble_animated_no_badge .fb_dialog_content').hide();
        });

        var fb_interval = setInterval(function() {
            if ($('.fb_dialog_content').is(':visible') )
            {
                FB.CustomerChat.hide();
                clearInterval(fb_interval);
            }
        }, 200);

    };

    (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = "https://connect.facebook.net/{$primary_settings.facebook_language->{$iso_code}}/sdk/xfbml.customerchat.js";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));

</script>

<div class="fb-customerchat" page_id="{$primary_settings.facebook_page_id}" minimized="false" greeting_dialog_display="hide" theme_color="#{$primary_settings.facebook_color_scheme}"></div>


{/if}
{if $settings.enable_smartsupp_integration == 'Y'}

<script>
    var _smartsupp = _smartsupp || {};
    _smartsupp.key = "{$primary_settings.smartsupp_key}";
    _smartsupp.hideWidget = true;

    window.smartsupp||(function(d) {
        var s,c,o=smartsupp=function(){ o._.push(arguments)};o._=[];
        s=d.getElementsByTagName('script')[0];c=d.createElement('script');
        c.type='text/javascript';c.charset='utf-8';c.async=true;
        c.src='https://www.smartsuppchat.com/loader.js?';s.parentNode.insertBefore(c,s);
    })(document);

    //smartsupp('on', 'startup', function() {  $('#chat-application').hide(); });

    {if $primary_settings.send_customer_info_to_smartsupp == 'Y' && !empty($lcp_session.id_customer)}

    smartsupp('name', "{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}");
    smartsupp('email', '{$lcp_session.customer->email|default}');
    smartsupp('variables', {
        accountId: {
            label: 'Customer ID',
            value: {$lcp_session.id_customer}
        }
    });

    {/if}
</script>


{/if}
{if $settings.enable_crisp_integration == 'Y'}

<script>
    window.$crisp = [];
    window.CRISP_WEBSITE_ID = "{$primary_settings.crisp_site_id}";
    (function() {
        d=document;
        s=d.createElement("script");
        s.src="https://client.crisp.chat/l.js";
        s.async=1;
        d.getElementsByTagName("head")[0].appendChild(s);
    })();

    $crisp.push(["on", "session:loaded", function(){
        $crisp.push(["do", "chat:hide"]);
    }]);

    $crisp.push(["on", "chat:closed", function(){
        $crisp.push(["do", "chat:hide"]);
        $('#lcp_chat_widget').show();
    }]);
    
    $crisp.push(["on", "message:received", function(){
        $crisp.push(["do", "chat:show"]);
        $('#lcp_chat_widget').hide();
    }]);

</script>

{/if}
{if $settings.enable_intercom_integration == 'Y'}

<script>
window.intercomSettings = {
    app_id: '{$primary_settings.intercom_app_id}',
    alignment: 'right',     
    horizontal_padding: 20, 
    vertical_padding: 20
};

(function() {
    var w = window;
    var ic = w.Intercom;
    if (typeof ic === "function") {
        ic('reattach_activator');
        ic('update', w.intercomSettings);
    } else {
        var d = document;
        var i = function() {
            i.c(arguments);
        };
        i.q = [];
        i.c = function(args) {
            i.q.push(args);
        };
        w.Intercom = i;
        var l = function() {
            var s = d.createElement('script');
            s.type = 'text/javascript';
            s.async = true;
            s.src = 'https://widget.intercom.io/widget/{$primary_settings.intercom_app_id}';
            var x = d.getElementsByTagName('script')[0];
            x.parentNode.insertBefore(s, x);
        };
        if (document.readyState === 'complete') {
            l();
        } else if (w.attachEvent) {
            w.attachEvent('onload', l);
        } else {
            w.addEventListener('load', l, false);
        }
    }
})();

Intercom('onHide', function() {
    $('#lcp_chat_widget').show();
});

</script>

{/if}
{if $settings.enable_vk_integration == 'Y'}

<script src="http://vk.com/js/api/openapi.js?125"; type="text/javascript"></script>
<div id="vk_community_messages"></div>
<script>
    var vk_widget = VK.Widgets.CommunityMessages("vk_community_messages", '{$primary_settings.vk_page_id}', {
        disableButtonTooltip: 1,
        welcomeScreen: 0,
        expanded: 0,
        buttonType: 'no_button',
        widgetPosition: 'right'
    });  

</script>

{/if}
{if $settings.enable_zendesk_integration == 'Y'}

<script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key={$primary_settings.zendesk_widget_id}"> </script>

<script>
zE('webWidget:on', 'chat:connected', function() {
    zE('webWidget', 'hide');
});
zE('webWidget:on', 'open', function(){
    $('#lcp_chat_widget').hide();
});
zE('webWidget:on', 'close', function(){
    zE('webWidget', 'hide');
    $('#lcp_chat_widget').show();
});
zE('webWidget:on', 'chat.unreadMsgs', function(msgs) {
    $('#lcp_chat_widget').hide();
    zE('webWidget', 'show');
    zE('webWidget', 'open');
});
{if $primary_settings.send_customer_info_to_zendesk == 'Y' && !empty($lcp_session.id_customer)}
    zE('webWidget', 'identify', {
        name : "{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}",
        email : '{$lcp_session.customer->email|default}'
    });
{/if}

</script>

{/if}
{if $settings.enable_skype_integration == 'Y'}

<script src="https://swc.cdn.skype.com/sdk/v1/sdk.min.js"></script>
<span 
    class="skype-chat" 
    id="lcp_skype_widget"
    style="display: none"
    data-can-close="true" 
    data-can-collapse="true"
    data-can-upload-file="true"
    data-show-header="true"
    data-entry-animation="true"
    data-contact-id="{$primary_settings.skype_id}" 
    data-color-message="{$primary_settings.skype_message_color}"
></span>


{/if}
{if $settings.enable_zalo_integration == 'Y'}

<div class="zalo-chat-widget" data-oaid="{$primary_settings.zalo_account_id}" data-welcome-message="{$primary_settings.zalo_welcome_message->{$iso_code}}" data-autopopup="0" data-width="{$primary_settings.zalo_width}" data-height="{$primary_settings.zalo_height}"></div>
<script src="https://sp.zalo.me/plugins/sdk.js"></script>

{/if}

{if $settings.enable_livehelper_integration == 'Y'}
<script>
    var LHCChatOptions = {};

    LHCChatOptions.opt = {
        widget_height: {$primary_settings.livehelper_height},
        widget_width: {$primary_settings.livehelper_width},
        popup_height: {$primary_settings.livehelper_popup_width},
        popup_width: {$primary_settings.livehelper_popup_height},
    };

    (function() {
        var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;
        var refferer = (document.referrer) ? encodeURIComponent(document.referrer.substr(document.referrer.indexOf('://')+1)) : '';
        var location  = (document.location) ? encodeURIComponent(window.location.href.substring(window.location.protocol.length)) : '';
        po.src = '{$primary_settings.livehelper_installation_url}/chat/getstatus/(click)/internal/(ma)/br/(position)/bottom_right/(check_operator_messages)/true/(top)/350/(units)/pixels?r='+refferer+'&l='+location;
        var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);
    })();

    lh_inst.chatClosedCallback = function() {
        $('#lcp_chat_widget').show();
    };

    lh_inst.chatOpenedCallback = function() {
        $('#lcp_chat_widget').hide();
    };

</script>
{/if}

{if $settings.enable_livechat_integration == 'Y'}

<script>
    window.__lc = window.__lc || {};
    window.__lc.license = {$primary_settings.livechat_license_id};
    (function() {
        var lc = document.createElement('script'); lc.type = 'text/javascript'; lc.async = true;
        lc.src = ('https:' == document.location.protocol ? 'https://' : 'http://') + 'cdn.livechatinc.com/tracking.js';
        var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(lc, s);
    })();

    var LC_API = LC_API || {};

    var livechat_chat_started = false;

    LC_API.on_before_load = function() {
        LC_API.hide_chat_window();
    };

    LC_API.on_after_load = function() {
        LC_API.hide_chat_window();
        {if $primary_settings.send_customer_info_to_livechat == 'Y' && !empty($lcp_session.id_customer)}
            LC_API.set_visitor_name('{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}');
            LC_API.set_visitor_email('{$lcp_session.customer->email|default}');
        {/if}
    };

    LC_API.on_chat_window_minimized = function() {
        LC_API.hide_chat_window();
        $('#lcp_chat_widget').show();
    };

    LC_API.on_message = function(data) {
        LC_API.open_chat_window();
        $('#lcp_chat_widget').hide();
    };

    LC_API.on_chat_started = function() {
        livechat_chat_started = true;
    };

</script>

{/if}
{if $settings.enable_tidio_integration == 'Y'}

    {if $primary_settings.send_customer_info_to_livechat == 'Y' && !empty($lcp_session.id_customer)}
    <script>
        document.tidioIdentify = {
            email: '{$lcp_session.customer->email|default}',
            name: "{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}",
        };
        document.tidioChatLang = "{$iso_code}";
    </script>
    {/if}

<script src="//code.tidio.co/{$primary_settings.tidio_public_key}.js"></script>
<script>
    if (window.tidioChatApi) 
    {
        window.tidioChatApi.on("ready", function() { window.tidioChatApi.hide(); } );
        window.tidioChatApi.on("close", function() { window.tidioChatApi.hide(); $('#lcp_chat_widget').show(); } );
    }
    else 
    {
        document.addEventListener("tidioChat-ready", function() { window.tidioChatApi.hide(); } );
        document.addEventListener("tidioChat-close", function() { window.tidioChatApi.hide(); $('#lcp_chat_widget').show(); } );
    }
</script>

{/if}
{if $settings.enable_livezilla_integration == 'Y'}

<script type="text/javascript" id="" src="{$primary_settings.livezilla_script_url}"></script>

<script>
// ascundem chat-ul...
var livezilla_interval1 = setInterval(function() {
        if ($('#lz_overlay_wm').is(':visible'))
        {
            $('#lz_overlay_wm').hide();
            OverlayChatWidgetV2.Hide();
            clearInterval(livezilla_interval1);
        }
    }, 300);
</script>

{/if}

{if $settings.enable_jivosite_integration == 'Y'}

    <style type="text/css">
        .globalClass_ET {
            display: none
        }
        .globalClass_ET.active {
            display: block
        }
    </style>
    <script src="//code.jivosite.com/widget.js" data-jv-id="{$primary_settings.jivosite_id}" async></script>
    <script>
        {if $primary_settings.send_customer_info_to_jivosite == 'Y' && !empty($lcp_session.id_customer)}
        function jivo_onLoadCallback(state) 
        {
            jivo_api.setContactInfo({
                "name": "{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}",
                "email": "{$lcp_session.customer->email|default}"
            }); 
        }
        {/if}
        function jivo_onChangeState(state) 
        {
            if (state == 'chat' || state == 'offline' || state == 'introduce') 
            {
                $('.globalClass_ET').addClass('active');
                $('#lcp_chat_widget').hide();
            }
            if (state == 'call' || state == 'chat/call') 
            {
                $('.globalClass_ET').addClass('active');
                $('#lcp_chat_widget').hide();
            }
            if (state == 'label' || state == 'chat/min')
            {
                $('.globalClass_ET').removeClass('active');
                $('#lcp_chat_widget').show();
            }
        } 
    </script>

{/if}

{if $settings.enable_zoho_integration == 'Y'}
<script>
{literal}    
        var $zoho=$zoho || {};

        $zoho.salesiq = $zoho.salesiq || {widgetcode:"{/literal}{$primary_settings.zoho_widget_id|default}{literal}", values:{},ready:function(){}};var d=document;s=d.createElement("script");s.type="text/javascript";s.id="zsiqscript";s.defer=true;s.src="https://salesiq.zoho.eu/widget";t=d.getElementsByTagName("script")[0];t.parentNode.insertBefore(s,t);d.write("<div id='zsiqwidget'></div>");
        $zoho.salesiq.ready=function()
        {
            $zoho.salesiq.floatbutton.visible("hide");
            $zoho.salesiq.floatwindow.minimize(function() {
                $('#lcp_chat_widget').show();
            });
            $zoho.salesiq.floatwindow.close(function() {
                $('#lcp_chat_widget').show();
            });
        }
{/literal}
</script>
{/if}

{if $settings.enable_freshchat_integration == 'Y'}
<script>
{literal}
    function initFreshChat() 
    {
        window.fcWidget.init({
            token: "{/literal}{$primary_settings.freshchat_token|default}{literal}",
            host: "{/literal}{$primary_settings.freshchat_host|default}{literal}"
        });
        window.fcWidget.on("widget:closed", function(resp) {
            $('#lcp_chat_widget').show();
        });
        {if $primary_settings.send_customer_info_to_freshchat == 'Y' && !empty($lcp_session.id_customer)}
            window.fcWidget.user.setProperties({
                firstName: "{/literal}{$lcp_session.customer->firstname|default}{literal}",
                lastName: "{/literal}{$lcp_session.customer->lastname|default}{literal}",
                email: "{/literal}{$lcp_session.customer->email|default}{literal}"
            });
        {/if}
    }
    function initialize(i,t){var e;i.getElementById(t)?initFreshChat():((e=i.createElement("script")).id=t,e.async=!0,e.src="{/literal}{$primary_settings.freshchat_host|default}{literal}/js/widget.js",e.onload=initFreshChat,i.head.appendChild(e))}function initiateCall(){initialize(document,"freshchat-js-sdk")}window.addEventListener?window.addEventListener("load",initiateCall,!1):window.attachEvent("load",initiateCall,!1);
{/literal}
</script>
{/if}

{if $settings.enable_phplive_integration == 'Y'}

    <script>
        {if $primary_settings.send_customer_info_to_phplive == 'Y' && !empty($lcp_session.id_customer)}
            var phplive_v = new Object ;
                phplive_v["name"] = "{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}" ;
                phplive_v["email"] = "{$lcp_session.customer->email|default}" ;
        {/if}
        (function() {
            var phplive_href = encodeURIComponent( location.href ) ;
            var phplive_e_1576807307 = document.createElement("script") ;
            phplive_e_1576807307.type = "text/javascript" ;
            phplive_e_1576807307.async = true ;
            phplive_e_1576807307.src = "{$primary_settings.phplive_widget_url|default}?v=1%7C1576807307%7C2%7C&r="+phplive_href;
            document.getElementById("phplive_btn_1576807307").appendChild( phplive_e_1576807307 ) ;
            if ( [].filter ) { document.getElementById("phplive_btn_1576807307").addEventListener( "click", function(){ phplive_launch_chat_1() } ) ; } else { document.getElementById("phplive_btn_1576807307").attachEvent( "onclick", function(){ phplive_launch_chat_1() } ) ; }
        })() ;
        function phplive_callback_minimize() {
                $('#lcp_chat_widget').show();
                phplive_embed_window_close(1);
        }
        function phplive_callback_close() {
                $('#lcp_chat_widget').show();
        }


    </script>

{/if}

{if $settings.enable_paldesk_integration == 'Y'}

<script>
    {if $primary_settings.send_customer_info_to_paldesk == 'Y' && !empty($lcp_session.id_customer)}
        custom_user_data = {
            externalId: "{$lcp_session.customer->id|default}",
            email: "{$lcp_session.customer->email|default}",
            firstname: "{$lcp_session.customer->firstname|default}",
            lastname: "{$lcp_session.customer->lastname|default}"
        };
    {/if}

    var s=document.createElement("script");s.async=!0,s.src="https://paldesk.io/api/widget-client?apiKey={$primary_settings.paldesk_api_key|default}",s.onload=function(){
        "undefined"!==typeof custom_user_data&&(beebeeate_config.user_data=custom_user_data),BeeBeeate.widget.new(beebeeate_config)
    };
    if(document.body) {
        document.body.appendChild(s)
    } else if(document.head) {
        document.head.appendChild(s)
    }

</script>


{/if}

{if $settings.enable_hubspot_integration == 'Y'}

<script>

        if (window.HubSpotConversations) {
            initHubspotEvents();
        } else {
            window.hsConversationsOnReady = [
                () => {
                    initHubspotEvents();
                },
            ];
        }
    function initHubspotEvents() {
        window.HubSpotConversations.on('conversationStarted', payload => {
            $('#lcp_chat_widget').hide();
            $('#hubspot-messages-iframe-container').addClass('active');
            window.HubSpotConversations.widget.open();
            var hubspot_interval = setInterval(function() {
                if ($('#hubspot-messages-iframe-container').height() < 200)
                { 
                    $('#hubspot-messages-iframe-container').removeClass('active');
                    $('#lcp_chat_widget').show();
                    clearInterval(hubspot_interval);
                }
            }, 300);
        });
        window.HubSpotConversations.on('unreadConversationCountChanged', payload => {
            $('#lcp_chat_widget').hide();
            $('#hubspot-messages-iframe-container').addClass('active');
            window.HubSpotConversations.widget.open();
            var hubspot_interval = setInterval(function() {
                if ($('#hubspot-messages-iframe-container').height() < 200)
                { 
                    $('#hubspot-messages-iframe-container').removeClass('active');
                    $('#lcp_chat_widget').show();
                    clearInterval(hubspot_interval);
                }
            }, 300);
        });
    }

</script>

{/if}

{if $settings.enable_socialintents_integration == 'Y'}

<script>

    function onSIApiReady() 
    {
        SI_API.hidePopup();
        SI_API.hideTab();

        setTimeout(function() {
            SI_API.hidePopup();
            SI_API.hideTab();
        }, 300);
        {if $primary_settings.send_customer_info_to_socialintents == 'Y' && !empty($lcp_session.id_customer)}
            SI_API.setChatInfo("{$lcp_session.customer->firstname|default} {$lcp_session.customer->lastname|default}", '{$lcp_session.customer->email|default}');
        {/if}
        SI_API.onChatClosed = function() {
            SI_API.hideTab();
            SI_API.hidePopup();
            $('#lcp_chat_widget').show();
        };
        SI_API.onChatOpened = function() {
            $('#lcp_chat_widget').hide();
            SI_API.showTab();
        };
    };

</script>

{/if}

<script type="text/javascript">
{literal}

    function processMenuItemClick(_this)
    {
        if ($(_this).data('menuitem-action') == 'link')
        {
            var link = $(_this).data('menuitem-link');
            // daca e link whatsapp
            link = link.replace('web.whatsapp.com', '{/literal}{$primary_settings.whatsapp_url|default}{literal}');

            var target = ($(_this).data('menuitem-target') == 'new_window') ? '_blank' : '_self';
            window.open(link, target);
        }
        else 
        {
            var integration = $(_this).data('menuitem-integration');
            
            // hide the chat menu
            $('#lcp_chat_widget').hide();

            if (integration == 'standalone')
            {
                $('#lcp_chat_widget').show();
                $('#livechatpro_iframe').show();
            }
            else if (integration == 'tawkto')
            {
                Tawk_API.showWidget(); 
                Tawk_API.maximize();   
            }
            else if (integration == 'facebookmessenger')
            {
                //$('.fb_customer_chat_bubble_animated_no_badge,.fb_customer_chat_bubble_animated_no_badge .fb_dialog_content').show();
                FB.CustomerChat.showDialog();
            }
            else if (integration == 'smartsupp')
            { 
                $('#chat-application').show();
                smartsupp('chat:open');

                // if the widget is minimized we close it and open the menu
                var smartsupp_interval = setInterval(function() {
                    if ($('#chat-application').height() < 300 && $('#chat-application').is(':visible') )
                    {
                        console.log('smartsupp is closed');
                        $('#chat-application').hide();
                        $('#lcp_chat_widget').show();
                        clearInterval(smartsupp_interval);
                    }
                }, 300);
            }
            else if (integration == 'crisp')
            {
                $crisp.push(["do", "chat:show"]);
                $crisp.push(["do", "chat:open"]);
            }
            else if (integration == 'intercom')
            {
                Intercom('show');
            }
            else if (integration == 'vk')
            {
                vk_widget.expand();
            }
            else if (integration == 'zendesk')
            {
                zE('webWidget', 'show');
                zE('webWidget', 'open');
            }
            else if (integration == 'skype')
            {
                $('#lcp_skype_widget').show();
                SkypeWebControl.SDK.Chat.showChat();
                SkypeWebControl.SDK.Chat.startChat({
                    ConversationId: '{/literal}{$primary_settings.skype_id|default}{literal}',
                    ConversationType: 'agent'
                });

                // if the widget is minimized we close it and open the menu
                var skype_interval = setInterval(function() {
                    if ($('#lcp_skype_widget .swcChat_lwc').hasClass('close-chat'))
                    {
                        console.log('skype is closed');
                        $('#lcp_chat_widget').show();
                        clearInterval(skype_interval);
                    }
                }, 300);

            }
            else if (integration == 'zalo')
            {
                ZaloSocialSDK.openChatWidget();
                // if the widget is minimized we close it and open the menu
                var zalo_interval = setInterval(function() {
                    if ($('#zalo-chat-widget').height() < 100)
                    {
                        console.log('zalo is closed');
                        $('#lcp_chat_widget').show();
                        clearInterval(zalo_interval);
                    }
                }, 300);
            }
            else if (integration == 'livehelper')
            {
                lh_inst.lh_openchatWindow();
            }
            else if (integration == 'livechat')
            {
                LC_API.open_chat_window();
            }
            else if (integration == 'tidio')
            {
                tidioChatApi.show();
                tidioChatApi.open();
            }
            else if (integration == 'livezilla')
            {
                $('#lz_overlay_wm').show();
                OverlayChatWidgetV2.Show();
                // if the widget is minimized we close it and open the menu
                var livezilla_interval = setInterval(function() {
                    if (!$('#lz_overlay_chat').is(':visible'))
                    {
                        $('#lcp_chat_widget').show();
                        $('#lz_overlay_wm').hide();
                        clearInterval(livezilla_interval);
                    }
                }, 300);
            }
            else if (integration == 'jivosite')
            {
                jivo_api.open();
            }
            else if (integration == 'zoho')
            {
                $zoho.salesiq.floatwindow.visible('show');
            }
            else if (integration == 'freshchat')
            {
                window.fcWidget.show();
                window.fcWidget.open();
            }
            else if (integration == 'phplive')
            {
                phplive_launch_chat_1();
            }
            else if (integration == 'paldesk')
            {
                window.BeeBeeate.widget.openChatWindow();
                var paldesk_interval = setInterval(function(){
                    if ($('#paldesk-widget-mainframe').height() < 100)
                    { 
                        $('#lcp_chat_widget').show();
                        clearInterval(paldesk_interval);
                    }
                }, 300);
            }
            else if (integration == 'hubspot')
            {
                window.HubSpotConversations.widget.open();
                $('#hubspot-messages-iframe-container').addClass('active');
                var hubspot_interval = setInterval(function() {
                    if ($('#hubspot-messages-iframe-container').height() < 200)
                    { 
                        $('#hubspot-messages-iframe-container').removeClass('active');
                        $('#lcp_chat_widget').show();
                        clearInterval(hubspot_interval);
                    }
                }, 300);
            }
            else if (integration == 'socialintents')
            {
                SI_API.showTab();
                SI_API.showPopup();
            }
        }

    }

    // it is unused
    function hideMenu() {
        $('.lcp.menu').hide();
    }

    function processMessageButtonClick(_this, e)
    {
        // daca este doar un item in meniu atunci sa fac direct click pe el.
        if ($('.lcp.menu_items li').length == 1)
        {
            $('[id^="lcp_menu_item_"]').triggerHandler('click');
            e.preventDefault(); 
            return;
        }

        if (lcp_device_type == 'computer')
        {
            // FOR IE 11 COMPATIBILITY
            var menu_position_css = {'bottom':  $(_this).outerHeight() + 10 +'px', 'width': lcp_menu_width+'px'}
                menu_position_css[lcp_button_orientation] = '0px';
            $('.lcp.menu').css(menu_position_css);
           // FOR OTHER BROWSERS
           //$('.lcp.menu').css({'bottom':  $(_this).outerHeight() + 10 +'px', 'width': lcp_menu_width+'px', [lcp_button_orientation]: '0px'});
        }
        else 
        {
            // FOR IE 11 COMPATIBILITY
            var menu_position_css = {'bottom':  $(_this).outerHeight() + 10 +'px', 'width': $(window).width() - parseInt(lcp_button_offset_x)+'px'};
                menu_position_css[lcp_button_orientation] = '-'+parseInt(lcp_button_offset_x) / 2 +'px';
            $('.lcp.menu').css(menu_position_css);

            // FOR OTHER BROWSERS
            //$('.lcp.menu').css({'bottom':  $(_this).outerHeight() + 10 +'px', 'width': $(window).width() - parseInt(lcp_button_offset_x)+'px', [lcp_button_orientation]: '-'+parseInt(lcp_button_offset_x) / 2 +'px' });
        }

        // FOR IE 11 COMPATIBILITY
        var prompt_messages_position_css = {'bottom':  '10px'};
            prompt_messages_position_css[lcp_button_orientation] = $(_this).outerWidth()  + 10 +'px';
        $('.lcp.prompt_messages').css(prompt_messages_position_css);

        // FOR OTHER BROWSERS
       // $('.lcp.prompt_messages').css({'bottom':  '10px', [lcp_button_orientation]:  $(_this).outerWidth()  + 10 +'px'});
        
        $('.lcp.menu').toggle();
    }

    function showPromptMessages()
    {
        var preloader = '<img src="{/literal}{$module_path}{literal}views/img/3point_loader.svg" alt="" style="width: 80px; height: 18px;">';
        //console.log(lcp_prompt_messages);

        $('#prompt_messages_div').addClass('hidden');
        setTimeout( function() {
            $.each( lcp_prompt_messages, function( key, value ) {
                if (value.enabled == 'Y')
                {
                    setTimeout( function() {
                        $('#prompt_messages_div').removeClass('hidden');
                        $('#prompt_messages_div').html(preloader);
                        setTimeout( function() {
                            $('#prompt_messages_div').html(value.message[lcp_iso_code]);
                        }, lcp_prompt_typing_animation_time * 1000); 
                    }, (key * lcp_prompt_message_show_time * 1000) + (lcp_prompt_typing_animation_time * 1000) );  
                }
            });
           
        }, lcp_prompt_delay_first_message * 1000); 
    }


$(document).ready(function()
{
    // elable draggable
    {/literal}{if $settings.button_enable_drag == 'Y'}
        $('.lcp.message_button').draggable();
    {/if}{literal}

    // FOR IE11
    var prompt_messages_position_css = {'bottom':  '10px'};
        prompt_messages_position_css[lcp_button_orientation] = $('.lcp.message_button').outerWidth()  + 10 +'px';
        $('.lcp.prompt_messages').css(prompt_messages_position_css);

    // FOR OTHER
    //$('.lcp.prompt_messages').css({'bottom':  '10px', [lcp_button_orientation]:  $('.lcp.message_button').outerWidth()  + 10 +'px'});
    
    var loop_delay = (parseInt(lcp_prompt_delay_first_message) + 
                    parseInt(Object.keys(lcp_prompt_messages).length * lcp_prompt_message_show_time) + 
                    parseInt(Object.keys(lcp_prompt_messages).length * lcp_prompt_typing_animation_time)) * 1000;

    if (lcp_prompt_loop_messages == 'Y')
    {
        showPromptMessages();
        setInterval(function() {
            showPromptMessages();
        }, loop_delay );
    }
    else 
        showPromptMessages();


    /*$.ajax({
        type: "POST",
        url: '{/literal}{$module_url}{literal}ajax.php?token={/literal}{$ajax_token}{literal}&type=getPromptMessage',
        data: {'data': { id: 4 }},
        success: function(result) {
            var res = JSON.parse(result);
            $('#prompt_messages_div').html(res.message['en']);
            
        },
    });*/


});
{/literal}
</script>
 