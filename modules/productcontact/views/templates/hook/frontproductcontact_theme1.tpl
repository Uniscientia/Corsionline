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

<input type="hidden" value="{$id_product|escape:'htmlall':'UTF-8'}" name="id_product" id="id_product">
<input type="hidden" value="{$id_module|escape:'htmlall':'UTF-8'}" name="id_module" id="id_module">
<li style="text-align:center;list-style: outside none none;margin-bottom:10px;margin-top: 10px; margin-right: 275px;">
    <button id="contact_products" class="btn btn-primary hide_contact_button">
        <span>{if empty($link_text)}{l s='Ask About This Product' mod='productcontact'}{else}{$link_text|escape:'htmlall':'UTF-8'}{/if}</span>
    </button>
</li>