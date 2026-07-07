{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2017 Globo JSC
* @license   please read license in file license.txt
* @link	     http://www.globosoftware.net
*/
*}

<table class="table table-bordered">
    <thead>
        <tr>
            <th colspan="2">{$formLabel}</th>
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