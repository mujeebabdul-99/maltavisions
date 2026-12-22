<?php
/**
 * Tell the Astro frontend to drop its WordPress cache when content changes.
 *
 * Configure in wp-config.php (preferred) or Settings → Astro Sync:
 *
 *   define( 'MV_ASTRO_REVALIDATE_URL', 'https://astro.maltavisions.com/api/revalidate/' );
 *   define( 'MV_ASTRO_REVALIDATE_SECRET', 'same value as REVALIDATE_SECRET in the Node.js project' );
 *
 * @package maltavisions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read config from constant, then option.
 *
 * @param string $key url|secret.
 */
function mv_astro_config( string $key ): string {
	$constants = array(
		'url'    => 'MV_ASTRO_REVALIDATE_URL',
		'secret' => 'MV_ASTRO_REVALIDATE_SECRET',
	);
	if ( isset( $constants[ $key ] ) && defined( $constants[ $key ] ) ) {
		return (string) constant( $constants[ $key ] );
	}
	$opts = get_option( 'mv_astro_sync', array() );
	return is_array( $opts ) && isset( $opts[ $key ] ) ? (string) $opts[ $key ] : '';
}

function mv_astro_ready(): bool {
	return mv_astro_config( 'url' ) !== '' && mv_astro_config( 'secret' ) !== '';
}

/**
 * Post types whose changes should refresh the Astro site.
 *
 * @return string[]
 */
function mv_astro_post_types(): array {
	return apply_filters( 'mv_astro_post_types', array( 'page', 'portfolio' ) );
}

/**
 * POST to the Astro revalidate endpoint and remember the outcome.
 *
 * @param string $reason Short reason shown in the settings screen.
 * @param array  $extra  Extra JSON fields.
 * @return true|WP_Error
 */
function mv_astro_revalidate( string $reason, array $extra = array() ) {
	if ( ! mv_astro_ready() ) {
		return new WP_Error( 'mv_astro_not_configured', 'Astro Sync is not configured.' );
	}

	$response = wp_remote_post(
		mv_astro_config( 'url' ),
		array(
			'timeout' => 5,
			'headers' => array(
				'Content-Type'        => 'application/json',
				'X-Revalidate-Secret' => mv_astro_config( 'secret' ),
			),
			'body'    => wp_json_encode( array_merge( array( 'reason' => $reason ), $extra ) ),
		)
	);

	$result = true;
	if ( is_wp_error( $response ) ) {
		$result = $response;
	} else {
		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( $code < 200 || $code >= 300 ) {
			$result = new WP_Error(
				'mv_astro_http',
				sprintf( 'Astro revalidate HTTP %d: %s', $code, wp_remote_retrieve_body( $response ) )
			);
		}
	}

	update_option(
		'mv_astro_sync_last',
		array(
			'ok'     => ! is_wp_error( $result ),
			'reason' => $reason,
			'at'     => time(),
			'detail' => is_wp_error( $result ) ? $result->get_error_message() : 'cache cleared',
		),
		false
	);

	return $result;
}

/**
 * Refresh Astro after a page or portfolio item changes.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function mv_astro_on_save( $post_id, $post ): void {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( ! $post instanceof WP_Post || ! in_array( $post->post_type, mv_astro_post_types(), true ) ) {
		return;
	}
	// Drafts are invisible to the public REST API, so saving one changes nothing on the site.
	if ( ! in_array( $post->post_status, array( 'publish', 'private', 'trash' ), true ) ) {
		return;
	}
	mv_astro_revalidate(
		'save_post',
		array(
			'post_id'   => (int) $post_id,
			'post_type' => $post->post_type,
			'slug'      => $post->post_name,
		)
	);
}
add_action( 'save_post', 'mv_astro_on_save', 20, 2 );

/**
 * Unpublishing moves a post out of "publish" before save_post sees it.
 *
 * @param string  $new_status New status.
 * @param string  $old_status Old status.
 * @param WP_Post $post       Post object.
 */
function mv_astro_on_unpublish( $new_status, $old_status, $post ): void {
	if ( 'publish' !== $old_status || 'publish' === $new_status ) {
		return;
	}
	if ( ! $post instanceof WP_Post || ! in_array( $post->post_type, mv_astro_post_types(), true ) ) {
		return;
	}
	mv_astro_revalidate( 'unpublish', array( 'post_id' => (int) $post->ID, 'slug' => $post->post_name ) );
}
add_action( 'transition_post_status', 'mv_astro_on_unpublish', 20, 3 );

