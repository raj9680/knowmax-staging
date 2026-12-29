<?php
/**
 * Template Name: CS PDF
 *
 * @package WordPress
 * @subpackage KocharTech
 * @since KocharTech 1.0
 */

get_header(); ?>

<style>
iframe body
{
  background:#fff;
}
.accelerate_cta
{
  display:none;
}
.pdfemb-viewer
{
  width:100%!important
}
.cs_pdf
{
  padding-left:87px;
  padding-right:87px;
  margin:auto;
  width:100%;
  max-width:1920px;
  height:550px
}
.cs_pdf>div
{
  height:500px
}
.cs_pdf iframe
{
height:100%;
width:100%;border: 1px solid #eee;

}
.cs_pdf a
{
  display:none
}
@media screen and (max-width:1200px)
{
  .cs_pdf
{
  padding-left:15px;
  padding-right:15px;
}
}
</style>


<section class="cs_pdf">
<?php the_content(); ?>
</section>
<?php get_footer();?>