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

<script>
    var lcp_device_type = '{$settings.device_type}';
    var lcp_iso_code = '{$iso_code}';
</script>

{if !empty($product_menu_items_active)}

    <div class="lcp product_menu">
        <ul class="lcp product_menu_items">
            {foreach from=$menu_items key=key item=item}
            {if $item.menu_item_status == 'not_closed' && $item.show_in_product == 'Y'}
                {if $settings.device_type != 'computer' && $item.menu_item_hide_on_mobile == 'Y'}
                {else}
                <li onclick="processMenuItemClick( $('#lcp_menu_item_{$key}') )" id="lcp_product_menu_item_{$key}" class="lcp product_menu_item" data-productmenuitem-action="{$item.menu_item_action}" data-productmenuitem-link="{$item.menu_item_link}" data-productmenuitem-target="{$item.menu_item_target}" data-productmenuitem-integration="{$item.menu_item_integration}">
                        {$item.menu_item_button_icon_svg_code nofilter}
                        <div class="lcp product_menu_item_label">
                            <div class="lcp product_menu_item_title">{$item.menu_item_title->{$iso_code}}</div>
                        </div>
                        <style>#lcp_product_menu_item_{$key} { background-color: {if empty($item.menu_item_icon_color)}#cccccc{else}#{$item.menu_item_icon_color};{/if} } #lcp_product_menu_item_{$key} svg path { fill: #ffffff; }</style>
                    </li>
                {/if}
            {/if}
            {/foreach}
        </ul>
    </div>

{/if}

<style>

.lcp.product_menu {
    font-family: Segoe UI, Frutiger, Frutiger Linotype, Dejavu Sans, Helvetica Neue, Arial, sans-serif;
    font-size: 15px;
}

.lcp.product_menu_items {
    margin: 5px 0px !important;
    padding: 0px !important;
}

.lcp.product_menu_items li {
    margin: 5px 0px !important;
    padding: 5px 10px;
    cursor: pointer;
    display: flex;
    line-height: 25px;
    border-radius: 7px;
    border-bottom: 3px solid rgba(0, 0, 0, 0.3);
}

.lcp.product_menu_items li:hover {
    background-color: #{$settings.menu_hovered_item_background_color};
}

.lcp.product_menu_items li .product_menu_item_label {
    margin-left: 10px;
}

.lcp.product_menu_items svg {
    width: 30px;
    height: 30px;
}

.lcp.product_menu_item_title {
    color: white;
    line-height: 15px !important;
    padding: 4px 0px;
    text-align: left;
}

</style>

 