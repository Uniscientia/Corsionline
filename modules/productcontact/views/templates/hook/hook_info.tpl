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
*  @author    FME Modules
*  @copyright 2020 fmemodules All right reserved
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*}

<div class="alert alert-info">
    {if Tools::version_compare(_PS_VERSION_, '1.7.0.0', '>=')}
        <p>{l s='When you choose location as displayCustomProductContact then please add this hook on your product page you already have in your theme.' mod='productcontact'}<br> 
        <strong>themes/YOUR_THEME/templates/catalog/product.tpl</strong>{l s=' by editing like {hook h=\'displayCustomProductContact\'}' mod='productcontact'}</p>
    {else}
       <p>{l s='When you choose location as displayCustomProductContact then please add this hook on your product page you already have in your theme.' mod='productcontact'}<br> 
        <strong>themes/YOUR_THEME/product.tpl</strong>{l s=' by editing like {hook h=\'displayCustomProductContact\'}' mod='productcontact'}</p>
    {/if}
</div>