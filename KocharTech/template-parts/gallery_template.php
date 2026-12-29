<?php /*
Template Name: Gallery Template
*/ get_header();
 ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/gallery.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<div class="container-fluid gallery_header">
	
	<div id="tabs">
  <ul>

		<?php

// check if the repeater field has rows of data
if( have_rows('galleries') ):
$countcat=1;
 	// loop through the rows of data
    while ( have_rows('galleries') ) : the_row();
    ?>
    <li><a href="#tabs-<?php echo $countcat ?>"><?php the_sub_field('category_name'); ?></a></li>

    <?php $countcat++; endwhile; endif; ?>
  </ul>





		<?php

// check if the repeater field has rows of data
if( have_rows('galleries') ):
$count=1;
 	// loop through the rows of data
    while ( have_rows('galleries') ) : the_row();




	 $images = get_sub_field('single_gallery');
$size = 'medium'; // (thumbnail, medium, large, full or custom size)

if( $images ): ?>



	<div class="gallery" >
		



    <div id="tabs-<?php echo $count ?>">
    <div class="flexible">
        <?php
        	
         foreach( $images as $image ): ?>

        		
			
			<a href="<?php echo $image['sizes']['large']; ?>" rel="hash_<?php echo $count; ?>">
				<img src="<?php echo $image['sizes']['thumbnail'] ?>" alt="<?php echo $image['alt']; ?>" />
			</a>
			
            
        <?php endforeach; ?>
    </div>
    </div>

</div>

<?php endif; 
$count++;

    endwhile;

else :

    // no rows found

endif;

?>

</div>

</div>




<?php get_footer(); ?>
<script src="<?php echo get_template_directory_uri(); ?>/js/gallery.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
jQuery(gallery.construct('hash_1|hash_2|hash_3|hash_4|hash_5|hash_6|hash_7|hash_8|hash_9|hash_10|hash_11'));
</script>
<script type="text/javascript">
  jQuery( function() {
    jQuery( "#tabs" ).tabs();
  } );
  
</script>