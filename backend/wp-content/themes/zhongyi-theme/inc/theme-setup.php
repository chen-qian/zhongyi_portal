 <?php
 /**
  * Theme setup and initialization
  *
  * @package Zhongyi_Theme
  */

 function zhongyi_theme_setup() {
   // Add theme support
   add_theme_support( 'title-tag' );
   add_theme_support( 'post-thumbnails' );
   add_theme_support( 'custom-logo', array(
     'height'      => 60,
     'width'       => 200,
     'flex-height' => true,
     'flex-width'  => true,
   ) );
   add_theme_support( 'html5', array(
     'search-form',
     'comment-form',
     'comment-list',
     'gallery',
     'caption',
     'style',
     'script',
   ) );
   add_theme_support( 'responsive-embeds' );
   add_theme_support( 'align-wide' );
   add_theme_support( 'customize-selective-refresh-widgets' );

   // Register navigation menus
   register_nav_menus( array(
     'primary' => __( 'Primary Menu', 'zhongyi' ),
     'footer'  => __( 'Footer Menu', 'zhongyi' ),
   ) );

   // Set content width
   if ( ! isset( $content_width ) ) {
     $content_width = 1200;
   }

   // Load theme text domain
   load_theme_textdomain( 'zhongyi', get_template_directory() . '/languages' );
 }
 add_action( 'after_setup_theme', 'zhongyi_theme_setup' );

 // Register widget areas
 function zhongyi_widgets_init() {
   register_sidebar( array(
     'name'          => __( 'Blog Sidebar', 'zhongyi' ),
     'id'            => 'sidebar-1',
     'description'   => __( 'Add widgets here.', 'zhongyi' ),
     'before_widget' => '<section id="%1$s" class="widget mb-8 %2$s">',
     'after_widget'  => '</section>',
     'before_title'  => '<h3 class="widget-title text-lg font-bold mb-4 text-neutral-900">',
     'after_title'   => '</h3>',
   ) );
 }
 add_action( 'widgets_init', 'zhongyi_widgets_init' );
