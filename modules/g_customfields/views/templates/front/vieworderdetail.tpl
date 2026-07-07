{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2015 GreenWeb Team
* @link	     http://www.globosoftware.net
* @license   please read license in file license.txt
*/
*}

{if $fieldsDatas}
    <div class="row">
    {$temp_index = 0}
    {foreach $fieldsDatas as $key=>$fieldsData}
    {$temp_index = $temp_index + 1}
        <div class="panel col-lg-6">
            <table class="table table-bordered box">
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
                            <td style="width:30%;"><strong>{$field.label}</strong></td>
                            <td>
                                {if $field.type == 'imagethumb'}
                                    {if isset($field.value)}
                                        {foreach $field.value as $value}
                                                <img style="width:75px;" src="{$link->getPageLink('index', true)}modules/g_customfields/views/img/thumbs/{$value}" alt="" />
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
                                            #{$value.id|intval} : {$value.name};
                                        {/foreach}
                                    {/if}
                                {elseif $field.type == 'fileupload'}
                                    {if $field.value}
                                        {foreach $field.value as $value}
                                            <div class="panel panel_download">
                                                {if $value.isImage}
                                                    <img style="
                                                        {if isset($value.width) && isset($value.height) && $value.width > 0 && $value.height > 0}
                                                            {if $value.width > $value.height}
                                                                {if $value.width > 45} width:45px;{/if}
                                                            {else}
                                                                {if $value.width > 45} height:45px;{/if}
                                                            {/if}
                                                        {/if}
                                                    " src="{$baseUri}{$value.name}" alt="" />
                                                {/if}
                                                {$value.name};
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
{/if}