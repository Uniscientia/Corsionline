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
  <div class="panel-heading"> {l s='AI Review Rules' mod='aireviewgenerator'}
    <span class="panel-heading-action">
    <a id="desc-rules-new" class="list-toolbar-btn" href="index.php?controller=AdminAICommentRules&addnewrule=1&token={$token|escape:'htmlall':'UTF-8'}">
      <span title="" data-toggle="tooltip" class="label-tooltip" data-original-title="Add new" data-html="true" data-placement="top">
        <i class="process-icon-new"></i>
      </span>
    </a>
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
            <span class="title_box">{l s='Title' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Start Date' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='End Date' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Rule' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Allow Reviews' mod='aireviewgenerator'} 
            </span>
          </th>
          <th class="">
            <span class="title_box">{l s='Active' mod='aireviewgenerator'} 
            </span>
          </th>

          <th class="">
            <span class="title_box">{l s='' mod='aireviewgenerator'} 
            </span>
          </th>
        </tr>
      </thead>
      <tbody>
        {foreach from=$all_rules item=rule}
        <tr class="odd">
          <td>{$rule.id_aireviewgenerator_rule|escape:'htmlall':'UTF-8'}</td>
          <td>{$rule.title|escape:'htmlall':'UTF-8'}</td>
          
          <td>{$rule.start_date|escape:'htmlall':'UTF-8'}</td>

          <td>{$rule.end_date|escape:'htmlall':'UTF-8'}</td>
          <td>{$rule.rule_type|escape:'htmlall':'UTF-8'}</td>
          <td>{$rule.total_review|escape:'htmlall':'UTF-8'}</td>
          <td>
            {if $rule.active == 1}
              <i class="icon-check-sign"></i>
            {else}
              <i class="icon-remove"></i>
            {/if}
            
          </td>
          
          <td class="text-right">
            <div class="btn-group-action">
              <div class="btn-group pull-right">
                <a href="{$action_url}&id_aireviewgenerator_rule={$rule.id_aireviewgenerator_rule|escape:'htmlall':'UTF-8'}&editrule=1" title="Edit" class="edit btn btn-default">
                  <i class="icon-pencil"></i> {l s='Edit' mod='aireviewgenerator'}  </a>
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                  <i class="icon-caret-down"></i>&nbsp; </button>
                <ul class="dropdown-menu">
                  <li>
                    <a href="{$action_url|escape:'htmlall':'UTF-8'}&id_aireviewgenerator_rule={$rule.id_aireviewgenerator_rule|escape:'htmlall':'UTF-8'}&deleterule=1" title="Delete" class="delete">
                      <i class="icon-trash"></i> {l s='Delete' mod='aireviewgenerator'}  </a>
                  </li>
                </ul>
              </div>
            </div>
          </td>
        </tr>
        {/foreach}
      </tbody>
    </table>
  </div>
</div>
