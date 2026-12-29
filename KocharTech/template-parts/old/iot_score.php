<?php 
/*
Template Name: IoT Score
*/
get_header();
 ?>
<style type="text/css">

	body {
    margin: 0;
    padding: 0;
    background-color: rgb(210, 216, 232);
    color: #fff;
    transition: all 0.3s;
}
.tab-img
{
position: absolute; left: 50%; transform: translateX(-50%); top: 120px; max-width: 100%;
}
main #tab {
    display: none;
    width: 100%;
    overflow: hidden;
    opacity: 0;
   margin-top: -1000px;
   height: 100%;
}
#particle-canvas {
    width: 100%;
    height: 80%;
    left: 0px;
    z-index: 0;
    top: 60px;
}
main .salute {
    margin-top: 130px;
    text-align: center;
    position: relative;
}
main .salute h2 {
    font-weight: 400;
    font-size: 32px;
    letter-spacing: 0.8px;
    line-height: 44px;
    color: #fff;
    text-align: center;
}
main .salute button {
    background: var(--blue);
    border: 0;
    outline: none;
    padding: 13px 40px;
    border-radius: 50px;
    color: #fff;
    font-weight: 500;
    margin-top: 34px;
    transition: all 0.2s;
}
.after_tab
{
opacity: 1;
display: block!important;
animation-name: tabmove;
animation-duration: 1s;
animation-fill-mode: forwards;
}
.after_tab1
{
opacity: 1;
display: block!important;
animation-name: tabmove1;
animation-duration: 1s;
animation-fill-mode: forwards;
}
@keyframes tabmove
{
0%
{
margin-top: -1000px;
opacity: 0;
}
100%
{
    margin-top: 38px;
    opacity: 1;
}
}
@keyframes tabmove1
{
0%
{
  margin-top: -1000px;
opacity: 0;
}
100%
{
    margin-top: 0;
    opacity: 1;
}
}
#particle-canvas div
{
    background: unset!important;
}

body * {
    transition: all 0.3s;
}
.navbar-fixed, .homepage_footer 
{
display: none;
}
label:hover, input[type=radio] {
    cursor: pointer;
}

:root {
    --blue: rgb(67, 110, 222);
    --red: rgb(204, 65, 98);
    --gray: rgb(143, 154, 186);
}

.content {
    background: url('<?php echo get_template_directory_uri(); ?>/images/iot_score/1st-page-background.jpg') no-repeat;
    background-size: cover;
    background-position: center;
    width: 100%;
    height: 500px;
    overflow: hidden;
}

header {
    width: 100%;
    max-width: 1170px;
    margin: 0 auto;
    padding: 25px 0;
}

header h1{
    float: left;
    margin: 0;
    background: url('<?php echo get_template_directory_uri(); ?>/images/iot_score/Ktech-logo.png') no-repeat;
    text-indent: -9999px;
    background-size: contain;
    width: 155px;
    height: 50px;
}

header > nav > ul {
    float: right;
    list-style: none;
    padding: 0;
}

header li {
    display: inline-block;
    font-size: 14px;
    padding-left: 16px;
}

header li i {
    font-size: 20px;
    transform: translate(-4px, 3px);
}

header a {
    color: #fff;
    text-decoration: none;
}

main {
    clear: both;
    width: 100%;
    max-width: 960px;
    margin: 0 auto;
    height: 100%;
}


#start h2 {
    font-size: 36px;
    font-weight: lighter;
    text-align: center;
}

#start a {
    background: var(--blue);
    display: block;
    margin: 0 auto;
    text-align: center;
    font-weight: 600;
    width: 170px;
    padding: 15px 0;
    border-radius: 30px;
    border: solid 2px var(--blue);
}

#start a:hover {
    cursor: pointer;
    background: transparent;
    border: solid 2px #fff;
}

#start #caption {
    color: var(--gray);
    text-align: center;
    font-size: 18px;
    font-weight: 700;
    margin-top: 160px;
}

#questions {
    width: 100%;
    max-width: 590px;
    top: 142px;
    height: 100%;
    max-height: 360px;
    margin: 0 auto;
    background-color: rgb(39, 61, 118);
    background-image: url('<?php echo get_template_directory_uri(); ?>/images/iot_score/Buildings.png');
    background-repeat: no-repeat;
    background-position: bottom center;
    display: none;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}

#questionHeader {
    text-align: center;
    margin-top: 25px;
    font-family: 'Oswald', sans-serif;

}

input[type="radio"] {
    opacity: 0;
    display: none;
}

label:hover {
    cursor: pointer;
}

#options {
    page-break-inside: avoid;
    break-inside: avoid;
    box-sizing: border-box;
    width: 100%;
    max-width: 420px;
    margin: 0 auto;
    margin-top: 30px;
}

#options label {
    font-size: 14px;
    display: inline-block;
    padding: 5px 0;
    width: 50%;
    float: left;
    background: url('<?php echo get_template_directory_uri(); ?>/images/iot_score/Unchecked-radio.png') no-repeat;
    background-position: left center;
    background-size: 16px 16px;
    padding-left: 26px;
	letter-spacing: .5px;
    text-transform: capitalize;
    font-weight: 600;
}

