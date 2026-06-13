 <?php
 /**
  * Single product template
  *
  * @package Zhongyi_Theme
  */

 get_header();

 while ( have_posts() ) : the_post();
   $brand = get_field( 'product_brand' );
   $model = get_field( 'product_model' );
   $origin = get_field( 'product_origin' );
   $material = get_field( 'product_material' );
   $certification = get_field( 'product_certification' );
   $specs = get_field( 'product_specifications' );
   $gallery = get_field( 'product_gallery' );
   $categories = get_the_terms( get_the_ID(), 'product_category' );
 ?>

 <section class="relative py-24 md:py-32 flex items-center" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 100%);">
   <div class="container mx-auto max-w-6xl px-4 relative z-10 text-center">
     <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
       <div class="flex justify-center gap-2 mb-4">
         <?php foreach ( $categories as $cat ) : ?>
           <span class="inline-block px-3 py-1 bg-white/20 text-white text-sm rounded-full"><?php echo esc_html( $cat->name ); ?></span>
         <?php endforeach; ?>
       </div>
     <?php endif; ?>
     <h1 class="text-3xl md:text-5xl font-bold text-white"><?php the_title(); ?></h1>
   </div>
 </section>

 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

       <!-- Product Images -->
       <div>
         <div class="rounded-lg overflow-hidden bg-neutral-50 mb-4">
           <?php if ( has_post_thumbnail() ) : ?>
             <?php the_post_thumbnail( 'large', array( 'id' => 'product-main-image', 'class' => 'w-full h-auto' ) ); ?>
           <?php else : ?>
             <div class="h-80 flex items-center justify-center text-gray-400">Product Image</div>
           <?php endif; ?>
         </div>
         <?php if ( $gallery ) : ?>
           <div class="flex gap-3 overflow-x-auto pb-2">
             <?php foreach ( $gallery as $image ) : ?>
               <img src="<?php echo esc_url( $image['sizes']['thumbnail'] ?? $image['url'] ); ?>"
                    data-full="<?php echo esc_url( $image['url'] ); ?>"
                    alt="<?php echo esc_attr( $image['alt'] ); ?>"
                    class="product-gallery-thumb w-20 h-20 object-cover rounded-lg <?php echo $image === $gallery[0] ? 'active' : ''; ?>" />
             <?php endforeach; ?>
           </div>
         <?php endif; ?>
       </div>

       <!-- Product Details -->
       <div>
         <h2 class="text-2xl font-bold text-neutral-900 mb-6">Product Specifications</h2>
         <table class="w-full border-collapse">
           <tbody>
             <?php if ( $brand ) : ?>
               <tr class="border-b border-gray-100">
                 <td class="py-3 pr-4 text-sm font-medium text-gray-500 w-40">Brand</td>
                 <td class="py-3 text-sm text-neutral-900"><?php echo esc_html( $brand ); ?></td>
               </tr>
             <?php endif; ?>
             <?php if ( $model ) : ?>
               <tr class="border-b border-gray-100">
                 <td class="py-3 pr-4 text-sm font-medium text-gray-500 w-40">Model Number</td>
                 <td class="py-3 text-sm text-neutral-900"><?php echo esc_html( $model ); ?></td>
               </tr>
             <?php endif; ?>
             <?php if ( $origin ) : ?>
               <tr class="border-b border-gray-100">
                 <td class="py-3 pr-4 text-sm font-medium text-gray-500 w-40">Place of Origin</td>
                 <td class="py-3 text-sm text-neutral-900"><?php echo esc_html( $origin ); ?></td>
               </tr>
             <?php endif; ?>
             <?php if ( $material ) : ?>
               <tr class="border-b border-gray-100">
                 <td class="py-3 pr-4 text-sm font-medium text-gray-500 w-40">Material</td>
                 <td class="py-3 text-sm text-neutral-900"><?php echo esc_html( $material ); ?></td>
               </tr>
             <?php endif; ?>
             <?php if ( $certification ) : ?>
               <tr class="border-b border-gray-100">
                 <td class="py-3 pr-4 text-sm font-medium text-gray-500 w-40">Certification</td>
                 <td class="py-3 text-sm text-neutral-900"><?php echo esc_html( $certification ); ?></td>
               </tr>
             <?php endif; ?>
           </tbody>
         </table>

         <?php if ( $specs ) : ?>
           <div class="mt-8">
             <h3 class="text-lg font-bold text-neutral-900 mb-3">Detailed Specifications</h3>
             <pre class="text-sm text-gray-600 bg-neutral-50 p-4 rounded-lg whitespace-pre-wrap"><?php echo esc_html( $specs ); ?></pre>
           </div>
         <?php endif; ?>

         <div class="mt-8 flex flex-wrap gap-4">
           <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn-primary">
             Inquire About This Product
             <i data-lucide="send" class="w-4 h-4"></i>
           </a>
           <a href="javascript:window.print();" class="btn-primary" style="background:#4B5563;">
             <i data-lucide="printer" class="w-4 h-4"></i>
             Print Specs
           </a>
         </div>
       </div>
     </div>

     <!-- Product Description -->
     <?php if ( get_the_content() ) : ?>
       <div class="mt-16 border-t border-gray-100 pt-10">
         <h3 class="text-2xl font-bold text-neutral-900 mb-6">Product Description</h3>
         <div class="prose prose-lg max-w-none text-gray-600"><?php the_content(); ?></div>
       </div>
     <?php endif; ?>
   </div>
 </section>

 <?php endwhile; wp_reset_postdata(); ?>

 <?php get_footer(); ?>
