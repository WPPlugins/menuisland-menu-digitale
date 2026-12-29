<?php
/**
 * Plugin Name:       MenuIsland – Menu Digitale
 * Plugin URI:        https://menuisland.it
 * Description:       Embed your QR digital restaurant menu with EU 1169/2011 allergens, 99+ languages, and wine list via Gutenberg block, shortcode, or sticky button.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            MenuIsland
 * Author URI:        https://menuisland.it
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       menuisland-menu-digitale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MENUISLAND_MD_VERSION', '1.0.0' );
define( 'MENUISLAND_MD_OPTION_KEY', 'menuisland_md_options' );
define( 'MENUISLAND_MD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MENUISLAND_MD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Returns default plugin options.
 *
 * @return array<string, mixed>
 */
function menuisland_md_default_options() {
	return array(
		'menu_source'     => '',
		'display_mode'    => 'embed', // 'embed' or 'card'
		'embed_height'    => 820,
		'accent_color'    => '#9d4300',
		'card_title'      => 'Consulta il nostro Menù Digitale',
		'card_subtitle'   => 'Piatti aggiornati, filtro 14 allergeni EU 1169/2011 e traduzione automatica in 99+ lingue.',
		'button_label'    => 'Guarda il Menù',
		'floating_enable' => 0,
		'floating_scope'  => 'all', // 'all' or 'mobile'
		'floating_pos'    => 'right', // 'right' or 'left'
	);
}

/**
 * Retrieves merged plugin options.
 *
 * @return array<string, mixed>
 */
function menuisland_md_get_options() {
	$saved = get_option( MENUISLAND_MD_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, menuisland_md_default_options() );
}

/**
 * Normalizes a MenuIsland subdomain slug or full URL into a safe HTTPS URL.
 *
 * Examples:
 * - "trattoria-bella-vista" -> "https://trattoria-bella-vista.menuisland.it"
 * - "trattoria.menuisland.it" -> "https://trattoria.menuisland.it"
 * - "https://trattoria.menuisland.it" -> "https://trattoria.menuisland.it"
 *
 * @param string $raw Raw subdomain slug or URL.
 * @return string Safe HTTPS URL or empty string if invalid.
 */
function menuisland_md_resolve_menu_url( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}

	// Plain subdomain slug (e.g. "da-mario").
	if ( preg_match( '/^[a-zA-Z0-9][a-zA-Z0-9-]{0,62}$/', $raw ) ) {
		return 'https://' . strtolower( $raw ) . '.menuisland.it';
	}

	// Domain without scheme or HTTP URL -> normalize to HTTPS.
	if ( ! preg_match( '#^https?://#i', $raw ) ) {
		$raw = 'https://' . ltrim( $raw, '/' );
	} else {
		$raw = (string) preg_replace( '#^http://#i', 'https://', $raw );
	}

	$sanitized = esc_url_raw( $raw, array( 'https' ) );
	if ( '' === $sanitized ) {
		return '';
	}

	$host = strtolower( (string) wp_parse_url( $sanitized, PHP_URL_HOST ) );
	if ( '' === $host ) {
		return '';
	}

	// Restrict embedded URLs strictly to official MenuIsland hosts (*.menuisland.it).
	$is_menuisland_host = ( 'menuisland.it' === $host ) || ( '.menuisland.it' === substr( $host, -14 ) );
	if ( ! $is_menuisland_host ) {
		return '';
	}

	return $sanitized;
}

/**
 * Sanitizes plugin settings before saving.
 *
 * @param array<string, mixed> $input Raw form values.
 * @return array<string, mixed>
 */