#options input[type="radio"]:checked + label {
    background: url('<?php echo get_template_directory_uri(); ?>/images/iot_score/Checked-radio.png') no-repeat;
    background-position: left center;
    background-size: 16px 16px;
    padding-left: 26px;
}

.buttons {
    width: 100%;
    margin: 0 auto;
    float: left;
    text-align: center;
    top: 77%;
    position: absolute;
}

.buttons button:first-child {
    background: var(--red);
}

.buttons button:nth-child(2) {
    background: var(--blue);
}

.buttons button {
    border: none;
    outline: none;
    width: 100px;
    padding: 10px 0;
    color: #fff;
    border-radius: 20px;
    margin-top: 2%;
    margin-left: 30px;
}

.buttons button:disabled {
    background: gray;
}

.buttons button:hover {
    cursor: pointer;
}

footer {
    margin: 0 auto;
    width: 100%;
    max-width: 960px;
    margin-bottom: 25px;
}

footer p {
    text-align: right;
    color: var(--gray);
    font-size: 12px;
    position: absolute;
    bottom: 20px;
    right: 11%;
}

@media (max-width: 961px) {
    nav {
        display: none;
    }
}
</style>

<div class="content">
<div id="particle-canvas"></div>
            <header>
                <h1>Kochar Tech</h1>
                <nav>
                    <ul>
                       <li><img src="<?php bloginfo('template_url'); ?>/images/cx_score/smartphone.png" style="width: 12px"> + 91-98770-98771</li>
                            <li><img src="<?php bloginfo('template_url'); ?>/images/cx_score/envelope.png" style="width: 20px"> sales@kochartech.com</li>
                    </ul>
                </nav>
            </header>
    
            <main>
                <div class="salute">
                        <h2 id="begin">What is your Customer<br>Experience Score</h2>
                        <button id="start">Find out now</button>
                </div>
                <div id="tab">
                <img src="<?php echo get_template_directory_uri(); ?>/images/iot_score/LED.png" alt="frame" class="tab-img">

                <div id="questions">
                    <h3 id="questionHeader">What is your industry?</h3>
                    <div id="options">
                        <input type="radio" name="industry" id="apparel" value="apparel">
                        <label for="apparel">Apparel</label>
                        <input type="radio" name="industry" id="electronics" value="electronics">
                        <label for="electronics">Electronics</label>
                        <input type="radio" name="industry" id="cosmetics" value="cosmetics">
                        <label for="cosmetics">Cosmetics</label>
                        <input type="radio" name="industry" id="footwear" value="footwear">
                        <label for="footwear">Footwear</label>
                        <input type="radio" name="industry" id="decor" value="decor">
                        <label for="decor">Decor</label>
                        <input type="radio" name="industry" id="food" value="food">
                        <label for="food">Food &amp; Dining</label>
                        <input type="radio" name="industry" id="services" value="services">
                        <label for="services">Services</label>
                        <input type="radio" name="industry" id="wm" value="wm">
                        <label for="wm">Warehouse/Manufacturing</label>
                        <input type="radio" name="industry" id="bfsi" value="bfsi">
                        <label for="bfsi">Banking/Financial Institutions</label>
                    </div>
                    <div class="buttons">
                        <button id="back" disabled>Back</button>
                        <button id="proceed" disabled>Proceed</button>
                    </div>
                    <div id="score" style="text-align: center;"></div>
                </div>
                </div>
            </main>

            <footer>
                <p>Copyright &copy; 2019 KocharTech. All Rights Reserved.</p>
            </footer>
        </div>

        <script src="<?php echo get_template_directory_uri(); ?>/js/questions.js"></script>
        <script src="<?php echo get_template_directory_uri(); ?>/js/question_script.js"></script>
        <script type="text/javascript">
	// particle.min.js hosted on GitHub
// Scroll down for initialisation code

