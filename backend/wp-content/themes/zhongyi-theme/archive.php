 <?php
 /**
  * Archive template (news & posts)
  *
  * @package Zhongyi_Theme
  */

 get_header();

 $post_type = get_post_type();
 if ( $post_type === 'post' ) {
   $title = 'News & Updates';
   $subtitle = 'Stay informed with the latest company news, industry insights, and trade show information.';
 } else {
   $title = get_the_archive_title();
   $subtitle = get_the_archive_description();
 }
 ?>

 <section class="relative py-24 md:py-32 flex items-center" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 100%);">
   <div class="container mx-auto max-w-6xl px-4 relative z-10 text-center">
     <h1 class="text-4xl md:text-5xl font-bold text-white mb-4"><?php echo esc_html( $title ); ?></h1>
     <?php if ( $subtitle ) : ?>
       <p class="text-white/70 text-lg max-w-2xl mx-auto"><?php echo esc_html( $subtitle ); ?></p>
     <?php endif; ?>
   </div>
 </section>

 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <?php if ( have_posts() ) : ?>
       <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
         <?php while ( have_posts() ) : the_post(); ?>
           <article class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
             <?php if ( has_post_thumbnail() ) : ?>
               <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-48 object-cover' ) ); ?></a>
             <?php endif; ?>
             <div class="p-6">
               <time class="text-sm text-gray-400"><?php echo get_the_date( 'M d, Y' ); ?></time>
               <h3 class="text-lg font-bold mt-2 mb-3">
                 <a href="<?php the_permalink(); ?>" class="text-neutral-900 hover:text-primary transition-colors no-underline"><?php the_title(); ?></a>
               </h3>
               <p class="text-gray-500 text-sm leading-relaxed"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
               <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 text-primary font-medium text-sm mt-4 hover:text-primary-dark transition-colors no-underline">
                 Read More
                 <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
               </a>
             </div>
           </article>
         <?php endwhile; ?>
       </div>

       <div class="mt-12">
         <?php
         the_posts_pagination( array(
           'mid_size'  => 2,
           'prev_text' => '&laquo; Previous',
           'next_text' => 'Next &raquo;',
           'class'     => 'flex justify-center gap-2',
         ) );
         ?>
       </div>
     <?php else : ?>
       <div class="text-center py-16">
         <p class="text-gray-400 text-lg"><?php esc_html_e( 'No content found.', 'zhongyi' ); ?></p>
       </div>
     <?php endif; ?>
   </div>
 </section>

 <?php get_footer(); ?>
