<?php
/**
 * Template Name: Mail Signature
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
get_header();
?>
<style type="text/css">
	body
	{
		padding-top: 0px
	}
	.navbar-fixed
	{
		display: none;
	}
	.btn-mwc
	{
		color: #fff;
		padding: 10px 20px;
		font-size: 20px;
		text-align: center;
		background: #007CC3;
		border-radius: 5px;
		margin-top: 10px;
	}
	.btn-mwc:hover
	{
		color:#fff;
		text-decoration:none;
	}
	html
	{
		margin-top: 0px!important;
	}
</style>

<div class="container-fluid text-center jumbotron">

<?php

the_content();
/*the_post_thumbnail();
echo get_the_ID();*/
//$post_id="1433";
//$url = wp_get_attachment_url( get_post_thumbnail_id($post_id) );

//echo $url;
 ?>
</div>


