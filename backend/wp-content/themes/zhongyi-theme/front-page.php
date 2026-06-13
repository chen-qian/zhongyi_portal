 <?php
 /**
  * Front Page (Homepage)
  *
  * @package Zhongyi_Theme
  */

 get_header(); ?>

 <!-- Hero Section -->
 <section class="hero-section">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="max-w-3xl">
       <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight animate-fade-in-up">
         Connecting Chinese Manufacturing with Global Markets
       </h1>
       <p class="text-lg md:text-xl text-white/80 mb-10 max-w-2xl animate-fade-in-up animate-fade-in-up-1">
         Zhongyi International Trade — your trusted partner for import, export, and cross-border trade solutions.
       </p>
       <div class="flex flex-wrap gap-4 animate-fade-in-up animate-fade-in-up-2">
         <a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn-primary text-base">
           Explore Products
           <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
         </a>
         <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn-outline text-base">
           Contact Us
         </a>
       </div>
     </div>
   </div>
 </section>

 <!-- Company Introduction -->
 <?php
 $company_intro = get_field( 'company_intro', 'option' );
 if ( $company_intro ) : ?>
 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
       <div>
         <span class="text-primary font-semibold text-sm tracking-widest uppercase">About Us</span>
         <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mt-3 mb-6">Who We Are</h2>
         <p class="text-gray-600 leading-relaxed text-lg"><?php echo esc_html( $company_intro ); ?></p>
         <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn-primary mt-6 inline-flex">
           Learn More
           <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
         </a>
       </div>
       <div class="relative">
         <?php
         $about_image_id = get_field( 'page_hero_image', get_option( 'page_on_front' ) );
         if ( $about_image_id ) :
           echo wp_get_attachment_image( $about_image_id, 'large', false, array( 'class' => 'rounded-lg shadow-lg w-full' ) );
         else :
           echo '<div class="bg-neutral-100 rounded-lg h-80 flex items-center justify-center text-gray-400">Company Image</div>';
         endif;
         ?>
       </div>
     </div>
   </div>
 </section>
 <?php endif; ?>

 <!-- Company Stats -->
 <?php
 $stats = get_field( 'company_stats', 'option' );
 if ( $stats ) : ?>
 <section class="py-12 bg-primary">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
       <?php foreach ( $stats as $stat ) : ?>
         <div>
           <div class="stat-number text-white"><?php echo esc_html( $stat['number'] ); ?></div>
           <p class="text-white/70 text-sm mt-1"><?php echo esc_html( $stat['label'] ); ?></p>
         </div>
       <?php endforeach; ?>
     </div>
   </div>
 </section>
 <?php endif; ?>

 <!-- Featured Products -->
 <section class="section-padding bg-neutral-50">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="text-center mb-12">
       <span class="text-primary font-semibold text-sm tracking-widest uppercase">Our Products</span>
       <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mt-3">Featured Products</h2>
       <p class="text-gray-500 mt-3 max-w-xl mx-auto">High-quality products with global standards for international markets.</p>
     </div>

     <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
       <?php
       $featured_products = new WP_Query( array(
         'post_type'      => 'product',
         'posts_per_page' => 8,
         'meta_key'       => 'product_featured',
         'meta_value'     => '1',
       ) );
       if ( $featured_products->have_posts() ) :
         while ( $featured_products->have_posts() ) : $featured_products->the_post(); ?>
           <a href="<?php the_permalink(); ?>" class="product-card bg-white rounded-lg overflow-hidden shadow-sm no-underline block group">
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
             </div>
           </a>
         <?php endwhile;
         wp_reset_postdata();
       else : ?>
         <p class="col-span-full text-center text-gray-400 py-8">Products coming soon. Add featured products in the admin panel.</p>
       <?php endif; ?>
     </div>

     <div class="text-center mt-10">
       <a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn-primary">
         View All Products
         <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
       </a>
     </div>
   </div>
 </section>

 <!-- Core Advantages -->
 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="text-center mb-12">
       <span class="text-primary font-semibold text-sm tracking-widest uppercase">Why Choose Us</span>
       <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mt-3">Core Advantages</h2>
     </div>

     <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
       <?php
       $advantages = array(
         array(
           'icon' => 'globe',
           'title' => 'Global Network',
           'desc' => 'Established partnerships with suppliers and buyers across Asia, Europe, North America, and Africa.',
         ),
         array(
           'icon' => 'shield-check',
           'title' => 'Quality Assurance',
           'desc' => 'Rigorous quality control processes ensuring all products meet international standards and certifications.',
         ),
         array(
           'icon' => 'truck',
           'title' => 'Logistics Excellence',
           'desc' => 'Streamlined supply chain management with reliable shipping partners for timely worldwide delivery.',
         ),
         array(
           'icon' => 'handshake',
           'title' => 'Trusted Partnership',
           'desc' => 'Transparent communication, fair pricing, and long-term relationships built on mutual respect.',
         ),
         array(
           'icon' => 'badge-dollar-sign',
           'title' => 'Competitive Pricing',
           'desc' => 'Direct factory partnerships eliminate middlemen, offering the best value for your investment.',
         ),
         array(
           'icon' => 'users',
           'title' => 'Professional Team',
           'desc' => 'Experienced multilingual team with deep knowledge of international trade regulations and markets.',
         ),
       );
       foreach ( $advantages as $adv ) : ?>
         <div class="text-center p-8 rounded-lg hover:shadow-lg transition-shadow">
           <div class="w-14 h-14 mx-auto rounded-xl bg-primary/10 flex items-center justify-center mb-5">
             <i data-lucide="<?php echo esc_attr( $adv['icon'] ); ?>" class="w-7 h-7 text-primary"></i>
           </div>
           <h3 class="text-xl font-bold text-neutral-900 mb-3"><?php echo esc_html( $adv['title'] ); ?></h3>
           <p class="text-gray-500 text-sm leading-relaxed"><?php echo esc_html( $adv['desc'] ); ?></p>
         </div>
       <?php endforeach; ?>
     </div>
   </div>
 </section>

 <!-- Latest News -->
 <section class="section-padding bg-neutral-50">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
       <div>
         <span class="text-primary font-semibold text-sm tracking-widest uppercase">News</span>
         <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mt-3">Latest Updates</h2>
       </div>
       <a href="<?php echo esc_url( home_url( '/news' ) ); ?>" class="text-primary font-medium hover:text-primary-dark transition-colors mt-4 md:mt-0 inline-flex items-center gap-1">
         View All News
         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
       </a>
     </div>

     <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
       <?php
       $recent_posts = new WP_Query( array(
         'posts_per_page' => 3,
       ) );
       if ( $recent_posts->have_posts() ) :
         while ( $recent_posts->have_posts() ) : $recent_posts->the_post(); ?>
           <article class="bg-white rounded-lg overflow-hidden shadow-sm">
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
         <?php endwhile;
         wp_reset_postdata();
       else : ?>
         <p class="col-span-full text-center text-gray-400 py-12">No news articles yet.</p>
       <?php endif; ?>
     </div>
   </div>
 </section>

 <!-- CTA -->
 <section class="section-padding" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 50%, #003D99 100%);">
   <div class="container mx-auto max-w-6xl px-4 text-center">
     <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Start a Partnership?</h2>
     <p class="text-white/70 text-lg mb-8 max-w-xl mx-auto">Contact us today to discuss your sourcing needs and discover how we can add value to your business.</p>
     <div class="flex flex-wrap justify-center gap-4">
       <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn-primary bg-white text-primary hover:bg-neutral-100 text-base no-underline">Get In Touch</a>
       <a href="<?php echo esc_url( home_url( '/products' ) ); ?>" class="btn-outline text-base no-underline">Browse Products</a>
     </div>
   </div>
 </section>

 <?php get_footer(); ?>
