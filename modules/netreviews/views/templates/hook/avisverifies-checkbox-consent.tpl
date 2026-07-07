<!--
* 2012-2022 NetReviews
*
*  @author    NetReviews SAS <contact@avis-verifies.com>
*  @copyright 2018 NetReviews SAS
*  @version   Release: $Revision: 7.9.8
*  @license   NetReviews
*  @date      02/03/2022
*  International Registered Trademark & Property of NetReviews SAS
-->

<div id="checkboxNetreviewsConsent">
    <input id="netreviews-url-for-ajax" type="hidden" value="{$url|escape:'htmlall':'UTF-8'}">
    <input id="netreviews-id-shop" type="hidden" value="{$idShop|escape:'htmlall':'UTF-8'}">
    <input id="netreviews-group-name" type="hidden" value="{$groupName|escape:'htmlall':'UTF-8'}">
    <input id="netreviews-id-customer" type="hidden" value="{$idCustomer|escape:'htmlall':'UTF-8'}">
    <input id="netreviews-version-presta" type="hidden" value="{$prestashopVersion|escape:'htmlall':'UTF-8'}">
    <label><input id="checkbox" type="checkbox" name="consent_netreviews"> {l s='J\'accepte de recevoir une demande d\'avis de la part de la société Echte Bewertungen suite à ma commande.' mod='netreviews'}</label>
</div>