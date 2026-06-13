 <?php
 /**
  * 404 template
  *
  * @package Zhongyi_Theme
  */

 get_header(); ?>

 <section class="section-padding bg-white min-h-[60vh] flex items-center">
   <div class="container mx-auto max-w-6xl px-4 text-center">
     <div class="text-8xl font-bold text-primary/20 mb-6">404</div>
     <h1 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">Page Not Found</h1>
     <p class="text-gray-500 text-lg mb-8 max-w-md mx-auto">Sorry, the page you are looking for does not exist or has been moved.</p>
     <div class="flex flex-wrap justify-center gap-4">
       <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">Back to Homepage</a>
       <a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn-primary" style="background:#4B5563;">Browse Products</a>
     </div>
   </div>
 </section>

 <?php get_footer(); ?>
