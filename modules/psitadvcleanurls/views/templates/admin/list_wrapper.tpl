{**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 *}

{if $is_ps_15}
<br /><br />
<fieldset>
    <legend>{$list_title_15|escape:'html':'UTF-8'}</legend>
{/if}
    {$generated_list|escape:'html':'UTF-8'|psitauCorrectTheMess}
{if $is_ps_15}
</fieldset>
<br /><br />
{/if}
