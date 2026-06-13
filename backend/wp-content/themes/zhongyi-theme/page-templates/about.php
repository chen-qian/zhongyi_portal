 <?php
 /**
  * Template Name: About Page
  *
  * @package Zhongyi_Theme
  */

 get_header();

 $hero_image = get_field( 'page_hero_image' );
 $hero_url = $hero_image ? wp_get_attachment_image_url( $hero_image, 'full' ) : '';
 ?>

 <!-- Page Hero -->
 <section class="relative py-24 md:py-32 flex items-center" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 100%);">
   <?php if ( $hero_url ) : ?>
     <div class="absolute inset-0 opacity-20" style="background-image: url('<?php echo esc_url( $hero_url ); ?>'); background-size: cover; background-position: center;"></div>
   <?php endif; ?>
   <div class="container mx-auto max-w-6xl px-4 relative z-10 text-center">
     <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">About Us</h1>
     <p class="text-white/70 text-lg max-w-2xl mx-auto">Learn more about Zhongyi International Trade and our commitment to global commerce.</p>
   </div>
 </section>

 <!-- Company Introduction -->
 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="max-w-4xl mx-auto">
       <?php
       $about_intro = get_field( 'about_intro' );
       if ( $about_intro ) :
         echo '<div class="prose prose-lg max-w-none text-gray-600">' . wp_kses_post( $about_intro ) . '</div>';
       else : ?>
         <div class="text-center py-12 text-gray-400">
           <p>Company introduction content will appear here. Add it via the WordPress admin under Theme Settings.</p>
         </div>
       <?php endif; ?>
     </div>
   </div>
 </section>

 <!-- Mission & Vision -->
 <?php
 $mission = get_field( 'company_mission', 'option' );
 $vision = get_field( 'company_vision', 'option' );
 if ( $mission || $vision ) : ?>
 <section class="section-padding bg-neutral-50">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
       <?php if ( $mission ) : ?>
         <div class="bg-white p-8 rounded-lg shadow-sm">
           <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center mb-4">
             <i data-lucide="target" class="w-6 h-6 text-primary"></i>
           </div>
           <h3 class="text-2xl font-bold text-neutral-900 mb-4">Our Mission</h3>
           <p class="text-gray-600 leading-relaxed"><?php echo esc_html( $mission ); ?></p>
         </div>
       <?php endif; ?>
       <?php if ( $vision ) : ?>
         <div class="bg-white p-8 rounded-lg shadow-sm">
           <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center mb-4">
             <i data-lucide="eye" class="w-6 h-6 text-primary"></i>
           </div>
           <h3 class="text-2xl font-bold text-neutral-900 mb-4">Our Vision</h3>
           <p class="text-gray-600 leading-relaxed"><?php echo esc_html( $vision ); ?></p>
         </div>
       <?php endif; ?>
     </div>
   </div>
 </section>
 <?php endif; ?>

 <!-- Core Values -->
 <?php
 $values = get_field( 'company_values', 'option' );
 if ( $values ) : ?>
 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="text-center mb-12">
       <span class="text-primary font-semibold text-sm tracking-widest uppercase">Values</span>
       <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mt-3">Our Core Values</h2>
     </div>
     <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
       <?php foreach ( $values as $value ) : ?>
         <div class="text-center p-6">
           <?php if ( ! empty( $value['icon'] ) ) : ?>
             <div class="w-14 h-14 mx-auto rounded-xl bg-primary/10 flex items-center justify-center mb-4">
               <i data-lucide="<?php echo esc_attr( $value['icon'] ); ?>" class="w-7 h-7 text-primary"></i>
             </div>
           <?php endif; ?>
           <h3 class="text-xl font-bold text-neutral-900 mb-3"><?php echo esc_html( $value['title'] ); ?></h3>
           <p class="text-gray-500 text-sm leading-relaxed"><?php echo esc_html( $value['description'] ); ?></p>
         </div>
       <?php endforeach; ?>
     </div>
   </div>
 </section>
 <?php endif; ?>

 <!-- Development Timeline -->
 <?php
 $timeline = get_field( 'about_timeline' );
 if ( $timeline ) : ?>
 <section class="section-padding bg-neutral-50">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="text-center mb-12">
       <span class="text-primary font-semibold text-sm tracking-widest uppercase">History</span>
       <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mt-3">Our Journey</h2>
     </div>
     <div class="timeline-line max-w-3xl mx-auto">
       <?php foreach ( $timeline as $item ) : ?>
         <div class="relative pl-8 md:pl-0 md:flex md:items-start mb-10">
           <div class="hidden md:block md:w-1/2 md:text-right md:pr-8">
             <span class="text-2xl font-bold text-primary"><?php echo esc_html( $item['year'] ); ?></span>
           </div>
           <div class="hidden md:flex absolute left-1/2 top-1 w-4 h-4 bg-primary rounded-full transform -translate-x-1/2"></div>
           <div class="md:w-1/2 md:pl-8">
             <span class="md:hidden text-lg font-bold text-primary mb-1 block"><?php echo esc_html( $item['year'] ); ?></span>
             <div class="bg-white p-5 rounded-lg shadow-sm">
               <p class="text-gray-600 text-sm leading-relaxed"><?php echo esc_html( $item['event'] ); ?></p>
             </div>
           </div>
         </div>
       <?php endforeach; ?>
     </div>
   </div>
 </section>
 <?php endif; ?>

 <!-- Honors & Certifications -->
 <?php
 $honors = get_field( 'about_honors' );
 if ( $honors ) : ?>
 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="text-center mb-12">
       <span class="text-primary font-semibold text-sm tracking-widest uppercase">Certifications</span>
       <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mt-3">Honors & Certifications</h2>
     </div>
     <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
       <?php foreach ( $honors as $honor_url ) : ?>
         <div class="bg-neutral-50 p-4 rounded-lg flex items-center justify-center h-32">
           <img src="<?php echo esc_url( $honor_url ); ?>" alt="Certification" class="max-h-full max-w-full object-contain" />
         </div>
       <?php endforeach; ?>
     </div>
   </div>
 </section>
 <?php endif; ?>

 <?php get_footer(); ?>
