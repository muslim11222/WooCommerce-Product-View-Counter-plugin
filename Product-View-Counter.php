<?php 

/**
 * Plugin Name:  Product View Counter
 * Description: a simple plugin to count product views
 * Version: 1.0.0
 * Author: muslim khan
 * Author URI:htttps//muslimkhan.com
 * License: GPL2 
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: product-view-counter
 * 
 */

if( !defined('ABSPATH') ) {
     exit; // Exit if accessed directly
}

if( ! class_exists( 'Product_views_count' ) ) {


     class Product_views_count {

          public function __construct() {
               add_action('wp', array( $this, 'count_product_views' ) );

               // add column in admin product list
               add_filter( 'manage_edit-product_columns', array( $this, 'add_view_count_column' ) );
               add_action( 'manage_product_posts_custom_column', array( $this, 'render_view_count_column' ), 10, 2 );

               //Make column sortable
               add_filter( 'manage_edit-product_sortable_columns', array( $this, 'sortable_view_count_column' ) );
               add_action( 'pre_get_posts', array( $this, 'order_by_view_count' ) );

               //Show view count below product title
               add_action( 'woocommerce_single_product_summary', array( $this, 'display_view_count' ), 6  );
          }

          //display_view_count
          public function display_view_count() {
               global $post;
               $views = get_post_meta( $post->ID, '_product_views', true );
               $views = $views ? $views : 0;
               echo '<p class="product-view-count" style="font-size:14px;color:#555;margin-bottom:10px;">Views: ' . esc_html( $views ) . '</p>';
          }


          //order_by_view_count
          public function order_by_view_count( $query ) {
            if ( ! is_admin() ) return;
            $orderby = $query->get( 'orderby' );
            if ( 'product_views' === $orderby ) {
                $query->set( 'meta_key', '_product_views' );
                $query->set( 'orderby', 'meta_value_num' );
            }
          }


          //sortable_view_count_column
          public function sortable_view_count_column() {
               $columns['product_views'] = 'product_views';
               return $columns;
          }


          //render_view_count_column
          public function render_view_count_column( $column, $post_id ) {

               if( $column == 'product_views') {
                    $views = get_post_meta( $post_id, '_product_views', true );
                    echo $views ? $views : '0';
               }
          }


          //add_view_count_column
          public function add_view_count_column() {
               $columns['product_views'] = 'Views';
               return $columns;
          }



          //count_product_views
          public function count_product_views() {
               if( is_singular( 'product' ) ) {
                    global $post;
                    $views = get_post_meta($post->ID, '_product_views', true);
                    $views = $views ? $views + 1 : 1;
                    update_post_meta( $post->ID, '_product_views', $views );
               }
          }
     }

     

}

new Product_views_count();

?>