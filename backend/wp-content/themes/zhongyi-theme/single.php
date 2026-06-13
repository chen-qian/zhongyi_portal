 <?php
 /**
  * Single post template
  *
  * @package Zhongyi_Theme
  */

 get_header(); ?>

 <section class="relative py-24 md:py-32 flex items-center" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 100%);">
   <div class="container mx-auto max-w-6xl px-4 relative z-10 text-center">
     <span class="text-white/60 text-sm"><?php echo get_the_date( 'F d, Y' ); ?></span>
     <h1 class="text-3xl md:text-5xl font-bold text-white mt-3 mb-4 max-w-4xl mx-auto"><?php the_title(); ?></h1>
     <div class="text-white/60 text-sm">
       <?php the_category( ' &middot; ' ); ?>
     </div>
   </div>
 </section>

 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-4xl px-4">
     <article>
       <?php if ( has_post_thumbnail() ) : ?>
         <div class="mb-8 rounded-lg overflow-hidden">
           <?php the_post_thumbnail( 'large', array( 'class' => 'w-full' ) ); ?>
         </div>
       <?php endif; ?>

       <div class="prose prose-lg max-w-none text-gray-600">
         <?php the_content(); ?>
       </div>

       <?php
       wp_link_pages( array(
         'before' => '<div class="page-links mt-8 text-center">' . esc_html__( 'Pages:', 'zhongyi' ),
         'after'  => '</div>',
       ) );
       ?>
     </article>

     <div class="border-t border-gray-100 mt-12 pt-8">
       <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
         <div class="flex items-center gap-4">
           <span class="text-sm text-gray-500">Posted in:</span>
           <span class="text-sm"><?php the_category( ', ' ); ?></span>
         </div>
         <a href="<?php echo esc_url( home_url( '/news' ) ); ?>" class="text-primary font-medium hover:text-primary-dark transition-colors inline-flex items-center gap-1 no-underline">
           <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
           Back to News
         </a>
       </div>
     </div>

     <?php
     if ( comments_open() || get_comments_number() ) :
       comments_template();
     endif;
     ?>
   </div>
 </section>

 <?php get_footer(); ?>
