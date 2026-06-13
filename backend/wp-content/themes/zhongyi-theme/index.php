 <?php
 /**
  * The main template file
  *
  * @package Zhongyi_Theme
  */

 get_header();
 ?>

 <main class="site-main section-padding">
   <div class="container mx-auto max-w-6xl px-4">
     <?php
     if ( have_posts() ) :
       while ( have_posts() ) :
         the_post();
         ?>
         <article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-12' ); ?>>
           <h2 class="text-2xl font-bold mb-2">
             <a href="<?php the_permalink(); ?>" class="text-neutral-900 hover:text-primary transition-colors">
               <?php the_title(); ?>
             </a>
           </h2>
           <div class="text-sm text-gray-500 mb-4">
             <span><?php echo get_the_date(); ?></span>
             <span class="mx-2">|</span>
             <span><?php the_category( ', ' ); ?></span>
           </div>
           <div class="text-gray-600 leading-relaxed">
             <?php the_excerpt(); ?>
           </div>
           <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 text-primary font-medium hover:text-primary-dark transition-colors mt-3">
             Read More
             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
           </a>
         </article>
         <?php
       endwhile;

       the_posts_pagination( array(
         'mid_size' => 2,
         'prev_text' => '&laquo; Previous',
         'next_text' => 'Next &raquo;',
       ) );

     else :
       ?>
       <p class="text-gray-500 text-center py-12"><?php esc_html_e( 'No content found.', 'zhongyi' ); ?></p>
     <?php endif; ?>
   </div>
 </main>

 <?php get_footer(); ?>
