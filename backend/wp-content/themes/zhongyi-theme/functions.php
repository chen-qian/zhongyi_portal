 <?php
 /**
  * Zhongyi Theme Functions
  *
  * @package Zhongyi_Theme
  */

 // Theme setup
 require_once get_template_directory() . '/inc/theme-setup.php';

 // Custom post types and taxonomies
 require_once get_template_directory() . '/inc/custom-post-types.php';

 // ACF field definitions
 require_once get_template_directory() . '/inc/acf-fields.php';

 // Enqueue scripts and styles
 function zhongyi_enqueue_scripts() {
   $theme = wp_get_theme();
   $dist_dir = get_template_directory() . '/dist';
   $dist_uri = get_template_directory_uri() . '/dist';

   // Enqueue built CSS/JS from Vite manifest
   $manifest_path = $dist_dir . '/.vite/manifest.json';
   if ( file_exists( $manifest_path ) ) {
     $manifest = json_decode( file_get_contents( $manifest_path ), true );
     $entry_key = isset( $manifest['js/main.js'] ) ? 'js/main.js' : 'src/js/main.js';
     if ( isset( $manifest[ $entry_key ] ) ) {
       $entry = $manifest[ $entry_key ];
       $css_files = $entry['css'] ?? array();
       $js_file = $entry['file'] ?? '';

       foreach ( $css_files as $css_file ) {
         wp_enqueue_style( 'zhongyi-' . sanitize_title( $css_file ), $dist_uri . '/' . $css_file, array(), $theme->get( 'Version' ) );
       }

       if ( $js_file ) {
         wp_enqueue_script( 'zhongyi-main', $dist_uri . '/' . $js_file, array(), $theme->get( 'Version' ), true );
       }
     }
   }

   // Fallback: if manifest doesn't exist or no entry found, enqueue the main files directly
   if ( ! wp_script_is( 'zhongyi-main', 'enqueued' ) ) {
     $css_file = $dist_dir . '/main.css';
     $js_file = $dist_dir . '/main.js';

     if ( file_exists( $css_file ) ) {
       wp_enqueue_style( 'zhongyi-main', $dist_uri . '/main.css', array(), filemtime( $css_file ) );
     }
     if ( file_exists( $js_file ) ) {
       wp_enqueue_script( 'zhongyi-main', $dist_uri . '/main.js', array(), filemtime( $js_file ), true );
     }
   }

   // Google Fonts
   wp_enqueue_style( 'zhongyi-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null );

   // Comment reply script
   if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
     wp_enqueue_script( 'comment-reply' );
   }
 }
 add_action( 'wp_enqueue_scripts', 'zhongyi_enqueue_scripts' );

 // Admin styles
 function zhongyi_admin_styles() {
   echo '<style>
     #adminmenu .menu-icon-product div.wp-menu-image::before {
       content: "\\f174";
     }
   </style>';
 }
 add_action( 'admin_head', 'zhongyi_admin_styles' );

 // Customizer
 function zhongyi_customize_register( $wp_customize ) {
   $wp_customize->add_setting( 'zhongyi_contact_phone', array(
     'default'           => '+86-XXX-XXXXXXX',
     'sanitize_callback' => 'sanitize_text_field',
   ) );
   $wp_customize->add_setting( 'zhongyi_contact_email', array(
     'default'           => 'info@zhongyitrade.com',
     'sanitize_callback' => 'sanitize_email',
   ) );
   $wp_customize->add_setting( 'zhongyi_contact_address', array(
     'default'           => 'Room XXX, Building X, Zibo, Shandong, China',
     'sanitize_callback' => 'sanitize_textarea_field',
   ) );

   $wp_customize->add_section( 'zhongyi_contact', array(
     'title'    => __( 'Contact Info', 'zhongyi' ),
     'priority' => 130,
   ) );

   $wp_customize->add_control( 'zhongyi_contact_phone', array(
     'label'   => __( 'Phone Number', 'zhongyi' ),
     'section' => 'zhongyi_contact',
     'type'    => 'text',
   ) );
   $wp_customize->add_control( 'zhongyi_contact_email', array(
     'label'   => __( 'Email Address', 'zhongyi' ),
     'section' => 'zhongyi_contact',
     'type'    => 'email',
   ) );
   $wp_customize->add_control( 'zhongyi_contact_address', array(
     'label'   => __( 'Address', 'zhongyi' ),
     'section' => 'zhongyi_contact',
     'type'    => 'textarea',
   ) );
 }
 add_action( 'customize_register', 'zhongyi_customize_register' );

 // Fallback menu
 function zhongyi_primary_menu_fallback() {
   $pages = wp_list_pages( array(
     'title_li' => '',
     'echo'     => false,
     'depth'    => 2,
   ) );
   if ( $pages ) {
     echo '<ul class="flex items-center gap-1 list-none m-0 p-0">' . $pages . '</ul>';
   }
 }

 // Body class for page slug
 function zhongyi_body_class( $classes ) {
   if ( is_page() ) {
     global $post;
     $classes[] = 'page-' . $post->post_name;
   }
   return $classes;
 }
 add_filter( 'body_class', 'zhongyi_body_class' );

 // Excerpt length
 function zhongyi_excerpt_length( $length ) {
   return 30;
 }
 add_filter( 'excerpt_length', 'zhongyi_excerpt_length' );

 // Allow SVG upload
 function zhongyi_mime_types( $mimes ) {
   $mimes['svg'] = 'image/svg+xml';
   return $mimes;
 }
 add_filter( 'upload_mimes', 'zhongyi_mime_types' );

