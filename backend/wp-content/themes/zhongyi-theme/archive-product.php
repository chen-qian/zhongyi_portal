 <?php
 /**
  * Product archive template
  *
  * @package Zhongyi_Theme
  */

 get_header();

 $current_term = get_queried_object();
 $is_taxonomy = is_tax();
 ?>

 <section class="relative py-24 md:py-32 flex items-center" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 100%);">
   <div class="container mx-auto max-w-6xl px-4 relative z-10 text-center">
     <?php if ( $is_taxonomy && isset( $current_term->name ) ) : ?>
       <h1 class="text-4xl md:text-5xl font-bold text-white mb-4"><?php echo esc_html( $current_term->name ); ?></h1>
       <?php if ( ! empty( $current_term->description ) ) : ?>
         <p class="text-white/70 text-lg max-w-2xl mx-auto"><?php echo esc_html( $current_term->description ); ?></p>
       <?php endif; ?>
     <?php else : ?>
       <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Our Products</h1>
       <p class="text-white/70 text-lg max-w-2xl mx-auto">Explore our comprehensive range of products for global markets.</p>
     <?php endif; ?>
   </div>
 </section>

 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">

     <!-- Category Filter -->
     <?php
     $all_categories = get_terms( array(
       'taxonomy'   => 'product_category',
       'hide_empty' => false,
     ) );
     if ( ! empty( $all_categories ) && ! is_wp_error( $all_categories ) ) : ?>
       <div class="flex flex-wrap justify-center gap-3 mb-12">
         <a href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"
            class="px-5 py-2 rounded-full text-sm font-medium transition-colors no-underline <?php echo ! $is_taxonomy ? 'bg-primary text-white' : 'bg-neutral-100 text-gray-600 hover:bg-primary/10'; ?>">
           All Products
         </a>
         <?php foreach ( $all_categories as $cat ) :
           $cat_link = get_term_link( $cat );
           if ( is_string( $cat_link ) ) : ?>
             <a href="<?php echo esc_url( $cat_link ); ?>"
                class="px-5 py-2 rounded-full text-sm font-medium transition-colors no-underline <?php echo ( $is_taxonomy && $current_term->term_id === $cat->term_id ) ? 'bg-primary text-white' : 'bg-neutral-100 text-gray-600 hover:bg-primary/10'; ?>">
               <?php echo esc_html( $cat->name ); ?>
             </a>
           <?php endif; ?>
         <?php endforeach; ?>
       </div>
     <?php endif; ?>

     <!-- Products Grid -->
     <?php if ( have_posts() ) : ?>
       <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
         <?php while ( have_posts() ) : the_post(); ?>
           <a href="<?php the_permalink(); ?>" class="product-card bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100 no-underline block group">
             <?php if ( has_post_thumbnail() ) : ?>
               <?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
             <?php else : ?>
               <div class="w-full h-48 bg-neutral-100 flex items-center justify-center text-gray-400">Product Image</div>
             <?php endif; ?>
             <div class="p-4">
               <h3 class="font-semibold text-neutral-900 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
               <?php
               $brand = get_field( 'product_brand' );
               if ( $brand ) : ?>
                 <p class="text-sm text-gray-500 mt-1"><?php echo esc_html( $brand ); ?></p>
               <?php endif; ?>
               <?php
               $product_cats = get_the_terms( get_the_ID(), 'product_category' );
               if ( $product_cats && ! is_wp_error( $product_cats ) ) : ?>
                 <div class="flex flex-wrap gap-1.5 mt-3">
                   <?php foreach ( $product_cats as $pc ) : ?>
                     <span class="px-2 py-0.5 bg-primary/5 text-primary text-xs rounded-full"><?php echo esc_html( $pc->name ); ?></span>
                   <?php endforeach; ?>
                 </div>
               <?php endif; ?>
             </div>
           </a>
         <?php endwhile; ?>
       </div>

       <div class="mt-12">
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
         <p class="text-gray-400 text-lg mb-4">No products found in this category.</p>
         <a href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>" class="btn-primary">View All Products</a>
       </div>
     <?php endif; ?>
   </div>
 </section>

 <?php get_footer(); ?>