!function(a){var b="object"==typeof self&&self.self===self&&self||"object"==typeof global&&global.global===global&&global;"function"==typeof define&&define.amd?define(["exports"],function(c){b.ParticleNetwork=a(b,c)}):"object"==typeof module&&module.exports?module.exports=a(b,{}):b.ParticleNetwork=a(b,{})}(function(a,b){var c=function(a){this.canvas=a.canvas,this.g=a.g,this.particleColor=a.options.particleColor,this.x=Math.random()*this.canvas.width,this.y=Math.random()*this.canvas.height,this.velocity={x:(Math.random()-.5)*a.options.velocity,y:(Math.random()-.5)*a.options.velocity}};return c.prototype.update=function(){(this.x>this.canvas.width+20||this.x<-20)&&(this.velocity.x=-this.velocity.x),(this.y>this.canvas.height+20||this.y<-20)&&(this.velocity.y=-this.velocity.y),this.x+=this.velocity.x,this.y+=this.velocity.y},c.prototype.h=function(){this.g.beginPath(),this.g.fillStyle=this.particleColor,this.g.globalAlpha=.7,this.g.arc(this.x,this.y,1.5,0,2*Math.PI),this.g.fill()},b=function(a,b){this.i=a,this.i.size={width:this.i.offsetWidth,height:this.i.offsetHeight},b=void 0!==b?b:{},this.options={particleColor:void 0!==b.particleColor?b.particleColor:"#0098da",background:void 0!==b.background?b.background:"#eee",interactive:void 0!==b.interactive?b.interactive:!0,velocity:this.setVelocity(b.speed),density:this.j(b.density)},this.init()},b.prototype.init=function(){if(this.k=document.createElement("div"),this.i.appendChild(this.k),this.l(this.k,{position:"absolute",top:0,left:0,bottom:0,right:0,"z-index":1}),/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(this.options.background))this.l(this.k,{background:this.options.background});else{if(!/\.(gif|jpg|jpeg|tiff|png)$/i.test(this.options.background))return console.error("Please specify a valid background image or hexadecimal color"),!1;this.l(this.k,{background:'url("'+this.options.background+'") no-repeat center',"background-size":"cover"})}if(!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(this.options.particleColor))return console.error("Please specify a valid particleColor hexadecimal color"),!1;this.canvas=document.createElement("canvas"),this.i.appendChild(this.canvas),this.g=this.canvas.getContext("2d"),this.canvas.width=this.i.size.width,this.canvas.height=this.i.size.height,this.l(this.i,{position:"absolute"}),this.l(this.canvas,{"z-index":"1",position:"relative"}),window.addEventListener("resize",function(){return this.i.offsetWidth===this.i.size.width&&this.i.offsetHeight===this.i.size.height?!1:(this.canvas.width=this.i.size.width=this.i.offsetWidth,this.canvas.height=this.i.size.height=this.i.offsetHeight,clearTimeout(this.m),void(this.m=setTimeout(function(){this.o=[];for(var a=0;a<this.canvas.width*this.canvas.height/this.options.density;a++)this.o.push(new c(this));this.options.interactive&&this.o.push(this.p),requestAnimationFrame(this.update.bind(this))}.bind(this),500)))}.bind(this)),this.o=[];for(var a=0;a<this.canvas.width*this.canvas.height/this.options.density;a++)this.o.push(new c(this));this.options.interactive&&(this.p=new c(this),this.p.velocity={x:0,y:0},this.o.push(this.p),this.canvas.addEventListener("mousemove",function(a){this.p.x=a.clientX-this.canvas.offsetLeft,this.p.y=a.clientY-this.canvas.offsetTop}.bind(this)),this.canvas.addEventListener("mouseup",function(a){this.p.velocity={x:(Math.random()-.5)*this.options.velocity,y:(Math.random()-.5)*this.options.velocity},this.p=new c(this),this.p.velocity={x:0,y:0},this.o.push(this.p)}.bind(this))),requestAnimationFrame(this.update.bind(this))},b.prototype.update=function(){this.g.clearRect(0,0,this.canvas.width,this.canvas.height),this.g.globalAlpha=1;for(var a=0;a<this.o.length;a++){this.o[a].update(),this.o[a].h();for(var b=this.o.length-1;b>a;b--){var c=Math.sqrt(Math.pow(this.o[a].x-this.o[b].x,2)+Math.pow(this.o[a].y-this.o[b].y,2));c>120||(this.g.beginPath(),this.g.strokeStyle=this.options.particleColor,this.g.globalAlpha=(120-c)/120,this.g.lineWidth=.7,this.g.moveTo(this.o[a].x,this.o[a].y),this.g.lineTo(this.o[b].x,this.o[b].y),this.g.stroke())}}0!==this.options.velocity&&requestAnimationFrame(this.update.bind(this))},b.prototype.setVelocity=function(a){return"fast"===a?1:"slow"===a?.33:"none"===a?0:.66},b.prototype.j=function(a){return"high"===a?5e3:"low"===a?2e4:isNaN(parseInt(a,10))?1e4:a},b.prototype.l=function(a,b){for(var c in b)a.style[c]=b[c]},b});

// Initialisation

var canvasDiv = document.getElementById('particle-canvas');
var options = {
  particleColor: '#eee',
  interactive: true,
  speed: 'high',
  density: 'medium'
};
var particleCanvas = new ParticleNetwork(canvasDiv, options);
</script>

  <script type="text/javascript">
var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = decodeURIComponent(window.location.search.substring(1)),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : sParameterName[1];
        }
    }
};
    var name11 = getUrlParameter('utm_name');
    var email11=getUrlParameter('utm_email');
    var company11=getUrlParameter('utm_company');
    jQuery("#lead-name").val(name11);
    jQuery("#lead-email").val(email11);
    jQuery("#lead-company").val(company11);
    window.history.pushState({}, document.title, "/" + "iot-score/");
</script>
    </body>

<?php get_footer(); ?>