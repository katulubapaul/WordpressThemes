<?php
/**
 * Optional setup screen (Appearance → Nkora Setup).
 *
 * Activating the theme changes nothing on the site. The owner can choose to
 * create starter pages, menus and categories here. Everything created is
 * ordinary WordPress content that can be edited or deleted.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Flag a one-time admin notice after activation.
 */
function nkora_after_switch_theme() {
	update_option( 'nkora_show_setup_notice', '1', false );
}
add_action( 'after_switch_theme', 'nkora_after_switch_theme' );

/**
 * Register the setup screen.
 */
function nkora_setup_menu() {
	add_theme_page(
		__( 'Nkora Setup', 'nkora' ),
		__( 'Nkora Setup', 'nkora' ),
		'manage_options',
		'nkora-setup',
		'nkora_setup_page'
	);
}
add_action( 'admin_menu', 'nkora_setup_menu' );

/**
 * Notice pointing to the setup screen, shown until dismissed or setup runs.
 */
function nkora_setup_notice() {
	if ( '1' !== get_option( 'nkora_show_setup_notice' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_nkora-setup' === $screen->id ) {
		return;
	}
	$dismiss = wp_nonce_url( admin_url( 'admin-post.php?action=nkora_dismiss_setup' ), 'nkora_dismiss_setup' );
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'Nkora is active.', 'nkora' ); ?></strong>
			<?php esc_html_e( 'Optionally create starter pages, menus, and categories to get a complete site quickly.', 'nkora' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=nkora-setup' ) ); ?>"><?php esc_html_e( 'Open Nkora Setup', 'nkora' ); ?></a>
			<a class="button" href="<?php echo esc_url( $dismiss ); ?>"><?php esc_html_e( 'Dismiss', 'nkora' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'nkora_setup_notice' );

/**
 * Dismiss the setup notice.
 */
function nkora_dismiss_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'nkora' ), 403 );
	}
	check_admin_referer( 'nkora_dismiss_setup' );
	delete_option( 'nkora_show_setup_notice' );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
	exit;
}
add_action( 'admin_post_nkora_dismiss_setup', 'nkora_dismiss_setup' );

/**
 * Starter pages: slug => [title, page template].
 *
 * @return array<string,array{0:string,1:string}>
 */
function nkora_starter_pages() {
	return array(
		'about'                => array( __( 'About', 'nkora' ), 'template-about.php' ),
		'contact'              => array( __( 'Contact', 'nkora' ), 'template-contact.php' ),
		'privacy-policy'       => array( __( 'Privacy Policy', 'nkora' ), '' ),
		'terms-and-conditions' => array( __( 'Terms and Conditions', 'nkora' ), '' ),
	);
}

/**
 * Find or create a published page.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $template Page template file or empty.
 * @param array  $log      Result log, passed by reference.
 * @return int Page ID or 0.
 */
function nkora_ensure_page( $slug, $title, $template, &$log ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		// WordPress creates the Privacy Policy page as a draft; publish it so menu links work.
		if ( 'publish' !== $page->post_status && (int) get_option( 'wp_page_for_privacy_policy' ) === (int) $page->ID ) {
			wp_update_post(
				array(
					'ID'          => $page->ID,
					'post_status' => 'publish',
				)
			);
			/* translators: %s: page title. */
			$log[] = sprintf( __( 'Published the existing “%s” page.', 'nkora' ), get_the_title( $page ) );
		} else {
			/* translators: %s: page title. */
			$log[] = sprintf( __( '“%s” already exists, left unchanged.', 'nkora' ), get_the_title( $page ) );
		}
		return (int) $page->ID;
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		$log[] = $id->get_error_message();
		return 0;
	}
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	/* translators: %s: page title. */
	$log[] = sprintf( __( 'Created the “%s” page.', 'nkora' ), $title );
	return (int) $id;
}

/**
 * Create a menu of pages for a location when that location is empty.
 *
 * @param string   $name     Menu name.
 * @param string   $location Theme location.
 * @param string[] $slugs    Page slugs.
 * @param array    $log      Result log, passed by reference.
 */
function nkora_ensure_menu( $name, $location, $slugs, &$log ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations = is_array( $locations ) ? $locations : array();
	if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
		/* translators: %s: menu location name. */
		$log[] = sprintf( __( 'The %s location already has a menu, left unchanged.', 'nkora' ), $location );
		return;
	}

	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		$menu_id = (int) $menu->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			$log[] = $menu_id->get_error_message();
			return;
		}
		foreach ( $slugs as $slug ) {
			$page = get_page_by_path( $slug );
			if ( ! $page || 'publish' !== $page->post_status ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => get_the_title( $page ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page->ID,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	}

	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	/* translators: 1: menu name, 2: location. */
	$log[] = sprintf( __( 'Assigned the “%1$s” menu to the %2$s location.', 'nkora' ), $name, $location );
}

/**
 * Parse "Name | Description" lines into an array.
 *
 * @param string $text Raw textarea input.
 * @return array<string,string>
 */
function nkora_parse_category_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$name  = sanitize_text_field( $parts[0] );
		if ( '' === $name ) {
			continue;
		}
		$out[ mb_substr( $name, 0, 100 ) ] = isset( $parts[1] ) ? sanitize_text_field( $parts[1] ) : '';
	}
	return array_slice( $out, 0, 50, true );
}

/**
 * Handle the setup form.
 */
