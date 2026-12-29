(function() {

    jQuery('document').ready(function() {
        jQuery('#start').click(function() {
            jQuery('.salute').fadeOut(200); 
            jQuery('#tab').addClass("after_tab");
         jQuery('.questions').addClass("after_tab1");
            jQuery('.buttons').fadeIn(600);


        });
    });



    var back = document.getElementById('back');
    var proceed = document.getElementById('proceed');
    var input = document.querySelectorAll(".options>input");
    var table_input = document.querySelectorAll(".table input");
    var question = document.getElementsByClassName('question');
    var question1 = document.getElementById('question1');
    var question2 = document.getElementById('question2');
    var question3 = document.getElementById('question3');
    var question4 = document.getElementById('question4');
    var question5 = document.getElementById('question5');
    var question6 = document.getElementById('question6');
    var question7 = document.getElementById('question7');
    var question8 = document.getElementById('question8');

    var qIndex = 8;
    var i2=1;
    
    // variables to store value per question
    var score = document.getElementById('score');
    var score1 = document.getElementById('score1');
    var score2 = document.getElementById('score2');
    var score3 = document.getElementById('score3');
    var scorec = document.getElementById('scorec');
    var score4 = document.getElementById('score4');
    var score5 = document.getElementById('score5');
    var score6 = document.getElementById('score6');
    var score7 = document.getElementById('score7');
    var score8 = document.getElementById('score8');
    var all1 = document.getElementById('all');
    var score5t = document.getElementById('score5t');
    var score6t = document.getElementById('score6t');
    var score7t = document.getElementById('score7t');
    var score8t = document.getElementById('score8t');
    var score5t_link = document.getElementById('score5t_link');
    var score6t_link = document.getElementById('score6t_link');
    var score7t_link = document.getElementById('score7t_link');
    var score8t_link = document.getElementById('score8t_link');
    var score5_gt=document.getElementById('score5_gt');
    var score6_gt=document.getElementById('score6_gt');
    var score7_gt=document.getElementById('score7_gt');
    var score8_gt=document.getElementById('score8_gt');

    // DISPLAYING SCORE
    var calculator = document.getElementById('calculator');
    var main = document.getElementById('main');

 /*   current=question[qIndex];
    rr=jQuery("input[type=radio]").isChecked*/


   
    // Proceed button
    proceed.addEventListener("click", function() {
     i2++;

console.log(i2);


/*if(i2=="9")
{*/
 proceed.disabled = true;
  /*  if (jQuery('.table :radio[name=calls_pg]:checked, .table :radio[name=calls_dt]:checked, .table :radio[name=calls_cb]:checked, .table :radio[name=calls_cms]:checked, .table :radio[name=app_pg]:checked, .table :radio[name=app_dt]:checked, .table :radio[name=app_cb]:checked, .table :radio[name=app_cms]:checked, .table :radio[name=web_pg]:checked, .table :radio[name=web_dt]:checked, .table :radio[name=web_cb]:checked, .table :radio[name=web_cms]:checked').length == 12) {
            proceed.disabled = false;
         
      }*/

/*}

else
{*/
 if(jQuery("#question"+i2+" input[type=radio]").is(':checked') == true){
     proceed.disabled = false;
   //  alert("h1");

/*     alert("hi");*/
    //  console.log(jQuery("#question"+i+" input[type=radio]").checked);
  /*      console.log(jQuery("#custom").is(':checked'));*/
}
else if(jQuery("#question"+i2+" input[type=checkbox]").is(':checked') == true)
{
/*           alert("hi2");*/
proceed.disabled = false;
}



    else
    {
/*       alert("hi1");*/
        proceed.disabled = true;
        console.log(jQuery("#question"+i2+" input[type=radio]").is(':checked'));
        }
    /*}*/

      

        

        back.disabled = false;
        question[qIndex].style.transform = "translateX(-100%)";

        qIndex--;
        

        if (qIndex === 0) {
            proceed.disabled = false;
        }

        if (qIndex === -1) {
            main.style.display = 'none';
            calculator.style.visibility = 'visible';

            let sum = 0;

            let sumc=0;
            // calculating and storing values
            jQuery('#myForm input[type=radio]:checked').each(function() {
                if (this.value == 'y' && this.checked == true) {
                    sum += 30;
                } else if (this.value == 'n' && this.checked == true) {
                    sum += 0;
                } else if (this.value == 'na' && this.checked == true) {
                    sum += 15;
                } /*else if (this.value == 'yt' && this.checked == true) {
                    sum += 5;
                } else if (this.value == 'nt' && this.checked == true) {
                    sum += 0;
                } else if (this.value == 'nat' && this.checked == true) {
                    sum += 5;
                }*/
            });

            jQuery('#myForm input[type=checkbox]:checked').each(function() {
                if (this.checked == true) {
                    sum += 30;
                    sumc += 30;

                }
            });

            let ques1value = jQuery('#question1 input[type=radio]:checked').val();
            let ques2value = jQuery('#question2 input[type=radio]:checked').val();
            let ques3value = jQuery('#question3 input');
            let ques3values = [];
            for (let i = 0; i < ques3value.length; i++) {
                if (ques3value[i].checked === true) {
                    ques3values.push(ques3value[i].value);
                }
            }
            
            let ques4value = jQuery('#question4 input[type=radio]:checked').val();
            let ques5value = jQuery('#question5 input[type=radio]:checked').val();
            let ques6value = jQuery('#question6 input[type=radio]:checked').val();
            let ques7value = jQuery('#question7 input[type=radio]:checked').val();
            let ques8value = jQuery('#question8 input[type=radio]:checked').val();
/*
            let ques9value = jQuery('#question9 input[type=radio]:checked');
            let ques9values = [];
            for (let i = 0; i < ques9value.length; i++) {
             //   console.log(ques9value[i].value);
                if(ques9value[i].value=="yt")
                {
                    ques9values.push("5");
                }
                else if(ques9value[i].value=="nt")
                {
                    ques9values.push("0");
                }
                else if(ques9value[i].value=="nat")
                {
                    ques9values.push("5");
                }
            }*/
            var select_all;
            if (all1.checked) {
                select_all=30;
            }
            else
            {
                select_all=0;
            }
            score.value = sum - select_all;

            scorec.value= sumc-select_all;


            // scores for question5 to question8
            score1.value = ques1value;
            score2.value = ques2value;
            score3.value = ques3values.join(', ');
            score4.value = ques4value;


            if (ques5value == 'y') {
                score5.value = 30;
                score5t.value="Yes";
            } else if (ques5value == 'n') {
                score5.value = 0;
                score5t.value="No";
                score5t_link.value="https://www.kochartech.com/experience-management/";
                score5_gt.value="(Get the solution now)";

            } else if (ques5value == 'na') {
                score5.value = 15;
                score5t.value="NA";

            }

            if (ques6value == 'y') {
                score6.value = 30;
                score6t.value="Yes";
            } else if (ques6value == 'n') {
                score6.value = 0;
                score6t.value="No";
                score6t_link.value="https://www.kochartech.com/experience-management/";
                score6_gt.value="(Get the solution now)";
            } else if (ques6value == 'na') {
                score6.value = 15;
                score6t.value="NA";
            }

            if (ques7value == 'y') {
                score7.value = 30;
                score7t.value="Yes";
            } else if (ques7value == 'n') {
                score7.value = 0;
                score7t.value="No";
                score7t_link.value="https://www.kochartech.com/experience-management/";
                score7_gt.value="(Get the solution now)";
            } else if (ques7value == 'na') {
                score7.value = 15;
                score7t.value="NA";
            }

            if (ques8value == 'y') {
                score8.value = 30;
                score8t.value="Yes";
            } else if (ques8value == 'n') {
                score8.value = 0;
                score8t.value="No";
                score8t_link.value="https://www.kochartech.com/experience-management/";
                score8_gt.value="(Get the solution now)";
            } else if (ques8value == 'na') {
                score8.value = 15;
                score8t.value="NA";
            }

         /*   score9.value = ques9values.join(',');*/

            progress();
        }
    }, false);

        
        var ckYes = document.getElementById('ck_yes');
        ckYes.addEventListener('click', function () {
            proceed.disabled = false;
            // alert('done');
        }, false);


    // Back button
    back.addEventListener("click", function() {
        i2--;
        qIndex++;
        proceed.disabled = false;
        if (qIndex == 8) {
            back.disabled = true;
        }

        if (qIndex == 1) {
            proceed.disabled = false;
        }

        proceed.style.visibility = "visible";
        question[qIndex].style.transform = "translateX(0)";
    }, false);


    // Disable proceed button if a value is not checked
    for (var i = 1; i < input.length; i++) {
        input[i].addEventListener("click", function() {
            proceed.disabled = false;
           // alert(input.length);
        }, false);
    }


    // inputs for final question
  /*  jQuery('input:radio').change(function() {
    	if (jQuery('.table :radio[name=calls_pg]:checked, .table :radio[name=calls_dt]:checked, .table :radio[name=calls_cb]:checked, .table :radio[name=calls_cms]:checked, .table :radio[name=app_pg]:checked, .table :radio[name=app_dt]:checked, .table :radio[name=app_cb]:checked, .table :radio[name=app_cms]:checked, .table :radio[name=web_pg]:checked, .table :radio[name=web_dt]:checked, .table :radio[name=web_cb]:checked, .table :radio[name=web_cms]:checked').length == 12) {
      	    proceed.disabled = false;
      }
    });*/


    // Show final report
    jQuery('#report').click(function() {
        jQuery('#report_form').fadeIn();
        jQuery('#calculator').fadeOut();
    });



 jQuery("input[name = 'channel']").click(function(){
        var n = jQuery("input[type=checkbox]:checked").length;    
        if(n == 0) {
            proceed.disabled=true;
        } else {
            return true;
        }
    })


   jQuery("#all").click(function() {
              var proceed = document.getElementById('proceed');
            if (!all.checked) {
                proceed.disabled=true;
              /*  alert("test");*/
                                                                  
            }
          

    });


    // function to show score
    function progress() {
        var canvas = document.getElementById('canvas1');
        var ctx = canvas.getContext("2d");
        var al = 0;
        var start = 4.72;
        var diff;
        
        function progressBar() {
            diff = (al / 360) * Math.PI * 2;
            ctx.clearRect(0, 0, 300, 300);
            ctx.beginPath();
            ctx.arc(150, 150, 100, 0, Math.PI * 2, false);
            ctx.fillStyle = "transparent";
            ctx.fill();
            ctx.strokeStyle = "rgba(200, 200, 200, 0.3)";
            ctx.stroke();
            ctx.strokeStyle = "rgb(36, 151, 155)";
            ctx.lineWidth = 70;
            ctx.beginPath();
            ctx.arc(150, 150, 100, start, diff + start, false);
            ctx.stroke();
            if (al > score.value) {  // Calculated score
                clearTimeout(bar);
            }
            al++;
        }
        
        var bar = setInterval(progressBar, 5);
    }

})();
