<button class="btn btn-primary" 
        style="margin-bottom: 10px;"
        title="{$label nofilter}"
        onclick="if (window.$zoho) {
                   var $zs = $zoho.salesiq || $zoho.livedesk;
                   $zs.floatwindow.visible('show');
                   {if ! isset($error)}
                   $zs.visitor.question({$question nofilter});
                   $zs.chat.start();
                   {/if}
                 }
                 return false;">
  <span>{$label nofilter}</span>
</button>

