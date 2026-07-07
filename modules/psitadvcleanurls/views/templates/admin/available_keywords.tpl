{**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 *}

{l s='Available keywords:' mod='psitadvcleanurls'}
<a href="javascript:;" onclick="psitau.toggleDescription('desc_{$psitau_input_id|escape:'htmlall':'UTF-8'}')">
    {l s='Show/Hide' mod='psitadvcleanurls'}
</a>
<div id="desc_{$psitau_input_id|escape:'htmlall':'UTF-8'}" style="display:none;">
    {l s='To add a keyword click on it!' mod='psitadvcleanurls'}<br />
    {foreach from=$psitau_keywords item=psitau_keyword name=psitau_keywords_loop}
        <a href="javascript:;" onclick="{$psitau_js_function|escape:'htmlall':'UTF-8'}('{$psitau_keyword|escape:'htmlall':'UTF-8'}', '{$psitau_input_id|escape:'htmlall':'UTF-8'}')">
            {literal}{{/literal}{$psitau_keyword|escape:'htmlall':'UTF-8'}{literal}}{/literal}
        </a>
        {if !$smarty.foreach.psitau_keywords_loop.last}, {/if}
    {/foreach}
</div>
