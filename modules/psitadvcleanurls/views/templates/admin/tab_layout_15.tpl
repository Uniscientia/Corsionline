{**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 *}

<div id="psitau_tabs_15" class="productTabs">
    <ul class="tab">
        {foreach from=$psitau_tab_layout item=psitau_tab}
            <li class="tab-row">
                <a class="tab-page{if $psitau_active_tab == $psitau_tab.id} selected{/if}" href="javascript:;"
                   id="{$psitau_tab.id|escape:'htmlall':'UTF-8'}_tab">
                    {$psitau_tab.title|escape:'htmlall':'UTF-8'|psitauCorrectTheMess}
                </a>
            </li>
        {/foreach}
    </ul>
</div>
<div id="modules_tab_list">
    <div class="tab-pane" id="psitau_tabs_content_15">
        {foreach from=$psitau_tab_layout item=psitau_tab}
            <div class="product-tab-content{if $psitau_active_tab == $psitau_tab.id} active{/if}" id="{$psitau_tab.id|escape:'htmlall':'UTF-8'}_tab_content">
                {$psitau_tab.content|escape:'html':'UTF-8'|psitauCorrectTheMess}
            </div>
        {/foreach}
    </div>
</div>
