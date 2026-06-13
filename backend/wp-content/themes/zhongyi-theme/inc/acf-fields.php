 <?php
 /**
  * ACF Field Group Definitions (PHP)
  *
  * These field groups are defined in PHP so they work without ACF Pro database sync.
  * If ACF Pro is installed and "Sync" is used, these will be overridden.
  *
  * @package Zhongyi_Theme
  */

 // Only proceed if ACF is active
 if ( ! function_exists( 'acf_add_local_field_group' ) ) {
   return;
 }

 // 1. Product Details field group
 acf_add_local_field_group( array(
   'key'      => 'group_product_details',
   'title'    => 'Product Details',
   'fields'   => array(
     array(
       'key'   => 'field_product_brand',
       'label' => 'Brand',
       'name'  => 'product_brand',
       'type'  => 'text',
       'wrapper' => array( 'width' => '50' ),
     ),
     array(
       'key'   => 'field_product_model',
       'label' => 'Model Number',
       'name'  => 'product_model',
       'type'  => 'text',
       'wrapper' => array( 'width' => '50' ),
     ),
     array(
       'key'   => 'field_product_origin',
       'label' => 'Place of Origin',
       'name'  => 'product_origin',
       'type'  => 'text',
       'wrapper' => array( 'width' => '50' ),
     ),
     array(
       'key'   => 'field_product_material',
       'label' => 'Material',
       'name'  => 'product_material',
       'type'  => 'text',
       'wrapper' => array( 'width' => '50' ),
     ),
     array(
       'key'   => 'field_product_certification',
       'label' => 'Certification',
       'name'  => 'product_certification',
       'type'  => 'text',
     ),
     array(
       'key'   => 'field_product_specs',
       'label' => 'Specifications',
       'name'  => 'product_specifications',
       'type'  => 'textarea',
       'rows'  => 5,
     ),
     array(
       'key'   => 'field_product_gallery',
       'label' => 'Product Gallery',
       'name'  => 'product_gallery',
       'type'  => 'gallery',
       'return_format' => 'array',
       'min'   => 0,
       'max'   => 10,
     ),
     array(
       'key'   => 'field_product_featured',
       'label' => 'Featured Product',
       'name'  => 'product_featured',
       'type'  => 'true_false',
       'message' => 'Show this product on the homepage featured section',
       'ui'    => 1,
     ),
   ),
   'location' => array(
     array(
       array(
         'param'    => 'post_type',
         'operator' => '==',
         'value'    => 'product',
       ),
     ),
   ),
   'position'       => 'normal',
   'style'          => 'default',
   'label_placement' => 'top',
   'instruction_placement' => 'label',
 ) );

 // 2. Homepage Slides field group (options page)
 if ( function_exists( 'acf_add_options_page' ) ) {
   acf_add_options_page( array(
     'page_title' => 'Theme Settings',
     'menu_title' => 'Theme Settings',
     'menu_slug'  => 'theme-settings',
     'capability' => 'manage_options',
     'redirect'   => false,
     'icon_url'   => 'dashicons-admin-customizer',
   ) );

   acf_add_options_sub_page( array(
     'page_title' => 'Homepage Slides',
     'menu_title' => 'Homepage Slides',
     'parent_slug' => 'theme-settings',
   ) );
 }

 acf_add_local_field_group( array(
   'key'      => 'group_home_slides',
   'title'    => 'Homepage Hero Slides',
   'fields'   => array(
     array(
       'key'          => 'field_hero_slides',
       'label'        => 'Slides',
       'name'         => 'hero_slides',
       'type'         => 'repeater',
       'layout'       => 'block',
       'button_label' => 'Add Slide',
       'sub_fields'   => array(
         array(
           'key'   => 'field_slide_image',
           'label' => 'Background Image',
           'name'  => 'slide_image',
           'type'  => 'image',
           'return_format' => 'url',
           'required' => 1,
         ),
         array(
           'key'   => 'field_slide_title',
           'label' => 'Title',
           'name'  => 'slide_title',
           'type'  => 'text',
           'required' => 1,
         ),
         array(
           'key'   => 'field_slide_subtitle',
           'label' => 'Subtitle',
           'name'  => 'slide_subtitle',
           'type'  => 'textarea',
           'rows'  => 2,
         ),
         array(
           'key'   => 'field_slide_btn_text',
           'label' => 'Button Text',
           'name'  => 'slide_btn_text',
           'type'  => 'text',
         ),
         array(
           'key'   => 'field_slide_btn_url',
           'label' => 'Button URL',
           'name'  => 'slide_btn_url',
           'type'  => 'url',
         ),
       ),
     ),
   ),
   'location' => array(
     array(
       array(
         'param'    => 'options_page',
         'operator' => '==',
         'value'    => 'acf-options-homepage-slides',
       ),
     ),
   ),
   'position' => 'normal',
   'style'    => 'default',
 ) );

 // 3. Company Info options
 acf_add_local_field_group( array(
   'key'      => 'group_company_info',
   'title'    => 'Company Information',
   'fields'   => array(
     array(
       'key'   => 'field_company_intro',
       'label' => 'Company Introduction (Homepage)',
       'name'  => 'company_intro',
       'type'  => 'textarea',
       'rows'  => 4,
     ),
     array(
       'key'   => 'field_company_mission',
       'label' => 'Mission',
       'name'  => 'company_mission',
       'type'  => 'textarea',
       'rows'  => 3,
     ),
     array(
       'key'   => 'field_company_vision',
       'label' => 'Vision',
       'name'  => 'company_vision',
       'type'  => 'textarea',
       'rows'  => 3,
     ),
     array(
       'key'   => 'field_company_values',
       'label' => 'Core Values',
       'name'  => 'company_values',
       'type'  => 'repeater',
       'layout' => 'table',
       'button_label' => 'Add Value',
       'sub_fields' => array(
         array(
           'key'   => 'field_value_title',
           'label' => 'Title',
           'name'  => 'title',
           'type'  => 'text',
         ),
         array(
           'key'   => 'field_value_desc',
           'label' => 'Description',
           'name'  => 'description',
           'type'  => 'textarea',
           'rows'  => 2,
         ),
         array(
           'key'   => 'field_value_icon',
           'label' => 'Icon (Lucide name)',
           'name'  => 'icon',
           'type'  => 'text',
         ),
       ),
     ),
     array(
       'key'   => 'field_company_stats',
       'label' => 'Company Stats (Homepage)',
       'name'  => 'company_stats',
       'type'  => 'repeater',
       'layout' => 'table',
       'button_label' => 'Add Stat',
       'sub_fields' => array(
         array(
           'key'   => 'field_stat_number',
           'label' => 'Number',
           'name'  => 'number',
           'type'  => 'text',
         ),
         array(
           'key'   => 'field_stat_label',
           'label' => 'Label',
           'name'  => 'label',
           'type'  => 'text',
         ),
       ),
     ),
   ),
   'location' => array(
     array(
       array(
         'param'    => 'options_page',
         'operator' => '==',
         'value'    => 'acf-options-theme-settings',
       ),
     ),
   ),
   'position' => 'normal',
   'style'    => 'default',
 ) );

 // 4. About Page content
 acf_add_local_field_group( array(
   'key'      => 'group_about_page',
   'title'    => 'About Page Content',
   'fields'   => array(
     array(
       'key'   => 'field_about_company_intro',
       'label' => 'Company Introduction',
       'name'  => 'about_intro',
       'type'  => 'wysiwyg',
       'media_upload' => 0,
     ),
     array(
       'key'   => 'field_about_timeline',
       'label' => 'Development Timeline',
       'name'  => 'about_timeline',
       'type'  => 'repeater',
       'layout' => 'block',
       'button_label' => 'Add Milestone',
       'sub_fields' => array(
         array(
           'key'   => 'field_timeline_year',
           'label' => 'Year',
           'name'  => 'year',
           'type'  => 'text',
           'wrapper' => array( 'width' => '30' ),
         ),
         array(
           'key'   => 'field_timeline_event',
           'label' => 'Event Description',
           'name'  => 'event',
           'type'  => 'textarea',
           'rows'  => 3,
         ),
       ),
     ),
     array(
       'key'   => 'field_about_honors',
       'label' => 'Certifications & Honors',
       'name'  => 'about_honors',
       'type'  => 'gallery',
       'return_format' => 'url',
       'instructions' => 'Upload certificates, patents, awards images',
     ),
   ),
   'location' => array(
     array(
       array(
         'param'    => 'page_template',
         'operator' => '==',
         'value'    => 'page-templates/about.php',
       ),
     ),
   ),
   'position' => 'normal',
   'style'    => 'default',
 ) );

 // 5. Contact Page content
 acf_add_local_field_group( array(
   'key'      => 'group_contact_page',
   'title'    => 'Contact Page Content',
   'fields'   => array(
     array(
       'key'   => 'field_contact_map_embed',
       'label' => 'Google Maps Embed URL',
       'name'  => 'contact_map_embed',
       'type'  => 'url',
       'instructions' => 'Paste the full embed URL from Google Maps (iframe src)',
     ),
     array(
       'key'   => 'field_contact_form_shortcode',
       'label' => 'Contact Form 7 Shortcode',
       'name'  => 'contact_form_shortcode',
       'type'  => 'text',
       'instructions' => 'e.g. [contact-form-7 id="123" title="Contact form"]',
     ),
     array(
       'key'   => 'field_contact_additional_info',
       'label' => 'Additional Information',
       'name'  => 'contact_additional_info',
       'type'  => 'wysiwyg',
       'media_upload' => 0,
     ),
   ),
   'location' => array(
     array(
       array(
         'param'    => 'page_template',
         'operator' => '==',
         'value'    => 'page-templates/contact.php',
       ),
     ),
   ),
   'position' => 'normal',
   'style'    => 'default',
 ) );

 // 6. About page hero image
 acf_add_local_field_group( array(
   'key'    => 'group_page_header',
   'title'  => 'Page Header',
   'fields' => array(
     array(
       'key'   => 'field_page_hero_image',
       'label' => 'Hero Background Image',
       'name'  => 'page_hero_image',
       'type'  => 'image',
       'return_format' => 'id',
     ),
   ),
   'location' => array(
     array(
       array(
         'param'    => 'page_template',
         'operator' => '==',
         'value'    => 'default',
       ),
     ),
   ),
   'position' => 'side',
   'style'    => 'default',
 ) );