function menuisland_md_sanitize_options( $input ) {
	$defaults = menuisland_md_default_options();
	$output   = array();

	$raw_source            = isset( $input['menu_source'] ) ? sanitize_text_field( wp_unslash( $input['menu_source'] ) ) : '';
	$output['menu_source'] = $raw_source;

	$mode                   = isset( $input['display_mode'] ) ? sanitize_key( wp_unslash( $input['display_mode'] ) ) : $defaults['display_mode'];
	$output['display_mode'] = in_array( $mode, array( 'embed', 'card' ), true ) ? $mode : 'embed';

	$height                 = isset( $input['embed_height'] ) ? absint( $input['embed_height'] ) : $defaults['embed_height'];
	$output['embed_height'] = max( 420, min( 2000, $height ) );

	$color                  = isset( $input['accent_color'] ) ? sanitize_hex_color( wp_unslash( $input['accent_color'] ) ) : '';
	$output['accent_color'] = $color ? $color : $defaults['accent_color'];

	$output['card_title']    = isset( $input['card_title'] ) ? sanitize_text_field( wp_unslash( $input['card_title'] ) ) : $defaults['card_title'];
	$output['card_subtitle'] = isset( $input['card_subtitle'] ) ? sanitize_text_field( wp_unslash( $input['card_subtitle'] ) ) : $defaults['card_subtitle'];
	$output['button_label']  = isset( $input['button_label'] ) ? sanitize_text_field( wp_unslash( $input['button_label'] ) ) : $defaults['button_label'];

	if ( '' === $output['button_label'] ) {
		$output['button_label'] = $defaults['button_label'];
	}

	$output['floating_enable'] = ! empty( $input['floating_enable'] ) ? 1 : 0;

	$scope                    = isset( $input['floating_scope'] ) ? sanitize_key( wp_unslash( $input['floating_scope'] ) ) : 'all';
	$output['floating_scope'] = in_array( $scope, array( 'all', 'mobile' ), true ) ? $scope : 'all';

	$pos                    = isset( $input['floating_pos'] ) ? sanitize_key( wp_unslash( $input['floating_pos'] ) ) : 'right';
	$output['floating_pos'] = in_array( $pos, array( 'right', 'left' ), true ) ? $pos : 'right';

	return $output;
}

/**
 * Registers frontend CSS asset.
 */
function menuisland_md_register_assets() {
	wp_register_style(
		'menuisland-md-frontend',
		MENUISLAND_MD_PLUGIN_URL . 'assets/frontend.css',
		array(),
		MENUISLAND_MD_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'menuisland_md_register_assets' );

/**
 * Registers plugin settings page under Impostazioni -> MenuIsland.
 */
function menuisland_md_admin_menu() {
	add_options_page(
		__( 'MenuIsland – Menù Digitale', 'menuisland-menu-digitale' ),
		__( 'MenuIsland', 'menuisland-menu-digitale' ),
		'manage_options',
		'menuisland-menu-digitale',
		'menuisland_md_render_settings_page'
	);
}
add_action( 'admin_menu', 'menuisland_md_admin_menu' );

/**
 * Registers Settings API fields.
 */
function menuisland_md_register_settings() {
	register_setting(
		'menuisland_md_settings_group',
		MENUISLAND_MD_OPTION_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'menuisland_md_sanitize_options',
			'default'           => menuisland_md_default_options(),
		)
	);

	add_settings_section(
		'menuisland_md_main_section',
		__( 'Collegamento al tuo Menù Digitale', 'menuisland-menu-digitale' ),
		'menuisland_md_main_section_cb',
		'menuisland-menu-digitale'
	);

	add_settings_field( 'menu_source', __( 'Sottodominio o URL MenuIsland', 'menuisland-menu-digitale' ), 'menuisland_md_field_menu_source', 'menuisland-menu-digitale', 'menuisland_md_main_section' );
	add_settings_field( 'display_mode', __( 'Modalità predefinita shortcode', 'menuisland-menu-digitale' ), 'menuisland_md_field_display_mode', 'menuisland-menu-digitale', 'menuisland_md_main_section' );
	add_settings_field( 'embed_height', __( 'Altezza Embed (px)', 'menuisland-menu-digitale' ), 'menuisland_md_field_embed_height', 'menuisland-menu-digitale', 'menuisland_md_main_section' );
	add_settings_field( 'accent_color', __( 'Colore Pulsante / Accento', 'menuisland-menu-digitale' ), 'menuisland_md_field_accent_color', 'menuisland-menu-digitale', 'menuisland_md_main_section' );
	add_settings_field( 'card_title', __( 'Titolo Card CTA', 'menuisland-menu-digitale' ), 'menuisland_md_field_card_title', 'menuisland-menu-digitale', 'menuisland_md_main_section' );
	add_settings_field( 'card_subtitle', __( 'Sottotitolo Card CTA', 'menuisland-menu-digitale' ), 'menuisland_md_field_card_subtitle', 'menuisland-menu-digitale', 'menuisland_md_main_section' );

	add_settings_section(
		'menuisland_md_floating_section',
		__( 'Pulsante Flottante "Guarda il Menù"', 'menuisland-menu-digitale' ),
		'menuisland_md_floating_section_cb',
		'menuisland-menu-digitale'
	);

	add_settings_field( 'floating_enable', __( 'Attiva pulsante flottante', 'menuisland-menu-digitale' ), 'menuisland_md_field_floating_enable', 'menuisland-menu-digitale', 'menuisland_md_floating_section' );
	add_settings_field( 'button_label', __( 'Testo del pulsante', 'menuisland-menu-digitale' ), 'menuisland_md_field_button_label', 'menuisland-menu-digitale', 'menuisland_md_floating_section' );
	add_settings_field( 'floating_scope', __( 'Visibilità dispositivi', 'menuisland-menu-digitale' ), 'menuisland_md_field_floating_scope', 'menuisland-menu-digitale', 'menuisland_md_floating_section' );
	add_settings_field( 'floating_pos', __( 'Posizione sullo schermo', 'menuisland-menu-digitale' ), 'menuisland_md_field_floating_pos', 'menuisland-menu-digitale', 'menuisland_md_floating_section' );
}
add_action( 'admin_init', 'menuisland_md_register_settings' );

/**
 * Section callbacks and field renderers.
 */
function menuisland_md_main_section_cb() {
	echo '<p>' . esc_html__( 'Inserisci lo slug del tuo locale su MenuIsland (es. trattoria-bella-vista) oppure l’URL completo. Non hai ancora un menù digitale? ', 'menuisland-menu-digitale' ) . '<a href="https://menuisland.it/register?plan=trial&utm_source=wp_plugin&utm_medium=integration" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Attiva 14 giorni gratis su MenuIsland →', 'menuisland-menu-digitale' ) . '</a></p>';
}

function menuisland_md_floating_section_cb() {
	echo '<p>' . esc_html__( 'Mostra un pulsante discreto sempre visibile sul tuo sito per aprire istantaneamente il tuo menù digitale.', 'menuisland-menu-digitale' ) . '</p>';
}

function menuisland_md_field_menu_source() {
	$opts     = menuisland_md_get_options();
	$resolved = menuisland_md_resolve_menu_url( $opts['menu_source'] );
	printf(
		'<input type="text" name="%1$s[menu_source]" value="%2$s" class="regular-text" placeholder="trattoria-bella-vista" />',
		esc_attr( MENUISLAND_MD_OPTION_KEY ),
		esc_attr( $opts['menu_source'] )
	);
	echo '<p class="description">' . esc_html__( 'Inserisci solo il sottodominio (es. bella-vista) o l’URL completo (es. https://bella-vista.menuisland.it).', 'menuisland-menu-digitale' ) . '</p>';
	if ( '' !== $resolved ) {
		echo '<p class="description"><strong>' . esc_html__( 'URL attivo:', 'menuisland-menu-digitale' ) . '</strong> <a href="' . esc_url( $resolved ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $resolved ) . '</a></p>';
	} elseif ( '' !== trim( (string) $opts['menu_source'] ) ) {
		echo '<p class="description" style="color:#b91c1c;font-weight:600;">' . esc_html__( 'Valore non valido: inserisci un sottodominio valido (es. bella-vista) o un URL ufficiale *.menuisland.it.', 'menuisland-menu-digitale' ) . '</p>';
	}
}

function menuisland_md_field_display_mode() {
	$opts = menuisland_md_get_options();
	?>
	<select name="<?php echo esc_attr( MENUISLAND_MD_OPTION_KEY ); ?>[display_mode]">
		<option value="embed" <?php selected( $opts['display_mode'], 'embed' ); ?>>
			<?php esc_html_e( 'Menù incorporato (Embed responsivo)', 'menuisland-menu-digitale' ); ?>
		</option>
		<option value="card" <?php selected( $opts['display_mode'], 'card' ); ?>>
			<?php esc_html_e( 'Card elegante con pulsante "Apri Menù"', 'menuisland-menu-digitale' ); ?>
		</option>
	</select>
	<?php
}

