<?php

// updater for WordPress.com themes
if ( is_admin() )
	include dirname( __FILE__ ) . '/inc/updater.php';

/**
 * Enqueue theme styles.
 */
function hexakarbon_enqueue_styles() {
	wp_enqueue_style(
		'hexakarbon-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'hexakarbon_enqueue_styles' );

/**
 * Register a Customer post type for captured emails.
 */
function hexakarbon_register_customer_post_type() {
	register_post_type(
		'hk_customer',
		array(
			'labels'          => array(
				'name'          => __( 'Customers', 'hexakarbon' ),
				'singular_name' => __( 'Customer', 'hexakarbon' ),
				'add_new_item'  => __( 'Add Customer', 'hexakarbon' ),
				'edit_item'     => __( 'Edit Customer', 'hexakarbon' ),
				'all_items'     => __( 'Customers', 'hexakarbon' ),
				'menu_name'     => __( 'Customers', 'hexakarbon' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 25,
			'menu_icon'       => 'dashicons-groups',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'hexakarbon_register_customer_post_type' );

/**
 * Render email signup form shortcode.
 *
 * @return string
 */
function hexakarbon_email_signup_shortcode() {
	$status = isset( $_GET['email_status'] ) ? sanitize_key( wp_unslash( $_GET['email_status'] ) ) : '';

	ob_start();
	?>
	<div class="hexakarbon-email-signup">
		<p class="hexakarbon-email-label"><?php echo esc_html__( 'For more information', 'hexakarbon' ); ?></p>
		<form class="hexakarbon-email-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="hexakarbon_capture_email" />
			<?php wp_nonce_field( 'hexakarbon_capture_email', 'hexakarbon_email_nonce' ); ?>
			<input type="email" name="hexakarbon_email" placeholder="<?php echo esc_attr__( 'Enter email', 'hexakarbon' ); ?>" required />
			<button type="submit"><?php echo esc_html__( 'Submit', 'hexakarbon' ); ?></button>
		</form>
		<?php if ( 'success' === $status ) : ?>
			<p class="hexakarbon-email-message is-success"><?php echo esc_html__( 'Thanks, your email was saved.', 'hexakarbon' ); ?></p>
		<?php elseif ( 'exists' === $status ) : ?>
			<p class="hexakarbon-email-message is-info"><?php echo esc_html__( 'This email is already on the customer list.', 'hexakarbon' ); ?></p>
		<?php elseif ( ! empty( $status ) ) : ?>
			<p class="hexakarbon-email-message is-error"><?php echo esc_html__( 'Please enter a valid email and try again.', 'hexakarbon' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'hexakarbon_email_signup', 'hexakarbon_email_signup_shortcode' );

/**
 * Capture email from the coming-soon form.
 */
function hexakarbon_capture_customer_email() {
	if ( ! isset( $_POST['hexakarbon_email_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hexakarbon_email_nonce'] ) ), 'hexakarbon_capture_email' ) ) {
		wp_safe_redirect( add_query_arg( 'email_status', 'invalid_nonce', wp_get_referer() ?: home_url( '/' ) ) );
		exit;
	}

	$email = isset( $_POST['hexakarbon_email'] ) ? sanitize_email( wp_unslash( $_POST['hexakarbon_email'] ) ) : '';

	if ( empty( $email ) || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'email_status', 'invalid_email', wp_get_referer() ?: home_url( '/' ) ) );
		exit;
	}

	$existing_customer = get_posts(
		array(
			'post_type'      => 'hk_customer',
			'title'          => $email,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		)
	);

	if ( ! empty( $existing_customer ) ) {
		wp_safe_redirect( add_query_arg( 'email_status', 'exists', wp_get_referer() ?: home_url( '/' ) ) );
		exit;
	}

	wp_insert_post(
		array(
			'post_type'   => 'hk_customer',
			'post_status' => 'publish',
			'post_title'  => $email,
		)
	);

	wp_safe_redirect( add_query_arg( 'email_status', 'success', wp_get_referer() ?: home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_nopriv_hexakarbon_capture_email', 'hexakarbon_capture_customer_email' );
add_action( 'admin_post_hexakarbon_capture_email', 'hexakarbon_capture_customer_email' );
