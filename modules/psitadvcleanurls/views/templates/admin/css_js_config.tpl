{**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 *}

<script type="text/javascript">
    var psitau = psitau || { };
    psitau.isPs15 = {if $is_ps_15}true{else}false{/if};
    psitau.isPsMin16 = {if $is_ps_min_16}true{else}false{/if};
    psitau.isPs16 = {if $is_ps_16}true{else}false{/if};
    psitau.isPsMin17 = {if $is_ps_min_17}true{else}false{/if};
    psitau.generateLinkRewriteUrl = '{$psitau_js.generate_link_rewrite_url|escape:'html':'UTF-8'|psitauCorrectTheMess}';
    psitau.redirectUrl = '{$psitau_js.redirect_url|escape:'html':'UTF-8'|psitauCorrectTheMess}';
    psitau.translateOk = '{l s='OK' mod='psitadvcleanurls'}';
</script>
