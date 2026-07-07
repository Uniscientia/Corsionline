/**
 * 2011-2020 JUML69
 *
 *  @author    JUML69 <contact@lyondev.fr>
 *  @copyright 2011-2020 JUML69
 *  @version   Release:1.0.0
 *  @license   One Domain Licence
 */
 
$(document).ready(function(){
	$( document).find(".lyo-carousel").each(function(){
	
		$(this).lyoOwlCarousel({
			itemsDesktop: false,
	        itemsDesktopSmall:false,
	        mouseDrag:false,
	        touchDrag:(isLyoMobile() ? true : false),
	        autoPlay:9000,
	        rewindNav:true,
	        navigation:false,
	        pagination:false,
	        items:($(this).attr("data-nb-items") ? $(this).attr("data-nb-items") : 1),
	        navigationText: [
	          "<i class='owl-prev fa fa-caret-left fa-5x' style='color:#869791'>&lrm;</i>",
	          "<i class='owl-next fa fa-caret-right fa-5x' style='color:#869791'>&lrm;</i>"
	        ]
		});
	});
	
	
});
function isLyoMobile(){
    if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
        return true;
    }
    return false;
}