/* ---------- Settings screen ---------- */
add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Astro Sync', 'maltavisions' ),
			__( 'Astro Sync', 'maltavisions' ),
			'manage_options',
			'mv-astro-sync',
			'mv_astro_settings_page'
		);
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'mv_astro_sync',
			'mv_astro_sync',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $input ) {
					$out = get_option( 'mv_astro_sync', array() );
					$out = is_array( $out ) ? $out : array();
					$out['url'] = isset( $input['url'] ) ? esc_url_raw( trim( $input['url'] ) ) : '';
					if ( ! empty( $input['secret'] ) && '********' !== $input['secret'] ) {
						$out['secret'] = sanitize_text_field( $input['secret'] );
					}
					return $out;
				},
			)
		);
	}
);

function mv_astro_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['mv_astro_refresh_now'] ) && check_admin_referer( 'mv_astro_refresh_now' ) ) {
		$result = mv_astro_revalidate( 'manual_admin' );
		printf(
			'<div class="notice notice-%1$s"><p>%2$s</p></div>',
			is_wp_error( $result ) ? 'error' : 'success',
			esc_html( is_wp_error( $result ) ? $result->get_error_message() : __( 'Astro cache cleared. The next visit shows the latest content.', 'maltavisions' ) )
		);
	}

	$url_locked    = defined( 'MV_ASTRO_REVALIDATE_URL' );
	$secret_locked = defined( 'MV_ASTRO_REVALIDATE_SECRET' );
	$last          = get_option( 'mv_astro_sync_last' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Astro Sync', 'maltavisions' ); ?></h1>
		<p><?php esc_html_e( 'When a page or portfolio item is published, updated, unpublished or trashed, WordPress tells the Astro site to drop its cached copy. Visitors see the change on their next page load.', 'maltavisions' ); ?></p>
		<p><strong><?php esc_html_e( 'Status:', 'maltavisions' ); ?></strong>
			<?php echo mv_astro_ready() ? esc_html__( 'Configured', 'maltavisions' ) : esc_html__( 'Not configured', 'maltavisions' ); ?>
		</p>
		<?php if ( is_array( $last ) ) : ?>
			<p>
				<?php
				printf(
					/* translators: 1: OK/FAIL, 2: reason, 3: time, 4: detail */
					esc_html__( 'Last call: %1$s (%2$s) at %3$s — %4$s', 'maltavisions' ),
					! empty( $last['ok'] ) ? 'OK' : 'FAIL',
					esc_html( (string) ( $last['reason'] ?? '' ) ),
					esc_html( wp_date( 'Y-m-d H:i:s', (int) ( $last['at'] ?? 0 ) ) ),
					esc_html( (string) ( $last['detail'] ?? '' ) )
				);
				?>
			</p>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'mv_astro_sync' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="mv_astro_url"><?php esc_html_e( 'Revalidate URL', 'maltavisions' ); ?></label></th>
					<td><input name="mv_astro_sync[url]" id="mv_astro_url" type="url" class="regular-text" placeholder="https://astro.maltavisions.com/api/revalidate/" value="<?php echo esc_attr( mv_astro_config( 'url' ) ); ?>" <?php disabled( $url_locked ); ?> /></td>
				</tr>
				<tr>
					<th scope="row"><label for="mv_astro_secret"><?php esc_html_e( 'Secret', 'maltavisions' ); ?></label></th>
					<td>
						<input name="mv_astro_sync[secret]" id="mv_astro_secret" type="password" class="regular-text" autocomplete="new-password" value="<?php echo mv_astro_config( 'secret' ) ? '********' : ''; ?>" <?php disabled( $secret_locked ); ?> />
						<p class="description"><?php esc_html_e( 'Must match REVALIDATE_SECRET in the SiteGround Node.js project.', 'maltavisions' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save settings', 'maltavisions' ) ); ?>
		</form>

		<form method="post">
			<?php wp_nonce_field( 'mv_astro_refresh_now' ); ?>
			<?php submit_button( __( 'Refresh Astro now', 'maltavisions' ), 'secondary', 'mv_astro_refresh_now', false ); ?>
		</form>
	</div>
	<?php
}