function menuisland_md_field_embed_height() {
	$opts = menuisland_md_get_options();
	printf(
		'<input type="number" min="420" max="2000" step="20" name="%1$s[embed_height]" value="%2$d" class="small-text" /> px',
		esc_attr( MENUISLAND_MD_OPTION_KEY ),
		absint( $opts['embed_height'] )
	);
}

function menuisland_md_field_accent_color() {
	$opts = menuisland_md_get_options();
	printf(
		'<input type="color" name="%1$s[accent_color]" value="%2$s" />',
		esc_attr( MENUISLAND_MD_OPTION_KEY ),
		esc_attr( $opts['accent_color'] )
	);
}

function menuisland_md_field_card_title() {
	$opts = menuisland_md_get_options();
	printf(
		'<input type="text" name="%1$s[card_title]" value="%2$s" class="regular-text" />',
		esc_attr( MENUISLAND_MD_OPTION_KEY ),
		esc_attr( $opts['card_title'] )
	);
}

function menuisland_md_field_card_subtitle() {
	$opts = menuisland_md_get_options();
	printf(
		'<input type="text" name="%1$s[card_subtitle]" value="%2$s" class="large-text" />',
		esc_attr( MENUISLAND_MD_OPTION_KEY ),
		esc_attr( $opts['card_subtitle'] )
	);
}

function menuisland_md_field_floating_enable() {
	$opts = menuisland_md_get_options();
	printf(
		'<label><input type="checkbox" name="%1$s[floating_enable]" value="1" %2$s /> %3$s</label>',
		esc_attr( MENUISLAND_MD_OPTION_KEY ),
		checked( 1, (int) $opts['floating_enable'], false ),
		esc_html__( 'Mostra il pulsante flottante in tutto il sito', 'menuisland-menu-digitale' )
	);
}

function menuisland_md_field_button_label() {
	$opts = menuisland_md_get_options();
	printf(
		'<input type="text" name="%1$s[button_label]" value="%2$s" class="regular-text" placeholder="Guarda il Menù" />',
		esc_attr( MENUISLAND_MD_OPTION_KEY ),
		esc_attr( $opts['button_label'] )
	);
}

function menuisland_md_field_floating_scope() {
	$opts = menuisland_md_get_options();
	?>
	<select name="<?php echo esc_attr( MENUISLAND_MD_OPTION_KEY ); ?>[floating_scope]">
		<option value="all" <?php selected( $opts['floating_scope'], 'all' ); ?>>
			<?php esc_html_e( 'Mobile e Desktop', 'menuisland-menu-digitale' ); ?>
		</option>
		<option value="mobile" <?php selected( $opts['floating_scope'], 'mobile' ); ?>>
			<?php esc_html_e( 'Solo dispositivi Mobile', 'menuisland-menu-digitale' ); ?>
		</option>
	</select>
	<?php
}

function menuisland_md_field_floating_pos() {
	$opts = menuisland_md_get_options();
	?>
	<select name="<?php echo esc_attr( MENUISLAND_MD_OPTION_KEY ); ?>[floating_pos]">
		<option value="right" <?php selected( $opts['floating_pos'], 'right' ); ?>>
			<?php esc_html_e( 'In basso a destra', 'menuisland-menu-digitale' ); ?>
		</option>
		<option value="left" <?php selected( $opts['floating_pos'], 'left' ); ?>>
			<?php esc_html_e( 'In basso a sinistra', 'menuisland-menu-digitale' ); ?>
		</option>
	</select>
	<?php
}

/**
 * Renders the Impostazioni -> MenuIsland page.
 */
