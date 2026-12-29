(function () {


       jQuery('document').ready(function() {
        jQuery('#start').click(function() {
            jQuery('.salute').fadeOut(200); 
            jQuery('#tab').addClass("after_tab");
         jQuery('#questions').addClass("after_tab1");
            jQuery('.buttons').fadeIn(600);


        });
    });


    function getById (id) {
        return document.getElementById(id);
    };

    var proceed = getById('proceed');
    var back = getById('back');
    var qHeader = getById('questionHeader');
    var options = getById('options');
    var score = getById('score');
    var qDataIndex = 0;
    var sum = 0;
    var inputs = document.querySelectorAll('#options input');

    inputs.forEach(function (input) {
        input.addEventListener('click', function () {
            proceed.disabled = false;
        });
    });

    function generateQuestions(operator) {
        var k = 0;
        var ov = $('input[type=radio]:checked').val();
        console.log(ov);
        for (let i = 0; i < inputs.length; i++) {
            if (inputs[i].checked === true) {
                proceed.disabled = false;
            }
        }
        console.log(k);
        if (ov == 'apparel') {
            k = 0;
        } else if (ov == 'electronics') {
            k = 1;
        } else if (ov == 'cosmetics') {
            k = 2;
        } else if (ov == 'footwear') {
            k = 3;
        } else if (ov == 'decor') {
            k = 4;
        } else if (ov == 'food') {
            k = 5;
        } else if (ov == 'services') {
            k = 6;
        } else if (ov == 'wm') {
            k = 7;
        } else if (ov == 'bfsi') {
            k = 8;
        }

        for(let j=0; j<=13; j++)
        {
            console.log("hi");

              
        



        qHeader.textContent = questionsData[k].questions[qDataIndex].question;
        let optionsHTML = '';
        let optionsArray = questionsData[k].questions[qDataIndex].options;
        
        if (qDataIndex >= 4) {
            optionsArray = Object.keys(questionsData[k].questions[qDataIndex].options);
        }

        if (ov == 'yes' || ov == 'ai surveillance' || ov == 'people counting software' || ov == 'dedicated security' || ov == 'lmht sensors') {
            if (operator === 'pos') {
                sum += 10;
            } else {
                sum -= 10;
            }
        } else if (ov == 'customer feedback' || ov == 'mystery shoppers' || ov == 'manual surveillance' || ov == 'field visits' || ov == 'through cctv cameras' || ov == 'mall security' || ov == 'shared security' || ov == 'manually') {
            if (operator === 'pos') {
                sum += 5;
            } else {
                sum -= 5;
            }
        } else if (ov == 'store manager' || ov == 'we check it manually' || ov == 'on the basis of sales' || ov == 'using guards') {
            if (operator === 'pos') {
                sum += 3;
            } else {
                sum -= 3;
            }
        } else {
            sum += 0;
        }

        optionsArray.forEach(function (option, index, value) {
            optionsHTML += '<input type="radio" name="option" value="' + option + '" id="' + value + (index + 1) + '"><label for="' + value + (index + 1) + '">' + option + '</label>';
        });
        
        jQuery("#questions").append("<div class='slide'><h3 id='questionHeader'>"+questionsData[k].questions[qDataIndex].question+"</h3><div id='options'>"+optionsHTML+"</div></div>");

        options.innerHTML = optionsHTML;

        score.textContent = sum + '/100';
    }
}

    proceed.addEventListener('click', function () {
        generateQuestions('pos');
        qDataIndex++;
        if (qDataIndex >= 13) {
            // proceed.disabled = true;
            qHeader.style.display = "none";
            options.style.display = "none";
            $('.buttons').fadeOut();
            $('#score').css('font-size', '80px');
        }
        back.disabled = false;
    }, false);

    back.addEventListener('click', function () {
        qDataIndex--;
        generateQuestions('neg');
        if (qDataIndex <= 0) {
            back.disabled = true;
        }
    });
})();