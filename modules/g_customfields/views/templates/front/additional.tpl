{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2015 GreenWeb Team
* @link	     http://www.globosoftware.net
* @license   please read license in file license.txt
*/
*}

{extends file='page.tpl'}
{block name='page_content'}
<h1 class="page-subheading">{l s='Additional' mod='g_customfields'}</h1>
<div id="view_additional">
    {if $fieldsDatas}
        <div class="row">{$temp_index = 0}
        {foreach $fieldsDatas as $key=>$fieldsData}
        {$temp_index = $temp_index + 1}
            <div id="custom_field_box_{$key|intval}" class="panel col-lg-6">
                <table class="table table-bordered">
                    <thead class="thead-default">
                        <tr>
                            <th colspan="2">{$formLabel[$key]}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {foreach $fieldsData as $field}
                        {if $field.type != 'captcha' && $field.type != 'html' && $field.type != 'googlemap'}
                            {cycle values=["color_line_even", "color_line_odd"] assign=bgcolor_class}
                            <tr class="{$bgcolor_class}">
                                <td><strong>{$field.label}</strong></td>
                                <td>
                                    {if $field.type == 'imagethumb'}
                                        {if isset($field.value)}
                                            {foreach $field.value as $value}
                                                    <img class="image_view_form" src="{$link->getPageLink('index', true)}modules/g_customfields/views/img/thumbs/{$value}" alt="" />
                                            {/foreach}
                                        {/if}
                                    {elseif $field.type == 'color'}
                                        {if $field.value !=''}
                                            <span class="color_box" style="background-color:{$field.value};"></span>{$field.value}
                                        {/if}
                                    {elseif $field.type == 'colorchoose'}
                                        {if $field.value}
                                            {foreach $field.value as $value}
                                                <span class="color_box" style="background-color:{$value};"></span>{$value};
                                            {/foreach}
                                        {/if}
                                    {elseif $field.type == 'product'}
                                        {if $field.value}
                                            {foreach $field.value as $value}
                                                <a href="{$value.link}">#{$value.id|intval} : {$value.name}</a>;
                                            {/foreach}
                                        {/if}
                                    {elseif $field.type == 'fileupload'}
                                        {if $field.value}
                                            {foreach $field.value as $value}
                                                <div class="panel panel_download">
                                                    <a href="{$requestdownload}{if isset($is_backend) && $is_backend}&{/if}download={$value.name}">
                                                        <i class="icon-cloud-download"></i>
                                                        {if $value.isImage}
                                                            <img class="image_view_form" src="{$baseUri}upload/{$value.name}" alt="" />
                                                        {else}
                                                            {$value.name}
                                                        {/if}
                                                        
                                                    </a>
                                                </div>
                                            {/foreach}
                                        {/if}
                                    {elseif $field.type == 'htmlinput'}
                                        {$field.value nofilter}{* html content. no need to escape*}
                                    {else}
                                        {if isset($field.value)}
                                            {$field.value}
                                        {/if}
                                    {/if}
                                </td>
                            </tr>
                        {/if}
                    {/foreach}
                    </tbody>
                </table>
            </div>{if $temp_index == 2}<div style="clear:both;"></div>{$temp_index = 0}{/if}
        {/foreach}
        </div>
    {/if}<div class="clear"></div>
    <a class="btn btn-default edit_additional" href="edit_additional" title="{l s='Edit' mod='g_customfields'}"><i class="icon-edit left"></i><span>{l s='Edit' mod='g_customfields'}</span></a>
</div>
<div class="clear"></div>
<div id="edit_additional" class="edit_gform">
    <form action="" method="POST" class="form_using_ajax gformsubmit"  enctype="multipart/form-data">
        {if $forms}
            {foreach $forms as $form}
                {$form nofilter}{* html content. No need to escape*}
            {/foreach}
        {/if}
        <div class="g_customfields_action">
            <button type="submit" name="submitCustomerAdditional" id="submitCustomerAdditional" class="button btn btn-default button-medium"><span>{l s='Save' mod='g_customfields'}<i class="icon-chevron-right right"></i></span></button>
        </div>
    </form>
    <br />
</div>

<a class="btn btn-default" href="{$link->getPageLink('my-account', true)}" title="{l s='Back to my acount' mod='g_customfields'}"><i class="icon-chevron-left left"></i><span>{l s='Back to my acount' mod='g_customfields'}</span></a>
{/block}