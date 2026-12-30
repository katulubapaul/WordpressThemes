<?php
/**
 * Post meta box: Editor's pick.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the meta box.
 */
function kp_add_meta_boxes() {
	add_meta_box( 'kp_editors_pick', __( 'Editor’s pick', 'katuluba-paul' ), 'kp_editors_pick_box', 'post', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'kp_add_meta_boxes' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Post.
 */
function kp_editors_pick_box( $post ) {
	wp_nonce_field( 'kp_editors_pick', 'kp_editors_pick_nonce' );
	$checked = '1' === get_post_meta( $post->ID, '_kp_editors_pick', true );
	?>
	<p>
		<label>
			<input type="checkbox" name="kp_editors_pick" value="1" <?php checked( $checked ); ?>>
			<?php esc_html_e( 'Show in “Editor’s picks” on the homepage', 'katuluba-paul' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Save the meta box.
 *
 * @param int $post_id Post ID.
 */
function kp_save_editors_pick( $post_id ) {
	if ( ! isset( $_POST['kp_editors_pick_nonce'] ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['kp_editors_pick_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'kp_editors_pick' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! empty( $_POST['kp_editors_pick'] ) ) {
		update_post_meta( $post_id, '_kp_editors_pick', '1' );
	} else {
		delete_post_meta( $post_id, '_kp_editors_pick' );
	}
}
add_action( 'save_post_post', 'kp_save_editors_pick' );
