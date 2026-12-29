jQuery(document).ready(function(){
    jQuery(".wpcf7-mathcaptcha").attr("placeholder", "Enter Captcha");
     /*Current Time*/
    var param1 = new Date();
    var param2 = /*param1.getDate() + '/' + (param1.getMonth()+1) + '/' + param1.getFullYear() + ' ' +*/ param1.getHours() + ':' + param1.getMinutes() + ':' + param1.getSeconds();
    var AMorPM = (param1.getHours() >= 12) ? 'PM' : 'AM';
    var dt = param2 + " : " + AMorPM;
    jQuery('#closuredate').val(dt);
    /*Current Time*/
    /*Letters Only*/
         jQuery(".lettersonly").keypress(function(event){
        var inputValue = event.which;
        // allow letters and whitespaces only.
        if ((inputValue > 64 && inputValue < 91) || (inputValue > 96 && inputValue < 123) || (inputValue == 9) || (inputValue == 32) ||(inputValue == 8) || (inputValue === 0)) { 
        }
        else
        {
            event.preventDefault();
        }
    });
    /*Letters Only*/
  
     /*Digits Only*/
    var specialKeys = new Array();
        specialKeys.push(8); //Backspace
        specialKeys.push(9); //Tab
        specialKeys.push(37);//Arrows
        specialKeys.push(38);//Arrows
        specialKeys.push(39);//Arrows
        specialKeys.push(40);//Arrows
        specialKeys.push(46);//Delete

      jQuery(".digitsonly").keypress(function(event){
       

            var keyCode = event.which
        // allow letters and whitespaces only.
        if ((keyCode >= 48 && keyCode <= 57)  ||(keyCode == 8) || (keyCode === 0) ){ 
        }
        else
        {
            event.preventDefault();
        }
        });
    /*Digits Only*/
});
 
    jQuery('.digitsonly').keypress(function(objEvent) {        
        if (objEvent.ctrlKey) {          
            if (objEvent.keyCode == 65) {                         

                return true;
            }            
        }        
    });


 jQuery('.lettersonly').bind("cut copy paste",function(e) {
          e.preventDefault();
      });
 jQuery('.digitsonly').bind("cut copy paste",function(e) {
          e.preventDefault();
      });
/* letter only copy paste special characters and letters */
/*jQuery(function(){

   jQuery( ".lettersonly" ).bind( 'paste',function()
   {
       setTimeout(function()
       { 
          var data= jQuery( '.lettersonly' ).val() ;
          var dataFull = data.replace(/[^\w\s]/gi, '');
          jQuery( '.lettersonly' ).val(dataFull);
       });

    });
});

jQuery(function(){

   jQuery( ".lettersonly" ).bind( 'paste',function()
   {
       setTimeout(function()
       { 
          var data1= jQuery( '.lettersonly' ).val() 
          var dataFull1 = data1.replace(/[0-9]+/g, '');
         jQuery( '.lettersonly' ).val(dataFull1);
       });

    });
});*/
jQuery(document).ready(function(e) {
    jQuery('.wpcf7-submit').click(function() {
        var email = jQuery('.business_email').val();
        var email = jQuery(this).parents(".wpcf7").find(".business_email").val();
        var reg = /^([\w-\.]+@(?!gmail.com)(?!yahoo.com)(?!hotmail.com)(?!yahoo.co.in)(?!aol.com)(?!abc.com)(?!xyz.com)(?!pqr.com)(?!rediffmail.com)(?!live.com)(?!outlook.com)(?!me.com)(?!msn.com)(?!ymail.com)([\w-]+\.)+[\w-]{2,4})?$/;
        if (reg.test(email)) {
			document.getElementById("alert").setAttribute("class", "d-none");
			return 0;
			} else {
			// jQuery(".business_email" ).next().html( "Enter Business Email" );
			// alert('Please Enter Business Email Address');
			 document.getElementById("alert").removeAttribute("class", "d-none");
			 jQuery('.business_email').focus();
            return false;
        }
    });
});
