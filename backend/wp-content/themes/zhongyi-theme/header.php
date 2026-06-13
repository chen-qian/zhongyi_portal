 <!DOCTYPE html>
 <html <?php language_attributes(); ?>>
 <head>
   <meta charset="<?php bloginfo( 'charset' ); ?>" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <?php wp_head(); ?>
 </head>
 <body <?php body_class( 'antialiased' ); ?>>
 <?php wp_body_open(); ?>

 <div id="page" class="site min-h-screen flex flex-col">

   <!-- Site Header -->
   <header id="site-header" class="site-header fixed top-0 left-0 w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-sm">
     <div class="container mx-auto max-w-6xl px-4">
       <div class="flex items-center justify-between h-16 md:h-20">
         <!-- Logo -->
         <div class="site-branding flex-shrink-0">
           <?php if ( has_custom_logo() ) : ?>
             <?php the_custom_logo(); ?>
           <?php else : ?>
             <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xl font-bold text-primary no-underline" rel="home">
               ZHONGYI <span class="text-neutral-900 font-light">TRADE</span>
             </a>
           <?php endif; ?>
         </div>

         <!-- Navigation -->
         <nav class="hidden md:flex items-center gap-1" id="nav-menu">
           <?php
           wp_nav_menu( array(
             'theme_location' => 'primary',
             'container'      => false,
             'menu_class'     => 'flex items-center gap-1 list-none m-0 p-0',
             'fallback_cb'    => 'zhongyi_primary_menu_fallback',
             'depth'          => 2,
           ) );
           ?>
           <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn-primary text-sm ml-4 no-underline">
             Get In Touch
           </a>
         </nav>

         <!-- Mobile Menu Toggle -->
         <button id="nav-toggle" class="md:hidden p-2 text-neutral-900 hover:text-primary" aria-label="Toggle navigation menu">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
         </button>
       </div>

       <!-- Mobile Menu -->
       <div id="mobile-menu" class="hidden md:hidden pb-4">
         <?php
         wp_nav_menu( array(
           'theme_location' => 'primary',
           'container'      => false,
           'menu_class'     => 'flex flex-col gap-2 list-none m-0 p-0',
           'fallback_cb'    => 'zhongyi_primary_menu_fallback',
           'depth'          => 1,
         ) );
         ?>
         <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn-primary text-center text-sm mt-3 no-underline block">
           Get In Touch
         </a>
       </div>
     </div>
   </header>

   <div id="content" class="site-content flex-grow pt-16 md:pt-20">
