{*
* 2007-2023 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2023 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

<div class="panel col-lg-12">
  <div class="panel-heading"> {l s='AI Reviews' mod='aireviewgenerator'}
    <span class="panel-heading-action">
    </span>
  </div>
  <div class="table-responsive-row clearfix">
    <table class="table">
      <thead>
        <tr class="nodrag nodrop">
          <th class="">
            <span class="title_box active">{l s='ID' mod='aireviewgenerator'}
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Review title' mod='aireviewgenerator'} 
            </span>
          </th>
          
          <th class="">
            <span class="title_box">{l s='Review' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Author' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Rating' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Product' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Date' mod='aireviewgenerator'} 
            </span>
          </th>

          <th class="">
            <span class="title_box">{l s='' mod='aireviewgenerator'} 
            </span>
          </th>
        </tr>
      </thead>
      <tbody>
        {if isset($final_reviews) && !empty($final_reviews)}
        
        {foreach from=$final_reviews item=rule}
        <tr class="odd">
          <td>{$rule.id_product_comment|escape:'htmlall':'UTF-8'}</td>
          <td>{$rule.title|escape:'htmlall':'UTF-8'}</td>
          
          <td>{$rule.content|escape:'htmlall':'UTF-8'}</td>

          <td>{$rule.customer_name|escape:'htmlall':'UTF-8'}</td>
          <td>{$rule.grade|escape:'htmlall':'UTF-8'}/5</td>
          <td>{$rule.product_name|escape:'htmlall':'UTF-8'}</td>
          <td>{$rule.date_add|escape:'htmlall':'UTF-8'}</td>
          
          <td class="text-right">
            <div class="btn-group-action">
              <div class="btn-group pull-right">
                <a href="{$adminConfigurationUrl|escape:'htmlall':'UTF-8'}" class="btn btn-default"">
				  <i class="icon-detail icon-chevron-sign-up"></i> {l s='Detail' mod='aireviewgenerator'} 
				    </a>
              </div>
            </div>
          </td>
        </tr>
        {/foreach}
        {/if}
      </tbody>
    </table>
  </div>
</div>
