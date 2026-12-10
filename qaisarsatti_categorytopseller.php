<?php
/**
 * Plugin Name: Qaisar Satti Category Top Seller
 * Plugin URI: https://store.qaisarsatti.com
 * Description: Get the top seller product collection by category.
 * Version: 1.0.1
 * Text Domain: Qaisar Satti Store
 * Author: Qaisar Satti
 * Author URI: https://store.qaisarsatti.com
 */
 if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins'))) ) {
	function qaisarsatti_categorytopseller_admin_notice() {
		$covid19_allowed_tags = array(
			'a' => array(
				'class' => array(),
				'href'  => array(),
				'rel'   => array(),
				'title' => array(),
			),
			'b' => array(),
			'div' => array(
				'class' => array(),
				'title' => array(),
				'style' => array(),
			),
			'p' => array(
				'class' => array(),
			),
			'strong' => array(),
		);
		// Deactivate the plugin
		deactivate_plugins(__FILE__);
		$covid19_woo_check = '<div id="message" class="error">
			<p><strong>Topseller plugin is inactive.</strong> The <a href="http://wordpress.org/extend/plugins/woocommerce/">WooCommerce plugin</a> must be active for this plugin to work. Please install &amp; activate WooCommerce »</p></div>';
		echo wp_kses( __( $covid19_woo_check, 'qaisarsatti-categorytopseller' ), $covid19_allowed_tags);
	}
	add_action('admin_notices', 'qaisarsatti_categorytopseller_admin_notice');
}
 
 
add_action( 'woocommerce_before_shop_loop', 'qaisarsatti_woocommerce_before_shop_loop', 10, 2 ); 

function qaisarsatti_woocommerce_before_shop_loop($atts){	

if( !is_product_category() ) {
 return;
}

$category = get_queried_object();
	$queryargs = array(
	    'post_type' => 'product',
	    'meta_key' => 'total_sales',
	    'orderby' => 'meta_value_num',
	    'order' => 'DESC',
	    'post_status' => 'publish',
	    'posts_per_page' => 8,
	    'tax_query'             => array(
        array(
            'taxonomy'      => 'product_cat',
            'field' => 'term_id', //This is optional, as it defaults to 'term_id'
            'terms'         => $category->term_id,
            'operator'      => 'IN' // Possible values are 'IN', 'NOT IN', 'AND'.
        )
    ),
	);

	$query = new WP_Query( $queryargs );

	?>
		<div class="woocommerce">
				<h3><?php echo esc_html( __( 'Top Seller', 'qaisarsatti_categorytopseller' ) ); ?></h3>

			<ul class="products columns-<?php echo esc_attr( wc_get_loop_prop( 'columns' ) ); ?>">
				<?php
					while ( $query->have_posts() ) {

				    	$query->the_post(); 


				    	$totalSales =   get_metadata( 'post', $query->post->ID, 'total_sales', true );

				    	if($totalSales){
				   			if($totalSales[0] > 0) {

								wc_get_template_part( 'content', 'product' );

							}

						}

					}
					wp_reset_postdata();
				?>
			</ul>
		</div>
	<?php
}
 function qaisarsatti_categorytopseller($atts){	
 	$catas = '';
 	ob_start();
 	if($atts){
	 	if($catas = ($atts['cata'] ?? ''))
		{

			$catas = explode(',', $catas);

		}
	}
	if($catas) {
		foreach ($catas as $key => $category) {
			if($category){
		
				$queryargs = array(
				    'post_type' => 'product',
				    'meta_key' => 'total_sales',
				    'orderby' => 'meta_value_num',
				    'order' => 'DESC',
				    'post_status' => 'publish',
				    'posts_per_page' => 8,
				    'tax_query'             => array(
				        array(
				            'taxonomy'      => 'product_cat',
				            'field' => 'term_id', //This is optional, as it defaults to 'term_id'
				            'terms'         => $category,
				            'operator'      => 'IN' // Possible values are 'IN', 'NOT IN', 'AND'.
				        )
				    ),
				);

				$query = new WP_Query( $queryargs );
				$id = $category;
				$term = get_term_by( 'id', $id, 'product_cat' ) ;
				if($term) {
				?>
					<div class="woocommerce">
						<h4><?php echo esc_html( __( $term->name.' Top Seller', 'qaisarsatti_categorytopseller' ) ); ?></h4>
						<ul class="products columns-<?php echo esc_attr( wc_get_loop_prop( 'columns' ) ); ?>">
							<?php
								while ( $query->have_posts() ) {

							    	$query->the_post(); 

							    	$totalSales =   get_metadata( 'post', $query->post->ID, 'total_sales', true );

							    	if($totalSales){

							   			if($totalSales[0] > 0) {

											wc_get_template_part( 'content', 'product' );

										}

									}

								}
								wp_reset_postdata();
							?>
						</ul>
					</div>
				<?php }
			}
		}	
	}
	return ob_get_clean();
}

add_shortcode('qaisarsatti-categorytopseller', 'qaisarsatti_categorytopseller');

// Compatible with WooCommerce order storage (HPOS) and the cart and checkout blocks.
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );
