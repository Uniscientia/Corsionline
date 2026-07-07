{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2017 Globo ., Jsc
* @license   please read license in file license.txt
* @link	     http://www.globosoftware.net
*/
*}

{extends file="helpers/view/view.tpl"}
{block name="override_tpl"}
<div class="row globo_info">
    <div class="col-sm-2">
        <a target="_blank" href="https://addons.prestashop.com/en/2_community-developer?contributor=99186" title="Globo">
            <img class="globo_logo" src="../modules/g_customnumberpro/views/img/logo-300.png" alt="Globo" />
        </a>
    </div>
    <div class="col-sm-8">
        <ul class="other_globo_module">
            <li>
                <div class="globo_logo_wp">
                    <a target="_blank" href="https://addons.prestashop.com/en/contact-forms-surveys/22563-form-builder-contact-form-product-cms-quote-form.html" title="Form Builder - contact form, product, cms, quote Form Module">
                        <img class="globo_logo" src="../modules/g_customnumberpro/views/img/22563.jpg" alt="Form Builder - contact form, product, cms, quote Form Module" />
                    </a>
                </div>
                <div class="globo_module_content">
                    <p class="globo_module_content_title">Form Builder - contact form, product, cms, quote Form Module</p>
                    <p class="globo_module_content_des">Allows you to create any kind of forms with Bootstrap & Responsive. Easy to use by drag & drop components to build your form.</p>
                </div>
                <a class="discover_btn" target="_blank" href="https://addons.prestashop.com/en/contact-forms-surveys/22563-form-builder-contact-form-product-cms-quote-form.html" title="Form Builder - contact form, product, cms, quote Form Module">Discover</a>
            </li>
            <li>
                <div class="globo_logo_wp">
                    <a target="_blank" href="https://addons.prestashop.com/en/accounting-invoicing/21817-pdf-invoice-template-delivery-custom-number.html" title="PDF Invoice Template + Delivery + Custom Number Module">
                        <img class="globo_logo" src="../modules/g_customnumberpro/views/img/21817.jpg" alt="PDF Invoice Template + Delivery + Custom Number Module" />
                    </a>
                </div>
                <div class="globo_module_content">
                    <p class="globo_module_content_title">PDF Invoice Template + Delivery + Custom Number Module</p>
                    <p class="globo_module_content_des">Editing Prestashop invoice template is easier with the module. The module has 20 pre-made invoice templates and custom number of order, invoice, delivery. Custom Prestashop invoice...</p>
                </div>
                <a class="discover_btn" target="_blank" href="https://addons.prestashop.com/en/accounting-invoicing/21817-pdf-invoice-template-delivery-custom-number.html" title="PDF Invoice Template + Delivery + Custom Number Module">Discover</a>
            </li>
            <li>
                <div class="globo_logo_wp">
                    <a target="_blank" href="https://addons.prestashop.com/en/data-migration-backup/48067-prestashop-migrate-tool-upgrade-to-prestashop-17.html" title="Prestashop Migrate Tool - Upgrade to Prestashop 1.7 Module">
                        <img class="globo_logo" src="../modules/g_customnumberpro/views/img/48067.jpg" alt="Prestashop Migrate Tool - Upgrade to Prestashop 1.7 Module" />
                    </a>
                </div>
                <div class="globo_module_content">
                    <p class="globo_module_content_title">Prestashop Migrate Tool - Upgrade to Prestashop 1.7 Module</p>
                    <p class="globo_module_content_des">Speedily upgrade PrestaShop 1.6 to PrestaShop 1.7 with ease. Migrate all your store data and keep it advanced and up-to-the-minute while saving tons of time and money with “Prestashop...</p>
                </div>
                <a class="discover_btn" target="_blank" href="https://addons.prestashop.com/en/data-migration-backup/48067-prestashop-migrate-tool-upgrade-to-prestashop-17.html" title="Prestashop Migrate Tool - Upgrade to Prestashop 1.7 Module">Discover</a>
            </li>
        </ul>
    </div>
    <div class="col-sm-2">
        <a target="_blank" href="https://addons.prestashop.com/en/2_community-developer?contributor=99186" title="Globo" class="btn btn-primary globo_view_more">See all our modules</a>
    </div>
</div>
<div class="row">
	<div class="col-sm-2">
        <div class="list-group" id="gwadvancedinvoice_tabs">
            {if isset($tabs) && $tabs}
                {foreach $tabs as $tab}
                    <a class="list-group-item {$tab.id|escape:'html':'UTF-8'} {if isset($tab.active) && $tab.active}active{/if}" id="{$tab.id|escape:'html':'UTF-8'}" href="">{$tab.label|escape:'html':'UTF-8'}</a>
                {/foreach}
            {/if}
        </div>
	</div>
	<div class="col-sm-10">
        {if isset($contents) && $contents}
            {foreach $contents as $key=> $content}
        		<div id="{$key|escape:'html':'UTF-8'}_wp" class="{if isset($content.active) && $content.active}active{/if} gwadvancedinvoice_tab_content">
                    {if isset($isps17) && $isps17 == 1}
                        {$content.content nofilter}{* html content (generate by HelperForm). No need to escape*}
                    {else}
                        {$content.content}{* html content (generate by HelperForm). No need to escape*}   
                    {/if}
        		</div>
            {/foreach}
        {/if}
	</div>
</div>
{addJsDefL name=confirm_delete_text}{l s='Are you sure you want to delete this rule?' js=1 mod='g_customnumberpro'}{/addJsDefL}

{/block}
