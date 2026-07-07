{*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
* We offer the best and most useful modules PrestaShop and modifications for your online store.
*
* @category  PrestaShop Module
* @author    knowband.com <support@knowband.com>
* @copyright 2018 Knowband
* @license   see file: LICENSE.txt
*}
<script>
    //SDK code necessary to load the Facebook plugins
    window.fbAsyncInit = function() {
        FB.init({
          appId            : '{$fb_app_id|escape:'htmlall':'UTF-8'}',
          autoLogAppEvents : true,
          xfbml            : true,
          version          : 'v3.0'
        });
    };
    (function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    /*start:changes made by aayushi on 5th June 2019 to remove facebook sdk.js error */
    {*js.src = "//connect.facebook.net/{Context::getContext()->language->iso_code|escape:'htmlall':'UTF-8'}_{Context::getContext()->country->iso_code|escape:'htmlall':'UTF-8'}/sdk.js";*}
    js.src = "//connect.facebook.net/{Context::getContext()->language->iso_code|escape:'htmlall':'UTF-8'}_{Context::getContext()->country->iso_code|escape:'htmlall':'UTF-8'}/sdk/xfbml.customerchat.js";
    /*end:changes made by aayushi on 5th June 2019 to remove facebook sdk.js error */
    fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script>
<div class="fb-customerchat" page_id="{$fb_page_id|escape:'htmlall':'UTF-8'}" {if $greeting_message_delay != ''}greeting_dialog_delay="{$greeting_message_delay|escape:'htmlall':'UTF-8'}"{/if} {if $loggedinmessage != ''}logged_in_greeting="{$loggedinmessage|escape:'htmlall':'UTF-8'}"{/if}  theme_color="{$fb_theme_color|escape:'htmlall':'UTF-8'}" {if $loggedoutmessage != ''}logged_out_greeting="{$loggedoutmessage|escape:'htmlall':'UTF-8'}"{/if}></div>