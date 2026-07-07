{**
* 2010-2021 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through LICENSE.txt file inside our module
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to CustomizationPolicy.txt file inside our module for more information.
*
* @author Webkul IN
* @copyright 2010-2021 Webkul IN
* @license LICENSE.txt
*}

<div class="panel">
  <div class="panel-heading">
    <i class="icon-user"></i>
    {if isset($custom_field->id) }{l s='Update Custom Field' mod='wkcustomregistrationfield'}{else}{l s='Add Custom Field' mod='wkcustomregistrationfield'}{/if}
  </div>
  <form id="" name="RegCustomField" class="defaultForm AdminAddextrafield  form-horizontal" action="{$current|escape:'htmlall':'UTF-8'}&{if !empty($submit_action)}{$submit_action|escape:'htmlall':'UTF-8'}{/if}&token={$token|escape:'htmlall':'UTF-8'}" method="post" enctype="multipart/form-data">
    {if isset($custom_field->id) }
      <input type="hidden" name="id" id="custom_id" value="{$custom_field->id|intval}">
    {/if}
    <input type="hidden" name="set" id="set" value="{$set|escape:'htmlall':'UTF-8'}" />
    <div class="form_registration">
      <div class="form-group">
        <label class="col-lg-3 control-label required">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="select input type">
            {l s='Select input type' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6">
        {if isset($custom_field->inputtype)}
          <input type="hidden" name="inputtype" value="{if $custom_field->inputtype ==1}1{elseif $custom_field->inputtype ==2}2{elseif $custom_field->inputtype ==3}3{elseif $custom_field->inputtype ==4}4{elseif $custom_field->inputtype ==5}5{elseif $custom_field->inputtype ==6}6{/if}">
          <input type="text" value="{if $custom_field->inputtype ==1}text{elseif $custom_field->inputtype ==2} Textarea{elseif $custom_field->inputtype ==3}Radiobutton{elseif $custom_field->inputtype ==4}Checkbox{elseif $custom_field->inputtype ==5}File{elseif $custom_field->inputtype ==6}Dropdown{/if}" disabled="">
          {else}
          <select id="inputtype" name="inputtype" class="form-control">
            <option value="">-</option>
            {if isset($inputtypefield)}
              {foreach $inputtypefield as $input_type}
                <option {if isset($smarty.post.inputtype) && $smarty.post.inputtype == {$input_type.id|intval}}selected="selected"{/if} value="{$input_type.id|intval}">{$input_type.field_type|escape:'htmlall':'UTF-8'}</option>
              {/foreach}
            {/if}
          </select>
          {/if}
        </div>
      </div>
      <div id="char_limit" class="form-group" {if !isset($custom_field->id) || $custom_field->inputtype > 2 }style="display:none;"{/if}>
        <label class="col-lg-3 control-label required">
          <span data-html="true" title="Character Limit">
            {l s='Character Limit' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6">
          <input type="number" value="{if isset($smarty.post.char_limit)}{$smarty.post.char_limit|escape:'htmlall':'UTF-8'}{else if isset($custom_field->char_limit)}{$custom_field->char_limit|escape:'htmlall':'UTF-8'}{/if}" name="char_limit" class="from-control">
          <span id="char250" class="help-block" style="display:none;">{l s='Maximum character limit 250' mod='wkcustomregistrationfield'}</span>
          <span id="char1000" class="help-block" style="display:none;">{l s='Maximum character limit 1000' mod='wkcustomregistrationfield'}</span>
        </div>
      </div>
      <div id="validationtype" class="form-group"
      {if !isset($custom_field->id) || $custom_field->inputtype!=1 }style="display:none;"{/if}>
        <label class="col-lg-3 control-label">
          <span class="label-tooltip" data-toggle="tooltip"
          data-html="true" title="Select validate type eg-email">
            {l s='Validation type' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6">
          <select id="validationtype" name="validationtype" class="form-control">
            {if isset($inputvalidation)}
              {foreach $inputvalidation as $input_validation}
                {if $input_validation.validation_id != '1'}
                  <option value="{$input_validation.validation_id|escape:'htmlall':'UTF-8'}"
                {/if}
                {if isset($smarty.post.validationtype) && $smarty.post.validationtype == $input_validation.validation_id}selected{else if isset($custom_field->id) && $custom_field->validation_type==$input_validation.validation_id}selected{/if}>{$input_validation.validation_type|escape:'htmlall':'UTF-8'}
                </option>
              {/foreach}
            {/if}
          </select>
        </div>
      </div>
      <div id="req_field" class="form-group" {if !isset($custom_field->id) }style="display:none;"{/if}>
        <label class="col-lg-3 control-label">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="Specify field required">
            {l s='Field Required' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6 ">
          <span class="switch prestashop-switch fixed-width-lg">
            <input name="field_req" id="active_on" value="1" type="radio" {if isset($smarty.post.field_req) && $smarty.post.field_req == 1}checked="checked"{else if isset($custom_field->id) && $custom_field->field_req=='1'}checked="checked"{/if}>
            <label for="active_on">Yes</label>
            {if isset($smarty.post.field_req)}
            <input name="field_req" id="active_off" value="0" type="radio" {if isset($smarty.post.field_req) && $smarty.post.field_req == 0}checked="checked"{/if}>
            {else}
            <input name="field_req" id="active_off" value="0" type="radio" {if !isset($custom_field->id)}checked="checked"{else if isset($custom_field->id) && $custom_field->field_req=='0'}checked="checked"{/if}>
            {/if}
            <label for="active_off">No</label>
            <a class="slide-button btn"></a>
          </span>
        </div>
      </div>
      <div id="radio_info" {if !isset($custom_field->id) || $custom_field->inputtype!=3}style="display:none;"{/if}>
        <div class="form-group">
          <label class="col-lg-3 control-label">
            <b>{l s='Radio button info' mod='wkcustomregistrationfield'}</b>
          </label>
        </div>
        <div class="form-group">
          <label class="col-lg-3 control-label required">
            <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="radio values">
              {l s='Radio values' mod='wkcustomregistrationfield'}
            </span>
          </label>
          <div class="row">
            <div class="col-lg-3">
              {foreach from=$languages item=language}
                {assign var="radio1_name" value="radio_left_value_`$language.id_lang`"}
                <input type="text"
                value="{if isset($smarty.post.{$radio1_name|escape:'htmlall':'UTF-8'})}{$smarty.post.{$radio1_name|escape:'htmlall':'UTF-8'}|escape:'htmlall':'UTF-8'}{else if isset($custom_field_values.left_value.{$language.id_lang})}{$custom_field_values.left_value.{$language.id_lang}|escape:'htmlall':'UTF-8'}{/if}" name="{$radio1_name|escape:'htmlall':'UTF-8'}"
                class="form-control radio1_value_all radio1_value_{$language.id_lang|escape:'html':'UTF-8'}"
                placeholder="{l s='ex:male' mod='wkcustomregistrationfield'}"
                {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} />
              {/foreach}
            </div>
            {if $total_languages > 1}
              <div class="col-lg-1">
                <button type="button" class="btn btn-default dropdown-toggle radio1_value_lang_btn" data-toggle="dropdown">
                  {$current_lang.iso_code|escape:'html':'UTF-8'}
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  {foreach from=$languages item=language}
                    <li>
                      <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                    </li>
                  {/foreach}
                </ul>
              </div>
            {/if}

            <div class="col-lg-3">
              {foreach from=$languages item=language}
                {assign var="radio2_name" value="radio_right_value_`$language.id_lang`"}
                <input type="text"
                value="{if isset($smarty.post.{$radio2_name|escape:'htmlall':'UTF-8'})}{$smarty.post.{$radio2_name}|escape:'htmlall':'UTF-8'}{else if isset($custom_field_values.right_value.{$language.id_lang|escape:'htmlall':'UTF-8'})}{$custom_field_values.right_value.{$language.id_lang}|escape:'htmlall':'UTF-8'}{/if}" name="{$radio2_name|escape:'htmlall':'UTF-8'}"
                class="form-control radio2_value_all radio2_value_{$language.id_lang|escape:'html':'UTF-8'}"
                placeholder="{l s='ex:female' mod='wkcustomregistrationfield'}"
                {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} />
              {/foreach}
            </div>
            {if $total_languages > 1}
              <div class="col-lg-1">
                <button type="button" class="btn btn-default dropdown-toggle radio2_value_lang_btn" data-toggle="dropdown">
                  {$current_lang.iso_code|escape:'html':'UTF-8'}
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  {foreach from=$languages item=language}
                    <li>
                      <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                    </li>
                  {/foreach}
                </ul>
              </div>
            {/if}
          </div>
        </div>
      </div>
      {if !isset($custom_multiple_field_values) && !isset($custom_field->id)}
      <div class="check_info" id="check_info" {if !isset($custom_field->id) || $custom_field->inputtype!=4}style="display:none;"{/if}>
        <div class="form-group">
          <label class="col-lg-3 control-label">
            <b>{l s='Checkbox info' mod='wkcustomregistrationfield'}</b>
          </label>
        </div>
        <div class="nextCheckBox">
          <div class="form-group">
            <label class="col-lg-3 control-label required">
              <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="checkbox values">
              {l s='Check box values' mod='wkcustomregistrationfield'}
              </span>
            </label>
            <div class="row">
              <div class="col-lg-3">
                {foreach from=$languages item=language}
                  {assign var="deflt_name" value="default_value_`$language.id_lang`"}
                  <input type="text" value=""
                  name="mp_check_val_1_{$language.id_lang|escape:'html':'UTF-8'}"
                  class="form-control checkbox_value_all checkbox_value_{$language.id_lang|escape:'html':'UTF-8'}"
                  placeholder="{l s='display label' mod='wkcustomregistrationfield'}"
                  {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} />
                {/foreach}
                <div class="help-block">{l s='Checkbox display label' mod='wkcustomregistrationfield'}</div>
              </div>
              {if $total_languages > 1}
                <div class="col-lg-1">
                  <button type="button" class="btn btn-default dropdown-toggle checkbox_value_lang_btn" data-toggle="dropdown">
                    {$current_lang.iso_code|escape:'html':'UTF-8'}
                    <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    {foreach from=$languages item=language}
                      <li>
                        <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                      </li>
                    {/foreach}
                  </ul>
                </div>
              {/if}
              <div class="col-lg-1">
                <a href="" id="add_another_checkboxlabel" class="btn btn-default">{l s='Add Checkbox option' mod='wkcustomregistrationfield'}</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      {/if}
      {if !isset($custom_multiple_field_values) && !isset($custom_field->id)}
      <input type="hidden" name="max_options" id="max_options" value="1">
      <input type="hidden" name="count_options" id="count_options" value="0">
      <div class="dropdown_label_info" id="dropdown_label_info" style="display: none;">
        <div class="form-group">
          <label class="col-lg-3 control-label"><b>{l s='Dropdown Info' mod='wkcustomregistrationfield'}</b></label>
        </div>
        <div class="form-group">
          <label class="col-lg-3 control-label required">
            <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="values will show in dropdown list">
              {l s='Dropdown Display Value' mod='wkcustomregistrationfield'}
            </span>
          </label>
          <div class="row">
            <div class="col-lg-3">
              {foreach from=$languages item=language}
                {assign var="deflt_name" value="default_value_`$language.id_lang`"}
                <input type="text" value=""
                name="display_value_1_{$language.id_lang|escape:'html':'UTF-8'}"
                class="form-control dropdown_value_all dropdown_value_{$language.id_lang|escape:'html':'UTF-8'}"
                placeholder="{l s='display value' mod='wkcustomregistrationfield'}"
                {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} />
              {/foreach}
              <div class="help-block">{l s='Display In Drop Down' mod='wkcustomregistrationfield'}</div>
            </div>
            {if $total_languages > 1}
              <div class="col-lg-1">
                <button type="button" class="btn btn-default dropdown-toggle dropdown_value_lang_btn" data-toggle="dropdown">
                  {$current_lang.iso_code|escape:'html':'UTF-8'}
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  {foreach from=$languages item=language}
                    <li>
                      <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                    </li>
                  {/foreach}
                </ul>
              </div>
            {/if}
            <div class="col-lg-1">
              <a href="" id="add_another_dropdownvalue" class="btn btn-default">{l s='Add DropDown option' mod='wkcustomregistrationfield'}</a>
            </div>
          </div>
        </div>
      </div>
      {/if}
      {if isset($custom_field->inputtype) && $custom_field->inputtype==6}
      {if isset($custom_multiple_field_values) || isset($custom_field->id)}
      <div id="dropdown_label_info" class="update_dropdown">
        <div class="form-group">
          <label class="col-lg-3 control-label"><b>{l s='Dropdown Info' mod='wkcustomregistrationfield'}</b></label>
        </div>
        <input type="hidden" name="max_options" id="max_options" value="{$edit_max_options|escape:'htmlall':'UTF-8'}">
        <input type="hidden" name="count_options" id="count_options" value="{$custom_multiple_field_values|@count|escape:'htmlall':'UTF-8'}">
        {foreach from=$custom_multiple_field_values key=k item=dropdown_value}
        <div class="form-group">
          {if $k < 1}
            <label class="col-lg-3 control-label required">{l s='Dropdown Display Value' mod='wkcustomregistrationfield'}
            </label>
          {else}
            <label class="col-lg-3"></label>
          {/if}

          <div class="row">
            <div class="col-lg-3">
              {foreach from=$languages item=language}
                <input type="text"
                value="{$dropdown_value.display_value.{$language.id_lang|escape:'htmlall':'UTF-8'}|escape:'htmlall':'UTF-8'}"
                name="display_value_{$k+1|escape:'htmlall':'UTF-8'}_{$language.id_lang|escape:'html':'UTF-8'}"
                class="form-control dropdown_value_all wk_multple_val_option dropdown_value_{$language.id_lang|escape:'html':'UTF-8'}"
                placeholder="{l s='display value' mod='wkcustomregistrationfield'}"
                {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} data-input_id='{$custom_field->id|escape:'htmlall':'UTF-8'}' data-input_option_id="{$dropdown_value.id|escape:'htmlall':'UTF-8'}" data-input_lang ="{$language.id_lang|escape:'htmlall':'UTF-8'}"/>
                <input type="hidden" name="old_value_{$k+1|escape:'htmlall':'UTF-8'}" value="{$dropdown_value.id|escape:'htmlall':'UTF-8'}">
              {/foreach}
              {if $k < 1}<div class="help-block">{l s='Display In Drop Down' mod='wkcustomregistrationfield'}</div>{/if}
            </div>
            {if $total_languages > 1 && $k < 1}
              <div class="col-lg-1">
                <button type="button" class="btn btn-default dropdown-toggle dropdown_value_lang_btn" data-toggle="dropdown">
                  {$current_lang.iso_code|escape:'html':'UTF-8'}
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  {foreach from=$languages item=language}
                    <li>
                      <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                    </li>
                  {/foreach}
                </ul>
              </div>
            {/if}
            <div class="col-lg-1">
              {if $k < 1}
                <a href="" id="add_another_dropdownvalue" class="btn btn-default">{l s='Add DropDown option' mod='wkcustomregistrationfield'}</a>
              {else}
                <a href="#" class="remove_dropdownvalue btn btn-default" data-remove-unique = "{$dropdown_value.id|escape:'htmlall':'UTF-8'}" data-remove-id="{$k+1|escape:'htmlall':'UTF-8'}">{l s='Remove' mod='wkcustomregistrationfield'}</a>
              {/if}
            </div>
          </div>
        </div>
        {/foreach}
      </div>
      {/if}
      {/if}
      <div id="multiple_option" class="form-group" style="display:none;">
        <label class="col-lg-3 control-label">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="user can select multiple options">
            {l s='Multiple Selection' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6 ">
          <span class="switch prestashop-switch fixed-width-lg">
            <input id="show_prices_on" type="radio" value="1" name="multiple" {if isset($smarty.post.multiple) && $smarty.post.multiple == 1}checked="checked"{else if isset($custom_field->id) && $custom_field->multiple=='1'}checked="checked"{/if} >
            <label for="show_prices_on">Yes</label>
            {if isset($smarty.post.multiple)}
            <input id="show_prices_off" type="radio" value="0" name="multiple" {if $smarty.post.multiple == 0}checked="checked"{/if}>
            {else}
            <input id="show_prices_off" type="radio" value="0" name="multiple" {if !isset($custom_field->id)}checked="checked"{else if isset($custom_field->id) && $custom_field->multiple=='0'}checked="checked"{/if}>
            {/if}
            <label for="show_prices_off">No</label>
            <a class="slide-button btn"></a>
          </span>
        </div>
      </div>

      {if isset($custom_field->inputtype) && $custom_field->inputtype==4}
      {if isset($custom_multiple_field_values) || isset($custom_field->id)}
      <div class="update_checkboxlabel_info" id="check_info">
        <div class="form-group">
          <label class="col-lg-3 control-label"><b>{l s='Checkbox Info' mod='wkcustomregistrationfield'}</b></label>
        </div>
        <input type="hidden" name="max_options" id="max_options" value="{$edit_max_options|escape:'htmlall':'UTF-8'}">
        <input type="hidden" name="count_options" id="count_options" value="{$custom_multiple_field_values|@count|escape:'htmlall':'UTF-8'}">
        {foreach from=$custom_multiple_field_values key=k item=dropdown_value}
        <div class="form-group">
          {if $k < 1}
            <label class="col-lg-3 control-label required">{l s='Checkbox display label' mod='wkcustomregistrationfield'}
            </label>
          {else}
            <label class="col-lg-3"></label>
          {/if}

          <div class="row">
            <div class="col-lg-3">
              {foreach from=$languages item=language}
                <input type="text" value="{$dropdown_value.display_value.{$language.id_lang|escape:'htmlall':'UTF-8'}|escape:'htmlall':'UTF-8'}"
                name="mp_check_val_{$k+1|escape:'htmlall':'UTF-8'}_{$language.id_lang|escape:'html':'UTF-8'}"
                class="form-control checkbox_value_all wk_multple_val_option checkbox_value_{$language.id_lang|escape:'html':'UTF-8'}"
                placeholder="{l s='display label' mod='wkcustomregistrationfield'}"
                {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} data-input_id='{$custom_field->id|escape:'htmlall':'UTF-8'}' data-input_option_id="{$dropdown_value.id|escape:'htmlall':'UTF-8'}" data-input_lang ="{$language.id_lang|escape:'htmlall':'UTF-8'}" />
                <input type="hidden" name="old_value_{$k+1|escape:'htmlall':'UTF-8'}" value="{$dropdown_value.id|escape:'htmlall':'UTF-8'}">
              {/foreach}
              {if $k < 1}<div class="help-block">{l s='Checkbox display label' mod='wkcustomregistrationfield'}</div>{/if}
            </div>
            {if $total_languages > 1 && $k < 1}
              <div class="col-lg-1">
                <button type="button" class="btn btn-default dropdown-toggle checkbox_value_lang_btn" data-toggle="dropdown">
                  {$current_lang.iso_code|escape:'html':'UTF-8'}
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  {foreach from=$languages item=language}
                    <li>
                      <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                    </li>
                  {/foreach}
                </ul>
              </div>
            {/if}
            <div class="col-lg-1">
              {if $k < 1}<a href="#" id="add_another_checkboxlabel" class="btn btn-default">{l s='Add Checkbox Label' mod='wkcustomregistrationfield'}</a>
            {else}
              <a href="" class="remove_checkbox btn btn-default" data-remove-unique = "{$dropdown_value.id|escape:'htmlall':'UTF-8'}" data-remove-id="{$k+1|escape:'htmlall':'UTF-8'}">{l s='Remove' mod='wkcustomregistrationfield'}</a>
            {/if}
            </div>
          </div>
        </div>
        {/foreach}
      </div>
      {/if}
      {/if}

      <div id="file_info" {if !isset($custom_field->id) || $custom_field->inputtype!=5}style="display:none;"{/if}>
        <div class="form-group">
           <label class="col-lg-3 control-label">
             <b>{l s='File info' mod='wkcustomregistrationfield'}</b>
           </label>
        </div>
        <div class="form-group" id="container_fileinfo">
          <label class="col-lg-3 control-label required">
            <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="what type of file user can upload eg-png">
              {l s='File Type' mod='wkcustomregistrationfield'}
            </span>
          </label>
          <div class="col-lg-5 checkbox">
            <input style="margin-left:0px;" type="checkbox" value="1" name="file_image" {if isset($smarty.post.file_image) && $smarty.post.file_image == 1}checked="checked"{else if isset($custom_field->id) && ($custom_field->file_type==1 || $custom_field->file_type==3)}checked="checked"{/if} >
            <span style="float:left; margin-left:10px;">{l s='User can upload images eg- jpg,png,jpeg,gif.' mod='wkcustomregistrationfield'}</span>
          </div>
        </div>
        <div class="form-group" id="container_fileinfo">
          <label class="col-lg-3 control-label"></label>
          <div class="col-lg-5 checkbox">
            <input style="margin-left:0px;" type="checkbox" value="2" name="file_doc" {if isset($smarty.post.file_doc) && $smarty.post.file_doc == 2}checked="checked"{else if isset($custom_field->id) && ($custom_field->file_type==2 || $custom_field->file_type==3)}checked="checked"{/if} >
            <span style="float:left; margin-left:10px;">{l s='User can upload documents  eg- .doc .pdf .zip file ...etc' mod='wkcustomregistrationfield'}</span>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-lg-3 control-label required">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="label name of input type">
            {l s='Label name' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="row">
          <div class="col-lg-6">
            {foreach from=$languages item=language}
              {assign var="lbl_name" value="label_name_`$language.id_lang`"}
              <input type="text"
              id="label_name_{$language.id_lang|escape:'html':'UTF-8'}"
              name="label_name_{$language.id_lang|escape:'html':'UTF-8'}"
              class="form-control label_name_all"
                value="{if isset($smarty.post.$lbl_name)}{$smarty.post.$lbl_name|escape:'htmlall':'UTF-8'}{else if isset($custom_field->label_name.{$language.id_lang|escape:'htmlall':'UTF-8'})}{$custom_field->label_name.{$language.id_lang|escape:'htmlall':'UTF-8'}|escape:'htmlall':'UTF-8'}{/if}"
              {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} />
            {/foreach}
          </div>
          {if $total_languages > 1}
            <div class="col-lg-2">
              <button type="button" id="label_lang_btn" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                {$current_lang.iso_code|escape:'html':'UTF-8'}
                <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                {foreach from=$languages item=language}
                  <li>
                    <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                  </li>
                {/foreach}
              </ul>
            </div>
          {/if}
        </div>
      </div>
      <div class="form-group">
        <label class="col-lg-3 control-label required">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="Attribute name of input field">
            {l s='Attribute Name' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6">
          <input type="text" value="{if isset($smarty.post.attribute_name)}{$smarty.post.attribute_name|escape:'htmlall':'UTF-8'}{else if isset($custom_field->attribute_name)}{$custom_field->attribute_name|escape:'htmlall':'UTF-8'}{/if}" class="form-control" name="attribute_name" {if isset($custom_field->attribute_name)}readonly{/if}>
          <span class="help-block">{l s='Write attribute name without space' mod='wkcustomregistrationfield'}</span>
        </div>
      </div>
      <div id="default_value" class="form-group" {if isset($custom_field->id) && $custom_field->inputtype!=1 && $custom_field->inputtype!=2}style="display:none;"{/if}>
        <label class="col-lg-3 control-label">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="default value will appear in field">
            {l s='Default Value' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="row">
          <div class="col-lg-6">
            {foreach from=$languages item=language}
              {assign var="deflt_name" value="default_value_`$language.id_lang`"}
              <input type="text"
              id="default_value_{$language.id_lang|escape:'html':'UTF-8'}"
              name="default_value_{$language.id_lang|escape:'html':'UTF-8'}"
              class="form-control default_value_all"
                value="{if isset($smarty.post.$deflt_name)}{$smarty.post.$deflt_name|escape:'htmlall':'UTF-8'}{else if isset($custom_field->default_value.{$language.id_lang|escape:'htmlall':'UTF-8'})}{$custom_field->default_value.{$language.id_lang}|escape:'htmlall':'UTF-8'}{/if}"
              {if $current_lang.id_lang != $language.id_lang}style="display:none;"{/if} />
            {/foreach}
          </div>
          {if $total_languages > 1}
            <div class="col-lg-2">
              <button type="button" id="default_value_lang_btn" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                {$current_lang.iso_code|escape:'html':'UTF-8'}
                <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                {foreach from=$languages item=language}
                  <li>
                    <a href="javascript:void(0)" onclick="showExtraLangField('{$language.iso_code|escape:'html':'UTF-8'}', {$language.id_lang|escape:'html':'UTF-8'});">{$language.name|escape:'html':'UTF-8'}</a>
                  </li>
                {/foreach}
              </ul>
            </div>
          {/if}
        </div>
      </div>
      <div id="placeholder" class="form-group" id="place_holder_div" {if isset($custom_field->id) && $custom_field->inputtype!=1 && $custom_field->inputtype!=2}style="display:none;"{/if}>
        <span class="col-lg-3"></span>
        <div class="col-lg-6">
          <div class="checkbox">
            <input type="checkbox" id="as_placeholder" name="as_placeholder" {if isset($smarty.post.as_placeholder) && $smarty.post.as_placeholder == 'on'}checked="checked"{else if isset($custom_field->asplaceholder) && $custom_field->asplaceholder==1}checked="checked"{/if}>
            <span>{l s='Use Default value as Place Holder' mod='wkcustomregistrationfield'}</span>
          </div>
        </div>
      </div>
      <div id="show_on_account" class="form-group" {if !isset($custom_field->id) }style="display:none;"{/if}>
        <label class="col-lg-3 control-label">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="If yes, then this information will appear in user account- information page">
            {l s='Show in A/c info' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6 ">
          <span class="switch prestashop-switch fixed-width-lg">
            <input name="show_in_account" id="newsletter_on" value="1" type="radio" {if isset($smarty.post.show_in_account) && $smarty.post.show_in_account == '1'}checked="checked"{else if isset($custom_field->id) && $custom_field->show_in_ac_info=='1'}checked="checked"{/if}>
            <label for="newsletter_on">Yes</label>
            {if isset($smarty.post.show_in_account)}
            <input name="show_in_account" id="newsletter_off" value="0" type="radio" {if isset($smarty.post.show_in_account) && $smarty.post.show_in_account == '0'}checked="checked"{/if}>
            {else}
            <input name="show_in_account" id="newsletter_off" value="0" type="radio" {if !isset($custom_field->id)}checked="checked"{else if isset($custom_field->id) && $custom_field->show_in_ac_info=='0'}checked="checked"{/if}>
            {/if}
            <label for="newsletter_off">{l s='No' mod='wkcustomregistrationfield'}</label>
            <a class="slide-button btn"></a>
          </span>
        </div>
      </div>
      <div id="status_info" class="form-group" {if !isset($custom_field->id) }style="display:none;"{/if}>
        <label class="col-lg-3 control-label">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="Enable/Disable field">
            {l s='Status' mod='wkcustomregistrationfield'}
          </span>
        </label>
        <div class="col-lg-6 ">
          <span class="switch prestashop-switch fixed-width-lg">
            <input name="status_info" id="optin_on" value="1" type="radio" {if isset($smarty.post.status_info) && $smarty.post.status_info==1}checked="checked"{else if isset($custom_field->id) && $custom_field->active=='1'}checked="checked"{/if}>
            <label for="optin_on">Yes</label>
            {if isset($smarty.post.status_info)}
            <input name="status_info" id="optin_off" value="0" type="radio" {if isset($smarty.post.status_info) && $smarty.post.status_info == 0}checked="checked"{/if}>
            {else}
            <input name="status_info" id="optin_off" value="0" type="radio" {if !isset($custom_field->id)}checked="checked"{else if isset($custom_field->id) && $custom_field->active=='0'}checked="checked"{/if}>
            {/if}
            <label for="optin_off">No</label>
            <a class="slide-button btn"></a>
          </span>
        </div>
      </div>
      {if isset($custom_multiple_field_creatd_val) && !empty($custom_multiple_field_creatd_val)}
      {foreach $custom_multiple_field_creatd_val as $val}
        <input type="hidden" name="wk_custom_values[]" id="wk_custom_value_{$val|escape:'htmlall':'UTF-8'}" value="{$val|escape:'htmlall':'UTF-8'}">
      {/foreach}
      {/if}
      <div class="panel-footer">
        <a href="{$link->getAdminLink('AdminManageRegistrationCustomField')|escape:'htmlall':'UTF-8'}" class="btn btn-default">
          <i class="process-icon-cancel"></i>{l s='Cancel' mod='wkcustomregistrationfield'}
        </a>
        <button type="submit" name="SubmitAddCustomField" class="btn btn-default pull-right">
        <i class="process-icon-save"></i>{l s='Save' mod='wkcustomregistrationfield'}</button>
      </div>
    </div>

  </form>
</div>