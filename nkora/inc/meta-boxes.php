<?php
/**
 * Post meta box: Editor's pick.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the meta box.
 */
function nkora_add_meta_boxes() {
	add_meta_box( 'nkora_editors_pick', __( 'Editor’s pick', 'nkora' ), 'nkora_editors_pick_box', 'post', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'nkora_add_meta_boxes' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Post.
 */
function nkora_editors_pick_box( $post ) {
	wp_nonce_field( 'nkora_editors_pick', 'nkora_editors_pick_nonce' );
	$checked = '1' === get_post_meta( $post->ID, '_nkora_editors_pick', true );
	?>
	<p>
		<label>
			<input type="checkbox" name="nkora_editors_pick" value="1" <?php checked( $checked ); ?>>
			<?php esc_html_e( 'Show in “Editor’s picks” on the homepage', 'nkora' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Save the meta box.
 *
 * @param int $post_id Post ID.
 */
function nkora_save_editors_pick( $post_id ) {
	if ( ! isset( $_POST['nkora_editors_pick_nonce'] ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['nkora_editors_pick_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'nkora_editors_pick' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! empty( $_POST['nkora_editors_pick'] ) ) {
		update_post_meta( $post_id, '_nkora_editors_pick', '1' );
	} else {
		delete_post_meta( $post_id, '_nkora_editors_pick' );
	}
}
add_action( 'save_post_post', 'nkora_save_editors_pick' );
