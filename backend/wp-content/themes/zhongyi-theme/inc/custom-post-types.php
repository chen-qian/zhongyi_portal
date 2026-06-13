 <?php
 /**
  * Custom Post Types and Taxonomies
  *
  * @package Zhongyi_Theme
  */

 // Register Product post type
 function zhongyi_register_product_cpt() {
   $labels = array(
     'name'                  => __( 'Products', 'zhongyi' ),
     'singular_name'         => __( 'Product', 'zhongyi' ),
     'add_new'               => __( 'Add New Product', 'zhongyi' ),
     'add_new_item'          => __( 'Add New Product', 'zhongyi' ),
     'edit_item'             => __( 'Edit Product', 'zhongyi' ),
     'new_item'              => __( 'New Product', 'zhongyi' ),
     'view_item'             => __( 'View Product', 'zhongyi' ),
     'search_items'          => __( 'Search Products', 'zhongyi' ),
     'not_found'             => __( 'No products found', 'zhongyi' ),
     'not_found_in_trash'    => __( 'No products found in Trash', 'zhongyi' ),
     'all_items'             => __( 'All Products', 'zhongyi' ),
     'menu_name'             => __( 'Products', 'zhongyi' ),
     'name_admin_bar'        => __( 'Product', 'zhongyi' ),
     'archives'              => __( 'Product Archives', 'zhongyi' ),
     'attributes'            => __( 'Product Attributes', 'zhongyi' ),
     'insert_into_item'      => __( 'Insert into product', 'zhongyi' ),
     'uploaded_to_this_item' => __( 'Uploaded to this product', 'zhongyi' ),
     'featured_image'        => __( 'Product Image', 'zhongyi' ),
     'set_featured_image'    => __( 'Set product image', 'zhongyi' ),
     'remove_featured_image' => __( 'Remove product image', 'zhongyi' ),
     'use_featured_image'    => __( 'Use as product image', 'zhongyi' ),
   );

   $args = array(
     'labels'              => $labels,
     'public'              => true,
     'publicly_queryable'  => true,
     'show_ui'             => true,
     'show_in_menu'        => true,
     'menu_position'       => 20,
     'menu_icon'           => 'dashicons-products',
     'capability_type'     => 'post',
     'hierarchical'        => false,
     'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes' ),
     'has_archive'         => true,
     'rewrite'             => array( 'slug' => 'products', 'with_front' => true ),
     'show_in_rest'        => true,
     'rest_base'           => 'products',
     'taxonomies'          => array( 'product_category' ),
   );

   register_post_type( 'product', $args );
 }
 add_action( 'init', 'zhongyi_register_product_cpt' );

 // Register Product Category taxonomy
 function zhongyi_register_product_taxonomy() {
   $labels = array(
     'name'              => __( 'Product Categories', 'zhongyi' ),
     'singular_name'     => __( 'Product Category', 'zhongyi' ),
     'search_items'      => __( 'Search Categories', 'zhongyi' ),
     'all_items'         => __( 'All Categories', 'zhongyi' ),
     'parent_item'       => __( 'Parent Category', 'zhongyi' ),
     'parent_item_colon' => __( 'Parent Category:', 'zhongyi' ),
     'edit_item'         => __( 'Edit Category', 'zhongyi' ),
     'update_item'       => __( 'Update Category', 'zhongyi' ),
     'add_new_item'      => __( 'Add New Category', 'zhongyi' ),
     'new_item_name'     => __( 'New Category Name', 'zhongyi' ),
     'menu_name'         => __( 'Categories', 'zhongyi' ),
   );

   $args = array(
     'labels'            => $labels,
     'hierarchical'      => true,
     'public'            => true,
     'show_ui'           => true,
     'show_admin_column' => true,
     'query_var'         => true,
     'rewrite'           => array( 'slug' => 'product-category', 'with_front' => true ),
     'show_in_rest'      => true,
     'rest_base'         => 'product-categories',
   );

   register_taxonomy( 'product_category', 'product', $args );
 }
 add_action( 'init', 'zhongyi_register_product_taxonomy' );

 // Flush rewrite rules on theme activation
 function zhongyi_flush_rewrites() {
   zhongyi_register_product_cpt();
   zhongyi_register_product_taxonomy();
   flush_rewrite_rules();
 }
 add_action( 'after_switch_theme', 'zhongyi_flush_rewrites' );
