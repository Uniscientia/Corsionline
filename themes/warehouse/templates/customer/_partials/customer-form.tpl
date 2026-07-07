{**
 * 2007-2017 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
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
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2017 PrestaShop SA
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * International Registered Trademark & Property of PrestaShop SA
 *}
{block name='customer_form'}
  {block name='customer_form_errors'}
    {include file='_partials/form-errors.tpl' errors=$errors['']}
  {/block}

<form action="{block name='customer_form_actionurl'}{$action}{/block}" id="customer-form" class="js-customer-form" method="post">
  <section>
    {block "form_fields"}
    {foreach from=$formFields item="field"}
        {* Inizia la condizione per escludere i campi in base al contesto *}

        {* Elenco dei campi da nascondere solo durante la registrazione.
           Assicurati che i nomi 'Luogo', 'consenso', 'fattura' siano esatti come nell'HTML del campo. *}
        {assign var="fields_to_hide_on_registration" value=['newsletter', 'birthday', 'company', 'Luogo', 'consenso', 'fattura', 'dni', 'vat_number', 'siret']}

        {* La logica:
           Visualizza il campo SE:
           1. NON siamo in fase di registrazione (cioè $is_registration non è true o non è definita)
           OPPURE
           2. Il campo NON è nell'elenco di quelli da nascondere in registrazione (quindi deve sempre essere visibile)
        *}
        {if (!isset($is_registration) || !$is_registration) || !in_array($field.name, $fields_to_hide_on_registration)}
          {block "form_field"}
            {form_field field=$field}
          {/block}
        {/if}
      {/foreach}
      {$hook_create_account_form nofilter}
    {/block}
  </section>

  {block name='customer_form_footer'}
    <footer class="form-footer text-center clearfix">
      <input type="hidden" name="submitCreate" value="1">
      {block "form_buttons"}
        <button class="btn btn-primary form-control-submit" data-link-action="save-customer" type="submit">
          {l s='Save' d='Shop.Theme.Actions'}
        </button>
      {/block}
    </footer>
  {/block}

</form>
{/block}
