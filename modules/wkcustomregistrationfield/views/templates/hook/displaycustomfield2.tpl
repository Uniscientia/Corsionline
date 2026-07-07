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

{if !empty($user_additional_info)}
    <div class="col">
        <div class="card">
            <h3 class="card-header">
                <i class="material-icons">info</i>
                {l s='Additional Information' mod='wkcustomregistrationfield'}
            </h3>
            <div class="card-body">
                {foreach $user_additional_info as $cust_info}
                    {foreach $cust_info as $field_data}
                        <div class="row mb-1">
                            <div class="col-4">
                                {if isset($field_data.label_name)}{$field_data.label_name|escape:'htmlall':'UTF-8'}:{/if}
                            </div>
                            <div class="col-8">
                                    {if isset($field_data.inputtype) && $field_data.inputtype==1}
                                        {foreach $cust_info.cust_values as $cust_values}
                                            <p class="form-control-static">
                                                {$cust_values.field_value|escape:'html':'UTF-8'}
                                            </p>
                                        {/foreach}
                                    {/if}
                                    {if isset($field_data.inputtype) && $field_data.inputtype==2}
                                        {foreach $cust_info.cust_values as $cust_values}
                                            <p class="form-control-static">
                                                {$cust_values.field_value|escape:'html':'UTF-8'}
                                            </p>
                                        {/foreach}
                                    {/if}
                                    {if isset($field_data.inputtype) && $field_data.inputtype==3}
                                        {foreach $cust_info.radio_value as $radio_values}
                                        <div class="radio-inline">
                                            <label><input type="radio" name="{$field_data.attribute_name|escape:'htmlall':'UTF-8'}" disabled="disabled" {if isset($cust_info.cust_values.0.field_value) && $cust_info.cust_values.0.field_value==$radio_values.left_value}checked="checked"{/if}>{$radio_values.left_value|escape:'htmlall':'UTF-8'}</label>
                                        </div>
                                        <div class="radio-inline">
                                            <label><input type="radio" name="{$field_data.attribute_name|escape:'htmlall':'UTF-8'}" disabled="disabled" {if isset($cust_info.cust_values.0.field_value) && $cust_info.cust_values.0.field_value==$radio_values.right_value} checked="checked"{/if}>{$radio_values.right_value|escape:'htmlall':'UTF-8'}</label>
                                        </div>
                                        {/foreach}
                                    {/if}
                                    {if isset($field_data.inputtype) && $field_data.inputtype==4}
                                        {assign var=ch value=","|explode:$cust_info.cust_values.0.field_value}
                                        {foreach $cust_info.checkbox_value as $check_values}
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="{$field_data.attribute_name|escape:'htmlall':'UTF-8'}" disabled="disabled" {foreach $ch as $c}{if $c == $check_values.id}checked="checked"{/if}{/foreach}>
                                                    <p class="form-control-static">{$check_values.display_value|escape:'html':'UTF-8'}</p>
                                            </label>
                                        </div>
                                        {/foreach}
                                    {/if}
                                    {if isset($field_data.inputtype) && $field_data.inputtype==5}
                                        {foreach $cust_info.cust_values as $cust_values}
                                            {if isset($cust_values.field_value) && $cust_values.field_value}
                                                {$cust_values.field_value|escape:'htmlall':'UTF-8'}
                                                <a href="{$download_link|escape:'html':'UTF-8'}&source_image={$cust_values.id|intval}" class="btn btn-default"><i class="material-icons">cloud_download</i> {l s='Download file' mod='wkcustomregistrationfield'}</a>
                                                {else}
                                                {l s='Nothing to download' mod='wkcustomregistrationfield'}
                                            {/if}
                                        {/foreach}
                                    {/if}
                                    {if isset($field_data.inputtype) && $field_data.inputtype==6}
                                        {if $field_data.multiple==0}
                                        {foreach $cust_info.dropdown_value as $dropdown_value}
                                            {if isset($cust_info.cust_values.0.field_value) && $cust_info.cust_values.0.field_value eq $dropdown_value.id}
                                                <p class="form-control-static">
                                                    {$dropdown_value.display_value|escape:'html':'UTF-8'}
                                                </p>
                                            {/if}
                                        {/foreach}
                                    {/if}
                                    {if $field_data.multiple==1}
                            {assign var=select value=","|explode:$cust_info.cust_values.0.field_value}
                                <span>
                                    <p class="form-control-static">
                                        {foreach $cust_info.dropdown_value as $key => $dropdown}
                                            {if in_array($dropdown.id, $select)}
                                                {$dropdown.display_value|escape:'html':'UTF-8'}
                                                {if isset($cust_info['dropdown_value'][$key + 1])},
                                                {/if}
                                            {/if}
                                        {/foreach}
                                    </p>
                                </span>
                            {/if}
                            {/if}
                            </div>
                        </div>
                    {/foreach}
                {/foreach}
            </div>
        </div>
    </div>
    </div>
    </div>
{/if}