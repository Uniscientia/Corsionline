{**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 *}

<input type="checkbox" name="multishop_override_enabled[]" value="{$params.name|escape:'htmlall':'UTF-8'}"
       id="conf_helper_{$params.name|escape:'htmlall':'UTF-8'}" {if !$params.is_disabled} checked="checked"{/if}
       onclick="psitau.toggleMultishopDefaultValue($(this), '{$params.name|escape:'htmlall':'UTF-8'}')">
<input type="hidden" name="multishop_override_fields[]" value="{$params.name|escape:'htmlall':'UTF-8'}">
<script>
    $(document).ready(function(){
        psitau.toggleMultishopDefaultValue($('#conf_helper_{$params.name|escape:'htmlall':'UTF-8'}'), '{$params.name|escape:'htmlall':'UTF-8'}');
    });
</script>