function menuisland_md_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MenuIsland – Menù Digitale QR & Allergeni', 'menuisland-menu-digitale' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'menuisland_md_settings_group' );
			do_settings_sections( 'menuisland-menu-digitale' );
			submit_button( __( 'Salva Impostazioni', 'menuisland-menu-digitale' ) );
			?>
		</form>

		<hr />
		<h2><?php esc_html_e( 'Come mostrare il menù nelle pagine', 'menuisland-menu-digitale' ); ?></h2>
		<p>
			<?php esc_html_e( 'Puoi inserire il blocco Gutenberg "MenuIsland Menù Digitale" oppure usare lo shortcode in qualsiasi pagina o articolo:', 'menuisland-menu-digitale' ); ?>
		</p>
		<p><code>[menuisland_menu]</code></p>
		<p class="description">
			<?php esc_html_e( 'Parametri opzionali:', 'menuisland-menu-digitale' ); ?>
			<code>[menuisland_menu slug="tuo-locale" mode="embed" height="820"]</code>
			<?php esc_html_e( 'oppure', 'menuisland-menu-digitale' ); ?>
			<code>[menuisland_menu mode="card" title="Il Nostro Menù" button_text="Apri il Menù"]</code>
		</p>
	</div>
	<?php
}

/**
 * Adds a quick "Impostazioni" link on the Plugins list screen.
 *
 * @param array<int, string> $links Existing plugin action links.
 * @return array<int, string>
 */
function menuisland_md_plugin_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=menuisland-menu-digitale' ) ) . '">' . esc_html__( 'Impostazioni', 'menuisland-menu-digitale' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'menuisland_md_plugin_action_links' );

/**
 * Core HTML renderer shared by [menuisland_menu] shortcode and Gutenberg block.
 *
 * @param array<string, mixed> $args Display arguments.
 * @return string Safe HTML markup.
 */
function menuisland_md_render_menu_html( $args = array() ) {
	$opts = menuisland_md_get_options();

	$source = ! empty( $args['slug'] ) ? (string) $args['slug'] : ( ! empty( $args['url'] ) ? (string) $args['url'] : (string) $opts['menu_source'] );
	$url    = menuisland_md_resolve_menu_url( $source );

	if ( '' === $url ) {
		if ( current_user_can( 'manage_options' ) ) {
			return '<div class="menuisland-md-notice">' . esc_html__( 'MenuIsland: configura il sottodominio del tuo ristorante in Impostazioni → MenuIsland.', 'menuisland-menu-digitale' ) . '</div>';
		}
		return '';
	}

	wp_enqueue_style( 'menuisland-md-frontend' );

	$mode         = ! empty( $args['mode'] ) && in_array( $args['mode'], array( 'embed', 'card' ), true ) ? $args['mode'] : $opts['display_mode'];
	$height       = ! empty( $args['height'] ) ? max( 420, min( 2000, absint( $args['height'] ) ) ) : absint( $opts['embed_height'] );
	$accent       = ! empty( $args['color'] ) && sanitize_hex_color( $args['color'] ) ? sanitize_hex_color( $args['color'] ) : $opts['accent_color'];
	$title        = ! empty( $args['title'] ) ? sanitize_text_field( $args['title'] ) : $opts['card_title'];
	$subtitle     = ! empty( $args['subtitle'] ) ? sanitize_text_field( $args['subtitle'] ) : $opts['card_subtitle'];
	$button_label = ! empty( $args['button_text'] ) ? sanitize_text_field( $args['button_text'] ) : $opts['button_label'];

	if ( 'card' === $mode ) {
		ob_start();
		?>
		<div class="menuisland-md-card" style="--mi-accent: <?php echo esc_attr( $accent ); ?>;">
			<div class="menuisland-md-card-body">
				<span class="menuisland-md-badge"><?php esc_html_e( 'Menù Digitale Interattivo', 'menuisland-menu-digitale' ); ?></span>
				<h3 class="menuisland-md-card-title"><?php echo esc_html( $title ); ?></h3>
				<?php if ( '' !== $subtitle ) : ?>
					<p class="menuisland-md-card-sub"><?php echo esc_html( $subtitle ); ?></p>
				<?php endif; ?>
				<a class="menuisland-md-btn" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
					<span><?php echo esc_html( $button_label ); ?></span>
					<span aria-hidden="true">&rarr;</span>
				</a>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	ob_start();
	?>
	<div class="menuisland-md-embed-wrap" style="--mi-accent: <?php echo esc_attr( $accent ); ?>;">
		<iframe
			class="menuisland-md-iframe"
			src="<?php echo esc_url( $url ); ?>"
			title="<?php echo esc_attr( $title ); ?>"
			style="height: <?php echo absint( $height ); ?>px;"
			loading="lazy"
			sandbox="allow-scripts allow-same-origin allow-forms allow-popups"
			referrerpolicy="no-referrer-when-downgrade"
		></iframe>
		<div class="menuisland-md-embed-foot">
			<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="menuisland-md-open-link">
				<?php esc_html_e( 'Apri il menù a schermo intero', 'menuisland-menu-digitale' ); ?> &nearr;
			</a>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Registers the [menuisland_menu] shortcode.
 *
 * @param array<string, mixed>|string $atts Shortcode attributes.
 * @return string
 */
function menuisland_md_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'slug'        => '',
			'url'         => '',
			'mode'        => '',
			'height'      => '',
			'color'       => '',
			'title'       => '',
			'subtitle'    => '',
			'button_text' => '',
		),
		is_array( $atts ) ? $atts : array(),
		'menuisland_menu'
	);

	return menuisland_md_render_menu_html( $atts );
}
add_shortcode( 'menuisland_menu', 'menuisland_md_shortcode' );

