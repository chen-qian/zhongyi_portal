 <?php
 /**
  * Search results template
  *
  * @package Zhongyi_Theme
  */

 get_header();

 $search_query = get_search_query();
 ?>

 <section class="relative py-24 md:py-32 flex items-center" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 100%);">
   <div class="container mx-auto max-w-6xl px-4 relative z-10 text-center">
     <h1 class="text-3xl md:text-4xl font-bold text-white mb-4">Search Results</h1>
     <?php if ( $search_query ) : ?>
       <p class="text-white/70 text-lg">
         Results for: <span class="text-white font-semibold">"<?php echo esc_html( $search_query ); ?>"</span>
       </p>
     <?php endif; ?>
   </div>
 </section>

 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-4xl px-4">
     <?php if ( have_posts() && $search_query ) : ?>
       <div class="space-y-8">
         <?php while ( have_posts() ) : the_post(); ?>
           <article class="border-b border-gray-100 pb-6">
             <h2 class="text-xl font-bold mb-2">
               <a href="<?php the_permalink(); ?>" class="text-neutral-900 hover:text-primary transition-colors no-underline"><?php the_title(); ?></a>
             </h2>
             <div class="text-sm text-gray-500 mb-3">
               <span><?php echo get_post_type_object( get_post_type() )->labels->singular_name ?? get_post_type(); ?></span>
               <span class="mx-2">|</span>
               <span><?php echo get_the_date(); ?></span>
             </div>
             <p class="text-gray-600"><?php echo wp_trim_words( get_the_excerpt(), 30 ); ?></p>
             <a href="<?php the_permalink(); ?>" class="text-primary text-sm font-medium hover:text-primary-dark transition-colors no-underline inline-flex items-center gap-1 mt-2">
               Read More
               <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
             </a>
           </article>
         <?php endwhile; ?>
       </div>

       <div class="mt-10">
         <?php
         the_posts_pagination( array(
           'mid_size'  => 2,
           'prev_text' => '&laquo; Previous',
           'next_text' => 'Next &raquo;',
         ) );
         ?>
       </div>
     <?php else : ?>
       <div class="text-center py-16">
         <div class="w-16 h-16 mx-auto rounded-full bg-neutral-100 flex items-center justify-center mb-6">
           <i data-lucide="search-x" class="w-8 h-8 text-gray-400"></i>
         </div>
         <h2 class="text-2xl font-bold text-neutral-900 mb-3">No Results Found</h2>
         <p class="text-gray-500 mb-8 max-w-md mx-auto">We couldn't find any results matching your search. Try adjusting your keywords.</p>
         <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">Back to Homepage</a>
       </div>
     <?php endif; ?>
   </div>
 </section>

 <?php get_footer(); ?>