function nkora_run_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'nkora' ), 403 );
	}
	check_admin_referer( 'nkora_setup' );

	$log  = array();
	$want = static function ( $key ) {
		return ! empty( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above.
	};

	if ( $want( 'nkora_pages' ) ) {
		foreach ( nkora_starter_pages() as $slug => $page ) {
			nkora_ensure_page( $slug, $page[0], $page[1], $log );
		}
	}

	if ( $want( 'nkora_reading' ) ) {
		$home = nkora_ensure_page( 'home', __( 'Home', 'nkora' ), '', $log );
		$blog = nkora_ensure_page( 'articles', __( 'Articles', 'nkora' ), '', $log );
		if ( $home && $blog ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home );
			update_option( 'page_for_posts', $blog );
			$log[] = __( 'Reading settings: “Home” is the homepage and “Articles” lists your posts.', 'nkora' );
		}
	}

	if ( $want( 'nkora_menus' ) ) {
		$primary = array( 'articles', 'about', 'contact' );
		nkora_ensure_menu( __( 'Primary', 'nkora' ), 'primary', $primary, $log );
		nkora_ensure_menu( __( 'Footer', 'nkora' ), 'footer', $primary, $log );
		nkora_ensure_menu( __( 'Legal', 'nkora' ), 'legal', array( 'privacy-policy', 'terms-and-conditions' ), $log );
	}

	if ( $want( 'nkora_categories' ) && current_user_can( 'manage_categories' ) ) {
		$raw  = isset( $_POST['nkora_category_list'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nkora_category_list'] ) ) : '';
		$cats = nkora_parse_category_lines( $raw );
		foreach ( $cats as $name => $description ) {
			if ( term_exists( $name, 'category' ) ) {
				/* translators: %s: category name. */
				$log[] = sprintf( __( 'Category “%s” already exists.', 'nkora' ), $name );
				continue;
			}
			$result = wp_insert_term( $name, 'category', array( 'description' => $description ) );
			/* translators: %s: category name. */
			$log[] = is_wp_error( $result ) ? $result->get_error_message() : sprintf( __( 'Created category “%s”.', 'nkora' ), $name );
		}
	}

	if ( ! $log ) {
		$log[] = __( 'Nothing was selected, so nothing changed.', 'nkora' );
	}

	delete_option( 'nkora_show_setup_notice' );
	set_transient( 'nkora_setup_log_' . get_current_user_id(), $log, 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'themes.php?page=nkora-setup&done=1' ) );
	exit;
}
add_action( 'admin_post_nkora_setup', 'nkora_run_setup' );

/**
 * Render the setup screen.
 */
function nkora_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log_key = 'nkora_setup_log_' . get_current_user_id();
	$log     = get_transient( $log_key );
	if ( $log ) {
		delete_transient( $log_key );
	}
	$static_front = 'page' === get_option( 'show_on_front' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Nkora Setup', 'nkora' ); ?></h1>
		<p style="max-width:46rem"><?php esc_html_e( 'Nkora works without any setup. Use this screen to create starter content in one step. Existing pages, menus, and categories with the same names are never overwritten. You can run it again at any time.', 'nkora' ); ?></p>

		<?php if ( is_array( $log ) && $log ) : ?>
			<div class="notice notice-success"><ul style="list-style:disc;padding-left:1.5em">
				<?php foreach ( $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nkora_setup">
			<?php wp_nonce_field( 'nkora_setup' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Pages', 'nkora' ); ?></th>
					<td><label><input type="checkbox" name="nkora_pages" value="1" checked> <?php esc_html_e( 'Create About, Contact, Privacy Policy, and Terms and Conditions pages', 'nkora' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Homepage', 'nkora' ); ?></th>
					<td>
						<label><input type="checkbox" name="nkora_reading" value="1" <?php checked( ! $static_front ); ?>> <?php esc_html_e( 'Create “Home” and “Articles” pages and set them as the homepage and posts page', 'nkora' ); ?></label>
						<p class="description">
							<?php
							if ( $static_front ) {
								esc_html_e( 'Your site already uses a static homepage. Selecting this replaces your current Reading settings.', 'nkora' );
							} else {
								esc_html_e( 'Recommended. The Nkora homepage layout appears either way; this gives your post archive its own page.', 'nkora' );
							}
							?>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Menus', 'nkora' ); ?></th>
					<td><label><input type="checkbox" name="nkora_menus" value="1" checked> <?php esc_html_e( 'Create Primary, Footer, and Legal menus for any empty menu location', 'nkora' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="nkora_category_list"><?php esc_html_e( 'Categories', 'nkora' ); ?></label></th>
					<td>
						<label><input type="checkbox" name="nkora_categories" value="1"> <?php esc_html_e( 'Create these categories', 'nkora' ); ?></label>
						<p><textarea class="large-text code" rows="8" id="nkora_category_list" name="nkora_category_list" placeholder="<?php echo esc_attr( __( "Travel | Places, routes, and practical tips\nFood | Recipes and restaurant notes\nPhotography", 'nkora' ) ); ?>"></textarea></p>
						<p class="description"><?php esc_html_e( 'One category per line. Optionally add a description after a vertical bar: Name | Description. Descriptions appear on topic cards and category pages. Manage categories later under Posts → Categories.', 'nkora' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Run setup', 'nkora' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Next steps', 'nkora' ); ?></h2>
		<ul style="list-style:disc;padding-left:1.5em">
			<li><a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>"><?php esc_html_e( 'Set your site title and tagline', 'nkora' ); ?></a> <?php esc_html_e( '(used in the header, homepage, and footer).', 'nkora' ); ?></li>
			<li><a href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>"><?php esc_html_e( 'Fill in your user profile', 'nkora' ); ?></a> <?php esc_html_e( '(display name and biography appear in author boxes).', 'nkora' ); ?></li>
			<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=nkora_panel' ) ); ?>"><?php esc_html_e( 'Customize Nkora', 'nkora' ); ?></a> <?php esc_html_e( '(colours, homepage text, author profile, social links, newsletter).', 'nkora' ); ?></li>
		</ul>
	</div>
	<?php
}
