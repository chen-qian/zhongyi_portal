 <?php
 /**
  * Template Name: Contact Page
  *
  * @package Zhongyi_Theme
  */

 get_header();

 $map_embed = get_field( 'contact_map_embed' );
 $form_shortcode = get_field( 'contact_form_shortcode' );
 $additional_info = get_field( 'contact_additional_info' );
 ?>

 <!-- Page Hero -->
 <section class="relative py-24 md:py-32 flex items-center" style="background: linear-gradient(135deg, #003D99 0%, #0052CC 100%);">
   <div class="container mx-auto max-w-6xl px-4 relative z-10 text-center">
     <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Contact Us</h1>
     <p class="text-white/70 text-lg max-w-2xl mx-auto">We'd love to hear from you. Get in touch with our team.</p>
   </div>
 </section>

 <!-- Contact Section -->
 <section class="section-padding bg-white">
   <div class="container mx-auto max-w-6xl px-4">
     <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

       <!-- Contact Info -->
       <div class="lg:col-span-2">
         <h2 class="text-2xl font-bold text-neutral-900 mb-6">Get In Touch</h2>

         <div class="space-y-6">
           <div class="flex items-start gap-4">
             <div class="w-11 h-11 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
               <i data-lucide="map-pin" class="w-5 h-5 text-primary"></i>
             </div>
             <div>
               <h4 class="font-semibold text-neutral-900">Office Address</h4>
               <p class="text-gray-500 text-sm mt-1"><?php echo esc_html( get_theme_mod( 'zhongyi_contact_address', 'Room XXX, Building X, Zibo, Shandong, China' ) ); ?></p>
             </div>
           </div>

           <div class="flex items-start gap-4">
             <div class="w-11 h-11 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
               <i data-lucide="phone" class="w-5 h-5 text-primary"></i>
             </div>
             <div>
               <h4 class="font-semibold text-neutral-900">Phone</h4>
               <p class="text-gray-500 text-sm mt-1"><?php echo esc_html( get_theme_mod( 'zhongyi_contact_phone', '+86-XXX-XXXXXXX' ) ); ?></p>
             </div>
           </div>

           <div class="flex items-start gap-4">
             <div class="w-11 h-11 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
               <i data-lucide="mail" class="w-5 h-5 text-primary"></i>
             </div>
             <div>
               <h4 class="font-semibold text-neutral-900">Email</h4>
               <a href="mailto:<?php echo esc_attr( get_theme_mod( 'zhongyi_contact_email', 'info@zhongyitrade.com' ) ); ?>" class="text-primary hover:text-primary-dark text-sm mt-1 block no-underline">
                 <?php echo esc_html( get_theme_mod( 'zhongyi_contact_email', 'info@zhongyitrade.com' ) ); ?>
               </a>
             </div>
           </div>

           <div class="flex items-start gap-4">
             <div class="w-11 h-11 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
               <i data-lucide="clock" class="w-5 h-5 text-primary"></i>
             </div>
             <div>
               <h4 class="font-semibold text-neutral-900">Working Hours</h4>
               <p class="text-gray-500 text-sm mt-1">Monday - Friday: 8:30 AM - 5:30 PM (CST)</p>
             </div>
           </div>
         </div>

         <?php if ( $additional_info ) : ?>
           <div class="mt-8 p-6 bg-neutral-50 rounded-lg">
             <?php echo wp_kses_post( $additional_info ); ?>
           </div>
         <?php endif; ?>
       </div>

       <!-- Contact Form -->
       <div class="lg:col-span-3">
         <div class="bg-neutral-50 p-8 rounded-lg">
           <h3 class="text-xl font-bold text-neutral-900 mb-6">Send Us a Message</h3>

           <?php if ( $form_shortcode ) : ?>
             <?php echo do_shortcode( $form_shortcode ); ?>
           <?php else : ?>
             <form id="contact-form" class="space-y-5">
               <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                 <div class="form-group">
                   <label for="name" class="block text-sm font-medium text-neutral-900 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                   <input type="text" id="name" name="name" required class="form-input" placeholder="Your name" />
                   <p class="form-error hidden">Please enter your name.</p>
                 </div>
                 <div class="form-group">
                   <label for="email" class="block text-sm font-medium text-neutral-900 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                   <input type="email" id="email" name="email" required class="form-input" placeholder="your@email.com" />
                   <p class="form-error hidden">Please enter a valid email.</p>
                 </div>
               </div>
               <div class="form-group">
                 <label for="company" class="block text-sm font-medium text-neutral-900 mb-1.5">Company Name</label>
                 <input type="text" id="company" name="company" class="form-input" placeholder="Your company" />
               </div>
               <div class="form-group">
                 <label for="subject" class="block text-sm font-medium text-neutral-900 mb-1.5">Subject <span class="text-red-500">*</span></label>
                 <input type="text" id="subject" name="subject" required class="form-input" placeholder="How can we help?" />
                 <p class="form-error hidden">Please enter a subject.</p>
               </div>
               <div class="form-group">
                 <label for="message" class="block text-sm font-medium text-neutral-900 mb-1.5">Message <span class="text-red-500">*</span></label>
                 <textarea id="message" name="message" required rows="5" class="form-input" placeholder="Tell us about your requirements..."></textarea>
                 <p class="form-error hidden">Please enter a message.</p>
               </div>
               <button type="submit" class="btn-primary">
                 Send Message
                 <i data-lucide="send" class="w-4 h-4"></i>
               </button>
             </form>
           <?php endif; ?>
         </div>
       </div>

     </div>
   </div>
 </section>

 <!-- Map -->
 <?php if ( $map_embed ) : ?>
 <section class="w-full">
   <div class="aspect-ratio-[21/9] w-full">
     <iframe src="<?php echo esc_url( $map_embed ); ?>" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full"></iframe>
   </div>
 </section>
 <?php endif; ?>

 <?php get_footer(); ?>
