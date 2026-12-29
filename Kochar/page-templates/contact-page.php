<?php

/**

 * Template Name: Contact Us Page

 *

 * @package WordPress

 * @subpackage Twenty_Fourteen

 * @since Twenty Fourteen 1.0

 */



get_header(); ?>





<div id="main-content">



<?php

	// Page thumbnail and title.

	twentyfourteen_post_thumbnail();

	the_title( '<header class="entryHeader mobileMT"><div class="container"><h1 class="entry-title">', '</h1></div></header>' );

?>



<div class="container">



<?php

	// Start the Loop.

	while ( have_posts() ) : the_post();

	the_content();



?>

<?php endwhile; ?>	



</div>		



	<?php if(get_field('offices_title')) { ?>	



	<div class="offices">

		

		<div class="container">

			

			<span class="officeTitle textCenter"><?php the_field('offices_title'); ?></span>



			<div id="horizontalTab">



	           <!--  <ul class="resp-tabs-list textCenter">

	                <li>Corporate &amp; Marketing</li>

	                <li>Others</li>

	            </ul> -->

	            



	                	<?php $i = 1; ?>



	                	<?php while( has_sub_field('offices') ): ?>	                		



		                	<?php if(get_sub_field('office_type') == 'Others'){ ?>



		                		<?php $i++; ?>



		                		<div class="ofcBlock col6<?php if($i % 2){ echo ' last';} ?>">

		                			

									<div class="ofcPic">

										<img src="<?php the_sub_field('office_image'); ?>" alt="<?php the_sub_field('office_name'); ?>">									

									</div>								



									<div class="ofcDetails">

										

										<span class="ofcName"><?php the_sub_field('office_name'); ?></span>

					

										<?php the_sub_field('office_address'); ?>



									</div>



									<div class="clearfix"></div>



		                		</div>

		                		

							<?php } ?>



		                <?php endwhile; ?>



		                <div class="clearfix"></div>

	                    

	                </div>



	            </div>

	        </div>



		</div>



	</div>



	<div class="googlemap">

		

		<div id="map_canvas" class="mapping"></div>



	</div>



	<?php } ?>





</div>



<script>



jQuery(function($) {

    // Asynchronously Load the map API 

    var script = document.createElement('script');

    script.src = "http://maps.googleapis.com/maps/api/js?sensor=false&callback=initialize";

    document.body.appendChild(script);

});



function initialize() {

    var map;

    var bounds = new google.maps.LatLngBounds();

    var mapOptions = {

        mapTypeId: 'roadmap'

    };

                    

    // Display a map on the page

    map = new google.maps.Map(document.getElementById("map_canvas"), mapOptions);

    map.setTilt(45);

        

    // Multiple Markers

    var markers = [

        ['Gurgaon, Corporate Office', 28.494947,77.082879],

        ['Mumbai, Marketing Office', 19.12032,72.9245293],

        ['Amritsar - I', 31.646902,74.8643384],

        ['Amritsar - II', 31.6410199,74.8790584],

        ['Kolkata', 22.603477,88.424626],

        ['Ludhiana', 30.890026,75.876023],

        /*['Bangalore', 12.953283,77.579807],*/

        ['Vadodara', 22.278085,73.197891],

       /* ['Chennai', 13.086835,80.163116]*/

    ];

                        

    // Info Window Content

    var infoWindowContent = [

        ['<div class="info_content">' +

        '<h3>Gurgaon, Corporate Office</h3>' +

        '<p>Gurgaon<br> Kochar Infotech Limited <br> 76-B, Udyog Vihar, Phase-IV,<br> Gurgaon &ndash; 122001<br>Email: info@kochartech.com<br>Phone: +91-(0124)-4263611<br> (IST: 10AM &ndash; 7PM)</p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Mumbai, Marketing Office</h3>' +

        '<p>Kochar Infotech Limited<br>WeWork, 247 Park,<br>Lal Bahadur Shastri Rd,<br>Gandhi Nagar 13th Floor,<br>Hindustan C, Mumbai,<br> Maharashtra 400079<br> (IST: 9:30AM – 6:30PM) </p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Amritsar - I</h3>' +

        '<p>Kochar Infotech Limited<br>311, Green Avenue,<br> Amritsar – 143001</p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Amritsar - II</h3>' +

        '<p>Kochar Infotech Limited<br> Nidhi-2, Lawrence Road,<br> Amritsar – 143001</p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Kolkata</h3>' +

        '<p>Kochar Infotech Limited<br>"Swastik Building",<br> Kazi Nazrul Islam Avenue VIP Road<br> Kolkata – 700157 </p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Ludhiana</h3>' +

        '<p>Kochar Infotech Limited<br>Savitri-2 Complex, 2nd Floor,<br> Dholewal Chowk,<br> Ludhiana, Punjab – 141003</p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Bangalore</h3>' +

        '<p>Kochar Infotech Limited<br>148, R V Road, VV Puram Near Minerva Circle,<br> Bangalore – 560004 </p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Vadodara</h3>' +

        '<p>Kochar Infotech Limited<br> Kirti Plaza, Nr. Pramukh Prasad Cross Roads,<br> Manjalpur, Vadodara – 390011</p>' + '</div>'],

        ['<div class="info_content">' +

        '<h3>Chennai</h3>' +

        '<p>Kochar Infotech Limited<br> 2nd floor, Kochar Technology Park<br> Ambattur Industrial Estate, Ambattur<br> Chennai – 600058 </p>' + '</div>']

    ];

        

    // Display multiple markers on a map

    var infoWindow = new google.maps.InfoWindow(), marker, i;

    

    // Loop through our array of markers & place each one on the map  

    for( i = 0; i < markers.length; i++ ) {

        var position = new google.maps.LatLng(markers[i][1], markers[i][2]);

        bounds.extend(position);

        marker = new google.maps.Marker({

            position: position,

            map: map,

            title: markers[i][0]

        });

        

        // Allow each marker to have an info window    

        google.maps.event.addListener(marker, 'click', (function(marker, i) {

            return function() {

                infoWindow.setContent(infoWindowContent[i][0]);

                infoWindow.open(map, marker);

            }

        })(marker, i));



        // Automatically center the map fitting all markers on the screen

        map.fitBounds(bounds);

    }



    // Override our map zoom level once our fitBounds function runs (Make sure it only runs once)

    var boundsListener = google.maps.event.addListener((map), 'bounds_changed', function(event) {        

        google.maps.event.removeListener(boundsListener);

    });

    

}



function infoOpen(i)

{

    google.maps.event.trigger(markers[i],'click');

}



</script>



<?php get_footer(); ?>





