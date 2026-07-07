{*
 *
 * 2011-2020 JUML69
 *
 *  @author    JUML69 
 *  @copyright 2011-2020 JUML69
 *  @version   Release:1.0.0
 *  @license   One Domain Licence
 *
*}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
.checked {
  color: orange;
}
</style>


<div class="lyo-carousel lyoFacebookReviews" data-nb-items="{$nbItems}">

	{foreach from=$ratings item="rating" name=reviews}
		<div class="card">
		  	<div class="card-body">
			  	
		    	{if !empty($rating.review_text)}<p class="card-text reviews">{$rating.review_text}.</p>{/if}
		    	{if !empty($rating.reviewer)}<p class="right">{$rating.reviewer}  </p>{/if}
				<span class="fa fa-star checked"></span>
<span class="fa fa-star checked"></span>
<span class="fa fa-star checked"></span>
<span class="fa fa-star checked"></span>
<span class="fa fa-star checked"></span>
		    
		    	{if !empty($rating.rating)}
			  		<p class="right">
			  			{for $start=1 to $rating.rating}
		        	    	<span style="" class="float-right"><i class="{if $rating.rating >= $start} text-warning {/if}material-icons star_rate notranslate">star_rate</i></span>
						{/for}
		    	     </p>
		    	{/if}
		   		{if !empty($rating.created_time)}<p class='datetime right'>{$rating.created_time|date_format}  </p>{/if}
		  	</div>
		</div>
	{/foreach}
</div>	