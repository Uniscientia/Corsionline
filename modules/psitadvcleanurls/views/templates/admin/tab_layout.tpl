{**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 *}

<div class="row">
    <div id="psitau_tabs" class="col-lg-2 col-md-3">
        <div class="list-group">
            {foreach from=$psitau_tab_layout item=psitau_tab}
                <a class="list-group-item{if $psitau_active_tab == $psitau_tab.id} active{/if}"
                   href="#{$psitau_tab.id|escape:'htmlall':'UTF-8'}"
                   aria-controls="{$psitau_tab.id|escape:'htmlall':'UTF-8'}" role="tab" data-toggle="tab">
                    {$psitau_tab.title|escape:'htmlall':'UTF-8'|psitauCorrectTheMess}
                </a>
            {/foreach}
        </div>
    </div>
    <div class="col-lg-10 col-md-9">
        <div class="tab-content">
            {foreach from=$psitau_tab_layout item=psitau_tab}
                <div role="tabpanel" class="tab-pane{if $psitau_active_tab == $psitau_tab.id} active{/if}" id="{$psitau_tab.id|escape:'htmlall':'UTF-8'}">
                    {$psitau_tab.content|escape:'html':'UTF-8'|psitauCorrectTheMess}
                </div>
            {/foreach}
        </div>
    </div>
</div>
<div class="clearfix"></div>