/**
 * Server-side render callback for the Gutenberg block.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function menuisland_md_render_block( $attributes ) {
	return menuisland_md_render_menu_html(
		array(
			'slug'        => isset( $attributes['menuSource'] ) ? $attributes['menuSource'] : '',
			'mode'        => isset( $attributes['displayMode'] ) ? $attributes['displayMode'] : '',
			'height'      => isset( $attributes['embedHeight'] ) ? $attributes['embedHeight'] : '',
			'title'       => isset( $attributes['cardTitle'] ) ? $attributes['cardTitle'] : '',
			'button_text' => isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : '',
		)
	);
}

/**
 * Registers the "MenuIsland Menù Digitale" Gutenberg block.
 */
function menuisland_md_register_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	wp_register_script(
		'menuisland-md-block-editor',
		MENUISLAND_MD_PLUGIN_URL . 'block/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		MENUISLAND_MD_VERSION,
		true
	);

	register_block_type(
		MENUISLAND_MD_PLUGIN_DIR . 'block',
		array(
			'editor_script'   => 'menuisland-md-block-editor',
			'render_callback' => 'menuisland_md_render_block',
		)
	);
}
add_action( 'init', 'menuisland_md_register_block' );

/**
 * Renders the optional sticky floating "Guarda il Menù" button on the frontend.
 */
function menuisland_md_render_floating_button() {
	if ( is_admin() ) {
		return;
	}

	$opts = menuisland_md_get_options();
	if ( empty( $opts['floating_enable'] ) ) {
		return;
	}

	$url = menuisland_md_resolve_menu_url( $opts['menu_source'] );
	if ( '' === $url ) {
		return;
	}

	wp_enqueue_style( 'menuisland-md-frontend' );

	$pos_class   = 'left' === $opts['floating_pos'] ? 'is-left' : 'is-right';
	$scope_class = 'mobile' === $opts['floating_scope'] ? 'is-mobile-only' : '';
	$accent      = sanitize_hex_color( $opts['accent_color'] );
	$accent      = $accent ? $accent : '#9d4300';
	$label       = ! empty( $opts['button_label'] ) ? $opts['button_label'] : __( 'Guarda il Menù', 'menuisland-menu-digitale' );

	printf(
		'<a href="%1$s" target="_blank" rel="noopener noreferrer" class="menuisland-md-floating %2$s %3$s" style="--mi-accent:%4$s;" aria-label="%5$s"><span class="menuisland-md-floating-dot" aria-hidden="true"></span><span>%6$s</span></a>',
		esc_url( $url ),
		esc_attr( $pos_class ),
		esc_attr( $scope_class ),
		esc_attr( $accent ),
		esc_attr( $label ),
		esc_html( $label )
	);
}
add_action( 'wp_footer', 'menuisland_md_render_floating_button' );
