<!--Start of Zoho SalesIQ Script-->
	{Tools::htmlentitiesDecodeUTF8($salesiq_widget_code) nofilter}
<script>
	var $zoho =$zoho || {};
	var $zs = $zoho.salesiq || $zoho.livedesk;
	$zs.ready = function() {
	  $zs.visitor.name({$customerName nofilter});
	  $zs.visitor.email({$customerEmail nofilter});
  	{if isset($hideOnLoad) && $hideOnLoad}      
    	$zs.floatbutton.visible("hide");
    	$zs.floatwindow.visible("hide");
  	{/if}
	};
</script>
<!--End of Zoho SalesIQ Script-->
