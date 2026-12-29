<?php
/**
 * The template part for displaying a message that posts cannot be found
 *
 * @package WordPress
 * @subpackage KocharTech
 * @since KocharTech 1.0
 */
?>
<style type="text/css">
	#search-2
	{
		display: none;
	}
</style>
<div class="col-md-8">
<section class="no-results not-found">
	<!-- <header class="page-header">
		<h1 class="page-title"><?php// _e( 'Nothing Found', 'kochartech' ); ?></h1>
	</header> --><!-- .page-header -->

	<div class="page-content">
		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>

			<p><?php printf( __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'kochartech' ), esc_url( admin_url( 'post-new.php' ) ) ); ?></p>

		<?php elseif ( is_search() ) : ?>

			<p><?php _e( 'Sorry, but nothing matched your search terms. Please try again with some similar keywords i.e. <b>IoT, Knowledge Management, Customer Experience.</b>', 'kochartech' ); ?></p>
			<?php get_search_form(); ?>

		<?php else : ?>

			<p><?php _e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'kochartech' ); ?></p>
			<?php get_search_form(); ?>

		<?php endif; ?>
	</div><!-- .page-content -->
</section><!-- .no-results -->
</div>
