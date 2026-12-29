
	var speed = 30;
	var pic, numImgs, arrLeft, i, totalWidth, n, myInterval; 


	
jQuery(window).load(function(){
	pic = jQuery("#clientLogos").children("img");
	numImgs = pic.length;
	arrLeft = new Array(numImgs);

	for (i=0;i<numImgs;i++){

		totalWidth=0;
		for(n=0;n<i;n++){
			totalWidth += jQuery(pic[n]).width() + 40;
		}

		arrLeft[i] = totalWidth;
		jQuery(pic[i]).css("left",totalWidth);
	}

	myInterval = setInterval("flexiScroll()",speed);
	jQuery('#imageloader').hide();
	jQuery(pic).show();
	
	/* Set up click thrus*/
	//$("#logoslider img.customerlogo").click(function() {
//		var url_stem='/'; /* Change this if you want to redirect to a subdirectory,
//		eg. /customers/coca-cola.html
//		*/
//		var alt_text=$(this).attr('alt');
//		window.location=url_stem+alt_text+".html";
//	});
	
	
});

function flexiScroll(){

	for (i=0;i<numImgs;i++){
		arrLeft[i] -= 1;		

		if (arrLeft[i] == -(jQuery(pic[i]).width())){
			totalWidth = 0;
			for (n=0;n<numImgs;n++){
				if (n!=i){
					totalWidth += jQuery(pic[n]).width() + 40;
				}
			}
			arrLeft[i] =  totalWidth;
		}
		jQuery(pic[i]).css("left",arrLeft[i]);
	}
}
