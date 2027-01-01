<?php
namespace AstroWay\WPPlugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Plugin {

	/**
	 * Locales accepted by api.astroway.info `/v1/horoscope/*` and `/v1/interpret/*`
	 * (Accept-Language Phase 6, shipped 2026-05-14 in api v2.30.0). Source of truth
	 * for plugin shortcode `lang=` attribute + Gutenberg block `lang` Inspector
	 * dropdown. Update this list when api expands locale coverage.
	 */
	public const SUPPORTED_LANGS = [
		'uk',
		'en',
		'de',
		'ru',
		'pl',
		'es',
		'pt',
		'fr',
		'it',
		'nl',
		'cs',
		'ro',
		'hu',
		'el',
		'tr',
		'ar',
		'hi',
		'ja',
		'ko',
		'vi',
		'id',
	];

	/**
	 * Map WP locale (`uk_UA`, `de_DE`, `pt_BR`, ...) to api short code (`uk`, `de`, `pt`).
	 * A language the api does not speak gets English: a Lithuanian or Swedish
	 * site reads English far more readily than Ukrainian, the api's source.
	 */
	public static function normalize_locale( string $wp_locale ): string {
		$short = strtolower( substr( $wp_locale, 0, 2 ) );
		return in_array( $short, self::SUPPORTED_LANGS, true ) ? $short : 'en';
	}

	/**
	 * Language to ask the api for: an explicit override when it names a supported
	 * language, the site language otherwise. Every request must carry it, because
	 * without `lang` the api answers in Ukrainian, its source language.
	 */
	public static function resolve_lang( $raw ): string {
		$raw = strtolower( trim( (string) $raw ) );
		if ( '' !== $raw && in_array( $raw, self::SUPPORTED_LANGS, true ) ) {
			return $raw;
		}
		return self::normalize_locale( get_locale() );
	}

	/**
	 * Name the plugin in every request to api.astroway.info, so the api can tell
	 * it apart from any other wp_remote_get() on the same site.
	 */
	public static function http_args( $args, $url ): array {
		$args = (array) $args;
		if ( 'api.astroway.info' === wp_parse_url( (string) $url, PHP_URL_HOST ) ) {
			$version            = defined( 'ASTROWAY_WP_PLUGIN_VERSION' ) ? ASTROWAY_WP_PLUGIN_VERSION : '0';
			$args['user-agent'] = 'AstroWay-WP/' . $version . '; ' . home_url();
		}
		return $args;
	}

	public const SITE_LANGS_TRANSIENT = 'astroway_site_langs';

	/**
	 * Link to api.astroway.info in the admin's own language. Site pages carry a
	 * /<lang>/ prefix (none for uk, the source language), dashboard pages ?lang=,
	 * and a language the site does not speak gets English rather than Ukrainian.
	 */
	public static function api_url( string $path, array $args = [] ): string {
		$lang = strtolower( substr( (string) get_user_locale(), 0, 2 ) );
		if ( ! in_array( $lang, self::site_langs(), true ) ) {
			$lang = 'en';
		}
		if ( 0 === strpos( $path, '/dashboard' ) ) {
			$args['lang'] = $lang;
		} elseif ( 'uk' !== $lang ) {
			$path = '/' . $lang . $path;
		}
		$url = 'https://api.astroway.info' . $path;
		return $args ? add_query_arg( $args, $url ) : $url;
	}

	/**
	 * Languages the api site and dashboard are published in, cached for a day.
	 * A failed fetch is cached for an hour as uk and en, so an api under load is
	 * not asked again on every admin page.
	 */
	private static function site_langs(): array {
		$cached = get_transient( self::SITE_LANGS_TRANSIENT );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$langs    = [];
		$response = wp_remote_get( 'https://api.astroway.info/v1/i18n/languages/public', [ 'timeout' => 3 ] );
		if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
			$body = json_decode( wp_remote_retrieve_body( $response ), true );
			foreach ( (array) ( $body['data']['languages'] ?? [] ) as $row ) {
				if ( is_array( $row ) && isset( $row['code'] ) && preg_match( '/^[a-z]{2}$/', (string) $row['code'] ) ) {
					$langs[] = (string) $row['code'];
				}
			}
		}
		if ( $langs ) {
			set_transient( self::SITE_LANGS_TRANSIENT, $langs, DAY_IN_SECONDS );
			return $langs;
		}
		$langs = [ 'uk', 'en' ];
		set_transient( self::SITE_LANGS_TRANSIENT, $langs, HOUR_IN_SECONDS );
		return $langs;
	}

	/**
	 * Our own translations, under a wp.org language pack when the site has one.
	 * WordPress loads only the pack, which lags behind each release, so strings
	 * newer than its last import came out in English among translated ones. The
	 * pack keeps its strings; ours fills what it lacks.
	 *
	 * @param string $locale The locale switched to, on change_locale.
	 */
	public static function load_translations( $locale = '' ): void {
		$locale = is_string( $locale ) && '' !== $locale ? $locale : determine_locale();
		load_plugin_textdomain( 'astroway', false, dirname( plugin_basename( ASTROWAY_WP_PLUGIN_FILE ) ) . '/languages' );
		$mofile = ASTROWAY_WP_PLUGIN_DIR . 'languages/astroway-' . $locale . '.mo';
		if ( is_readable( $mofile ) ) {
			load_textdomain( 'astroway', $mofile, $locale );
		}
	}

	public static function boot(): void {
		// WP 4.6+ auto-loads textdomain from /languages when slug matches; no manual call needed for wp.org-hosted plugins.

		/**
		 * Fires after core plugin classes are loaded but before any registration.
		 * Addons should hook here to set up their own state.
		 *
		 * @since 0.6.0
		 */
		do_action( 'astroway_init' );

		Shortcodes::register();
		// After the hand-written ones, so a generated name can never take the
		// place of a purpose-built card.
		GeneratedRegistry::register();
		Blocks::register();
		Admin::register();
		PageBuilder::register();
		if ( class_exists( __NAMESPACE__ . '\\AdminExtras' ) ) {
			AdminExtras::register();
		}
		// Guard later-version dependencies: a partial ZIP missing the Updater
		// class (e.g. a hotfix shipped before Channel B classes land in the
		// public repo) must still load cleanly.
		if ( class_exists( __NAMESPACE__ . '\\Updater' ) ) {
			Updater::boot();
		}
		if ( class_exists( __NAMESPACE__ . '\\Digest' ) ) {
			Digest::register();
		}
		SiteKey::register();
		Connect::register();
		Form::register();
		Atlas::register();
		PageCache::register();
		TarotReading::register();
		// Each adapter only hooks its builder's actions; its builder classes load from there.
		if ( class_exists( __NAMESPACE__ . '\\Builders\\Elementor' ) ) {
			Builders\Elementor::register();
		}
		if ( class_exists( __NAMESPACE__ . '\\Builders\\Beaver' ) ) {
			Builders\Beaver::register();
		}
		if ( class_exists( __NAMESPACE__ . '\\Builders\\WpBakery' ) ) {
			Builders\WpBakery::register();
		}

		add_filter( 'http_request_args', [ __CLASS__, 'http_args' ], 10, 2 );
		add_action( 'init', [ __CLASS__, 'register_frontend_assets' ] );
		add_filter( 'pre_do_shortcode_tag', [ UI::class, 'shortcode_start' ], PHP_INT_MAX, 3 );
		add_filter( 'do_shortcode_tag', [ UI::class, 'shortcode_end' ], 10, 2 );
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_frontend' ] );
		add_action( 'enqueue_block_assets', [ __CLASS__, 'enqueue_editor_canvas' ] );
		add_action( 'admin_notices', [ __CLASS__, 'maybe_activation_notice' ] );
		add_action( 'admin_notices', [ __CLASS__, 'maybe_review_prompt' ] );
		add_action( 'admin_notices', [ __CLASS__, 'maybe_rate_limit_notice' ] );
		add_action( 'admin_notices', [ __CLASS__, 'maybe_key_lost_notice' ] );
		add_action( 'wp_ajax_astroway_dismiss_activation_notice', [ __CLASS__, 'dismiss_activation_notice' ] );
		add_action( 'wp_ajax_astroway_dismiss_review_prompt', [ __CLASS__, 'dismiss_review_prompt' ] );
		add_action( 'wp_ajax_astroway_dismiss_rate_limit_notice', [ __CLASS__, 'dismiss_rate_limit_notice' ] );
		add_action( 'wp_ajax_astroway_review_prompt_done', [ __CLASS__, 'review_prompt_done' ] );
	}

	public const STYLE_HANDLE = 'astroway-widgets';
	public const EMBED_HANDLE = 'astroway-embed';
	public const UI_HANDLE    = 'astroway-ui';
	public const TAROT_HANDLE = 'astroway-tarot';

	/** Marks the document as scripted before any card paints, see UI::tabs(). */
	private const JS_FLAG = 'document.documentElement.classList.add("astroway-js");';

	/**
	 * Shortcodes and blocks that always draw a frame, whatever the render mode.
	 * Pages carrying one get the frame listener in the head, see enqueue_frontend().
	 */
	private const FRAMED_TAGS = 'natal|kundli|transit|transit_timeline|panchang|numerology|mini_chart|monthly_forecast';

	/**
	 * Registered for everyone, enqueued only where a widget renders. Before
	 * 1.5.6 the stylesheet was on every page of every site with the plugin
	 * active, widget or not.
	 */
	public static function register_frontend_assets(): void {
		wp_register_style(
			self::STYLE_HANDLE,
			ASTROWAY_WP_PLUGIN_URL . 'assets/css/astroway-widgets.css',
			[],
			ASTROWAY_WP_PLUGIN_VERSION
		);
		wp_register_script(
			self::EMBED_HANDLE,
			ASTROWAY_WP_PLUGIN_URL . 'assets/js/astroway-embed.js',
			[],
			ASTROWAY_WP_PLUGIN_VERSION,
			[
				'strategy'  => 'defer',
				'in_footer' => false,
			]
		);
		// Kept inline and ahead of the file: a frame served from the browser
		// cache can post its height before a deferred script has run, and a
		// message nobody listens for is gone.
		wp_add_inline_script(
			self::EMBED_HANDLE,
			'window.astrowayEmbedQueue=[];window.addEventListener("message",function(e){var q=window.astrowayEmbedQueue;if(q&&e.data&&"astroway-embed"===e.data.source){q.push(e);}});',
			'before'
		);
		wp_register_script(
			self::UI_HANDLE,
			ASTROWAY_WP_PLUGIN_URL . 'assets/js/astroway-ui.js',
			[],
			ASTROWAY_WP_PLUGIN_VERSION,
			[
				'strategy'  => 'defer',
				'in_footer' => false,
			]
		);
		wp_add_inline_script( self::UI_HANDLE, self::JS_FLAG, 'before' );
		// Enqueued only by a spread that lies face down or asks for its reading.
		wp_register_script(
			self::TAROT_HANDLE,
			ASTROWAY_WP_PLUGIN_URL . 'assets/js/astroway-tarot.js',
			[],
			ASTROWAY_WP_PLUGIN_VERSION,
			[
				'strategy'  => 'defer',
				'in_footer' => true,
			]
		);
	}

	/** Asked for by a render that ran before wp_enqueue_scripts. */
	private static bool $wants_styles = false;
	private static bool $wants_embed  = false;
	private static bool $wants_ui     = false;
	private static bool $flag_printed = false;

	/**
	 * Called by every render path.
	 *
	 * A block theme renders the page before wp_head. Enqueued right there, the
	 * sheet would print ahead of the theme's global styles and lose every tie
	 * to them, the card margins among them, so it is only noted and enqueued
	 * in enqueue_frontend(), in the place it has always printed. A classic
	 * theme renders after wp_head, and WordPress prints the late sheet in the
	 * footer.
	 */
	public static function use_styles(): void {
		if ( function_exists( 'did_action' ) && ! did_action( 'wp_enqueue_scripts' ) ) {
			self::$wants_styles = true;
			return;
		}
		if ( function_exists( 'wp_enqueue_style' ) ) {
			wp_enqueue_style( self::STYLE_HANDLE );
		}
	}

	/** Called wherever a frame is rendered. Same timing as use_styles(). */
	public static function use_embed_script(): void {
		if ( function_exists( 'did_action' ) && ! did_action( 'wp_enqueue_scripts' ) ) {
			self::$wants_embed = true;
			return;
		}
		if ( function_exists( 'wp_enqueue_script' ) ) {
			wp_enqueue_script( self::EMBED_HANDLE );
		}
	}

	/**
	 * Called by every component that needs the script: tabs, filters, table
	 * scroll hints.
	 *
	 * Returns markup to print in front of the component. Empty, except when the
	 * page is already past wp_head (a classic theme printing content): the
	 * script then lands in the footer, and the flag that lets CSS draw the
	 * tabbed state has to be set inline, before the component paints, or the
	 * reader sees every panel stacked and then watches them collapse.
	 *
	 * @since 2.0.0
	 */
	public static function use_ui_script(): string {
		if ( function_exists( 'did_action' ) && ! did_action( 'wp_enqueue_scripts' ) ) {
			self::$wants_ui = true;
			return '';
		}
		if ( ! function_exists( 'wp_enqueue_script' ) ) {
			return '';
		}
		wp_enqueue_script( self::UI_HANDLE );
		if ( self::$flag_printed || ! function_exists( 'did_action' ) || ! did_action( 'wp_head' ) || ! function_exists( 'wp_get_inline_script_tag' ) ) {
			return '';
		}
		if ( function_exists( 'wp_script_is' ) && wp_script_is( self::UI_HANDLE, 'done' ) ) {
			return '';
		}
		self::$flag_printed = true;
		return wp_get_inline_script_tag( self::JS_FLAG );
	}

	/**
	 * Early enqueue, so a classic theme gets the stylesheet in the head and the
	 * page does not flash unstyled cards. Only for a single post or page whose
	 * content can be read before rendering; widgets anywhere else (a sidebar, a
	 * template part, an archive) are still covered by the enqueue at render.
	 */
	public static function enqueue_frontend(): void {
		$styles = self::$wants_styles;
		$embed  = self::$wants_embed;

		$post = is_singular() ? get_queried_object() : null;
		if ( $post instanceof \WP_Post ) {
			$content = (string) $post->post_content;
			// Page builders keep the layout in post meta; Divi and WPBakery write
			// post_content and are covered above.
			$builder = [];
			foreach ( self::BUILDER_META as $meta_key ) {
				$builder[] = get_post_meta( $post->ID, $meta_key, true );
			}
			$elementor = (string) get_post_meta( $post->ID, '_elementor_data', true );
			$styles    = $styles || self::content_has_widget( $content ) || self::builder_has_widget( $builder );
			$embed     = $embed || self::content_has_frame( $content ) || 1 === preg_match( '/"widgetType":\s*"astroway-natal"/', $elementor );
		}

		/**
		 * Whether to load the widget stylesheet in the head of this page.
		 *
		 * A widget found in the post content loads it here. A theme template or
		 * a sidebar that calls do_shortcode() is invisible at this point, and the
		 * stylesheet then arrives with the footer, after the card has painted
		 * unstyled. Return true for such pages.
		 *
		 * @since 1.5.6
		 *
		 * @param bool $styles Whether the page content carries one of our widgets.
		 */
		$styles = (bool) apply_filters( 'astroway_load_styles', $styles );

		if ( $styles ) {
			wp_enqueue_style( self::STYLE_HANDLE );
		}
		// In the head along with the sheet, so the flag is set before any card.
		if ( $styles || self::$wants_ui ) {
			wp_enqueue_script( self::UI_HANDLE );
		}
		if ( $embed ) {
			wp_enqueue_script( self::EMBED_HANDLE );
		}
	}

	/** Meta keys that hold a page builder's layout: Elementor, Beaver Builder, Bricks, Oxygen. */
	private const BUILDER_META = [ '_elementor_data', '_fl_builder_data', '_bricks_page_content_2', 'ct_builder_json', 'ct_builder_shortcodes' ];

	/**
	 * Whether a page builder's stored layout carries one of our widgets.
	 *
	 * @param array $values Meta values as get_post_meta() returns them: strings, or arrays of nodes.
	 */
	public static function builder_has_widget( array $values ): bool {
		foreach ( $values as $value ) {
			if ( empty( $value ) ) {
				continue;
			}
			$text = is_string( $value ) ? $value : (string) wp_json_encode( $value );
			if ( false !== strpos( $text, '[astroway_' ) || 1 === preg_match( '/"(?:widgetType|type)":\s*"astroway-/', $text ) ) {
				return true;
			}
		}
		return false;
	}

	/** Whether content carries any shortcode or block of ours, the generated ones included. */
	public static function content_has_widget( string $content ): bool {
		return false !== strpos( $content, '[astroway_' ) || false !== strpos( $content, '<!-- wp:astroway/' );
	}

	/** Whether content carries a widget that always renders a frame. */
	public static function content_has_frame( string $content ): bool {
		$tags   = self::FRAMED_TAGS;
		$blocks = str_replace( [ '_', 'natal' ], [ '-', 'natal-chart' ], $tags );
		return 1 === preg_match( '/\[astroway_(?:' . $tags . ')[\s\]]/', $content )
			|| 1 === preg_match( '#<!-- wp:astroway/(?:' . $blocks . ')[\s/]#', $content );
	}

	/**
	 * The editor draws blocks in an iframe, which `wp_enqueue_scripts` never
	 * reaches, so the preview showed the cards unstyled. `enqueue_block_assets`
	 * is the hook that document reads; the front end is served above already,
	 * hence the admin check rather than a second enqueue for everyone.
	 */
	public static function enqueue_editor_canvas(): void {
		if ( ! is_admin() ) {
			return;
		}
		if ( ! wp_style_is( self::STYLE_HANDLE, 'registered' ) ) {
			self::register_frontend_assets();
		}
		wp_enqueue_style( self::STYLE_HANDLE );
	}

	public const SUPPORT_URL = 'https://wordpress.org/support/plugin/astroway/';
	public const REVIEW_URL  = 'https://wordpress.org/support/plugin/astroway/reviews/#new-post';

	/** Per-user state of our own notices: when each may come back, or never. */
	private const NOTICE_STATE_META = 'astroway_notice_state';

	/** Old one-way flags, kept working: a dismissal from before this release stays a dismissal. */
	private const LEGACY_NOTICE_FLAGS = [
		'activation' => 'astroway_notice_dismissed',
		'review'     => 'astroway_review_prompt_dismissed',
		'rate_limit' => 'astroway_rl_notice_dismissed', // The name 1.x wrote.
	];

	private static function notice_state( string $key ): array {
		$all = get_user_meta( get_current_user_id(), self::NOTICE_STATE_META, true );
		$all = is_array( $all ) ? $all : [];
		return isset( $all[ $key ] ) && is_array( $all[ $key ] ) ? $all[ $key ] : [];
	}

	/**
	 * Closing a notice is a "not now", not a "never": it comes back after the
	 * snooze runs out. Only an explicit answer from the user ends it for good.
	 */
	private static function notice_hidden( string $key ): bool {
		if ( isset( self::LEGACY_NOTICE_FLAGS[ $key ] ) && get_user_meta( get_current_user_id(), self::LEGACY_NOTICE_FLAGS[ $key ], true ) ) {
			return true;
		}
		$state = self::notice_state( $key );
		if ( ! empty( $state['done'] ) ) {
			return true;
		}
		return isset( $state['until'] ) && time() < (int) $state['until'];
	}

	private static function set_notice_state( string $key, array $state ): void {
		$all         = get_user_meta( get_current_user_id(), self::NOTICE_STATE_META, true );
		$all         = is_array( $all ) ? $all : [];
		$all[ $key ] = $state;
		update_user_meta( get_current_user_id(), self::NOTICE_STATE_META, $all );
	}

	/** The close button we draw ourselves, so it is there whatever core does. */
	private static function notice_close_button( string $url, string $label ): string {
		return sprintf(
			'<button type="button" class="astroway-notice-close" data-astroway-url="%s" aria-label="%s"><span aria-hidden="true">&times;</span></button>',
			esc_url( $url ),
			esc_attr( $label )
		);
	}

	/** Shared styling and behaviour of the close and answer buttons. */
	private static function notice_script(): string {
		$css = '.astroway-notice-close{position:absolute;top:8px;right:6px;width:28px;height:28px;padding:0;border:0;background:none;cursor:pointer;color:#787169;font-size:20px;line-height:1;border-radius:4px}'
			. '.astroway-notice-close:hover{color:#1a1815;background:rgba(0,0,0,.05)}'
			. '.astroway-notice-close:focus{outline:2px solid #f0b429;outline-offset:1px}';
		$js  = '(function(){var n=document.currentScript&&document.currentScript.parentNode;if(!n)return;'
			. 'n.addEventListener("click",function(e){var b=e.target.closest("[data-astroway-url]");if(!b||!n.contains(b))return;'
			. 'if(b.tagName==="BUTTON"){e.preventDefault();}'
			. 'var url=b.getAttribute("data-astroway-url");if(url){fetch(url,{credentials:"same-origin"});}'
			. 'if(b.tagName==="BUTTON"){n.style.display="none";}},true);})();';
		return '<style>' . $css . '</style><script>' . $js . '</script>';
	}

	/**
	 * Our notices belong on our own screens. Without this check they surface on
	 * every admin page, including other plugins' settings.
	 *
	 * @param bool $allow_plugins_list Also allow the Plugins list screen.
	 */
	private static function is_own_screen( bool $allow_plugins_list = false ): bool {
		if ( ! function_exists( 'get_current_screen' ) ) {
			return false;
		}
		$screen = get_current_screen();
		if ( ! $screen instanceof \WP_Screen ) {
			return false;
		}
		if ( $allow_plugins_list && 'plugins' === $screen->base ) {
			return true;
		}
		return false !== strpos( (string) $screen->id, Admin::PAGE_SLUG );
	}

	public static function maybe_activation_notice(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! self::is_own_screen( true ) ) {
			return;
		}
		if ( self::notice_hidden( 'activation' ) ) {
			return;
		}

		$dismiss_url  = wp_nonce_url(
			admin_url( 'admin-ajax.php?action=astroway_dismiss_activation_notice' ),
			'astroway_dismiss_activation_notice'
		);
		$settings_url = admin_url( 'admin.php?page=' . Admin::PAGE_SLUG );
		$signup_url   = self::api_url( '/dashboard/sign-up', [ 'source' => 'wp_plugin' ] );

		$star_svg = '<svg viewBox="0 0 20 20" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M10 1.5l2.36 5.34 5.83.55-4.4 3.85 1.31 5.71L10 13.93l-5.1 2.92 1.31-5.71-4.4-3.85 5.83-.55L10 1.5z"/></svg>';
		?>
		<div class="notice astroway-activation-notice">
			<?php echo self::notice_close_button( $dismiss_url, esc_html__( 'Hide for now', 'astroway' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_* above ?>
			<style>
				.astroway-activation-notice{position:relative;border-left:0;padding:14px 12px 14px 18px;background:#fff;display:flex;align-items:center;gap:16px;box-shadow:0 1px 1px rgba(0,0,0,.04)}
				.astroway-activation-notice .awn-mark{flex:0 0 auto;width:46px;height:46px;border-radius:50%;background:radial-gradient(circle at 30% 25%, #1d1c24 0%, #0a0a10 75%);display:flex;align-items:center;justify-content:center;box-shadow:inset 0 0 0 1px rgba(240,180,41,.35), 0 0 18px rgba(240,180,41,.18)}
				.astroway-activation-notice .awn-mark svg{width:24px;height:24px;color:#f0b429;filter:drop-shadow(0 0 4px rgba(240,180,41,.5))}
				.astroway-activation-notice .awn-text{flex:1 1 auto;min-width:0}
				.astroway-activation-notice .awn-title{margin:0 0 2px;font-size:14px;font-weight:600;color:#1a1815;line-height:1.3}
				.astroway-activation-notice .awn-desc{margin:0;font-size:13px;color:#4a4640;line-height:1.45}
				.astroway-activation-notice .awn-actions{flex:0 0 auto;display:flex;align-items:center;gap:8px;margin-right:24px}
				.astroway-activation-notice .awn-btn{display:inline-flex;align-items:center;height:30px;padding:0 14px;border-radius:4px;font-size:13px;line-height:30px;text-decoration:none;font-weight:500;border:1px solid transparent;white-space:nowrap}
				.astroway-activation-notice .awn-btn-primary{background:#f0b429;color:#1a1815;border-color:#b88419}
				.astroway-activation-notice .awn-btn-primary:hover{background:#ffd773;color:#1a1815}
				.astroway-activation-notice .awn-btn-secondary{background:transparent;color:#b88419;border-color:#d9d3c2}
				.astroway-activation-notice .awn-btn-secondary:hover{border-color:#f0b429;color:#b88419}
				.astroway-activation-notice .awn-btn:focus{box-shadow:0 0 0 2px rgba(240,180,41,.4);outline:none}
				@media (max-width:782px){.astroway-activation-notice{flex-wrap:wrap}.astroway-activation-notice .awn-actions{flex-wrap:wrap;margin-right:0;width:100%;margin-top:6px}}
			</style>
			<div class="awn-mark"><?php echo $star_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup ?></div>
			<div class="awn-text">
				<p class="awn-title"><?php esc_html_e( 'AstroWay is active', 'astroway' ); ?></p>
				<p class="awn-desc"><?php esc_html_e( 'Shortcodes work without an API key. Widgets your server renders into the page draw on your site\'s allowance of 300 requests an hour; widgets that fall back to a frame draw on each visitor\'s own 30. For higher limits and Pro features, get a free API key.', 'astroway' ); ?></p>
			</div>
			<div class="awn-actions">
				<a href="<?php echo esc_url( $signup_url ); ?>" target="_blank" rel="noopener" class="awn-btn awn-btn-primary">
					<?php esc_html_e( 'Get free API key', 'astroway' ); ?>
				</a>
				<a href="<?php echo esc_url( $settings_url ); ?>" class="awn-btn awn-btn-secondary">
					<?php esc_html_e( 'Open Settings', 'astroway' ); ?>
				</a>
			</div>
			<?php echo self::notice_script(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup ?>
		</div>
		<?php
	}

	public static function dismiss_activation_notice(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		check_admin_referer( 'astroway_dismiss_activation_notice' );
		self::set_notice_state( 'activation', [ 'until' => time() + 60 * DAY_IN_SECONDS ] );
		wp_send_json_success();
	}

	/**
	 * Show a review prompt 14 days after activation, on our own screens and the
	 * Plugins list: most owners set the widgets up once and never open our pages
	 * again. Closing it hides it for 90 days, "I already left one" for good.
	 */
	public static function maybe_review_prompt(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! self::is_own_screen( true ) ) {
			return;
		}
		if ( self::notice_hidden( 'review' ) ) {
			return;
		}
		$activated_at = (int) get_option( 'astroway_activated_at', 0 );
		if ( $activated_at <= 0 ) {
			return;
		}
		if ( ( time() - $activated_at ) < 14 * DAY_IN_SECONDS ) {
			return;
		}

		$dismiss_url = wp_nonce_url(
			admin_url( 'admin-ajax.php?action=astroway_dismiss_review_prompt' ),
			'astroway_dismiss_review_prompt'
		);
		$done_url    = wp_nonce_url(
			admin_url( 'admin-ajax.php?action=astroway_review_prompt_done' ),
			'astroway_review_prompt_done'
		);
		$review_url  = self::REVIEW_URL;
		?>
		<div class="notice astroway-review-prompt">
			<?php echo self::notice_close_button( $dismiss_url, esc_html__( 'Hide for now', 'astroway' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_* above ?>
			<style>
				.astroway-review-prompt{position:relative;border-left:0;padding:14px 12px 14px 18px;background:#fff;display:flex;align-items:center;gap:16px;box-shadow:0 1px 1px rgba(0,0,0,.04)}
				.astroway-review-prompt .arp-btn-secondary{background:transparent;color:#4a4640;border-color:#d9d3c2;cursor:pointer;font-family:inherit}
				.astroway-review-prompt .arp-btn-secondary:hover{border-color:#f0b429;color:#1a1815}
				.astroway-review-prompt .arp-mark{flex:0 0 auto;width:46px;height:46px;border-radius:50%;overflow:hidden;box-shadow:0 0 0 1px rgba(240,180,41,.25), 0 0 18px rgba(240,180,41,.18)}
					.astroway-review-prompt .arp-mark img{width:100%;height:100%;display:block;object-fit:cover}
				.astroway-review-prompt .arp-text{flex:1 1 auto;min-width:0}
				.astroway-review-prompt .arp-title{margin:0 0 2px;font-size:14px;font-weight:600;color:#1a1815;line-height:1.3}
				.astroway-review-prompt .arp-desc{margin:0;font-size:13px;color:#4a4640;line-height:1.45}
				.astroway-review-prompt .arp-actions{flex:0 0 auto;display:flex;align-items:center;gap:8px;margin-right:24px}
				.astroway-review-prompt .arp-btn{display:inline-flex;align-items:center;height:30px;padding:0 14px;border-radius:4px;font-size:13px;line-height:30px;text-decoration:none;font-weight:500;border:1px solid transparent;white-space:nowrap}
				.astroway-review-prompt .arp-btn-primary{background:#f0b429;color:#1a1815;border-color:#b88419}
				.astroway-review-prompt .arp-btn-primary:hover{background:#ffd773;color:#1a1815}
				@media (max-width:782px){.astroway-review-prompt{flex-wrap:wrap}.astroway-review-prompt .arp-actions{margin-right:30px;width:100%;margin-top:6px}}
			</style>
			<div class="arp-mark"><img src="<?php echo esc_url( ASTROWAY_WP_PLUGIN_URL . 'assets/img/logo-owl-moon.png' ); ?>" alt="" width="46" height="46"></div>
			<div class="arp-text">
				<p class="arp-title"><?php esc_html_e( 'Enjoying AstroWay?', 'astroway' ); ?></p>
				<p class="arp-desc"><?php esc_html_e( 'A short review on wordpress.org helps other site owners discover the plugin, and tells us what to build next.', 'astroway' ); ?></p>
			</div>
			<div class="arp-actions">
				<a href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener" class="arp-btn arp-btn-primary" data-astroway-url="<?php echo esc_url( $dismiss_url ); ?>">
					<?php esc_html_e( 'Leave a review', 'astroway' ); ?>
				</a>
				<button type="button" class="arp-btn arp-btn-secondary" data-astroway-url="<?php echo esc_url( $done_url ); ?>">
					<?php esc_html_e( 'I already left one', 'astroway' ); ?>
				</button>
			</div>
			<?php echo self::notice_script(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup ?>
		</div>
		<?php
	}

	public static function dismiss_review_prompt(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		check_admin_referer( 'astroway_dismiss_review_prompt' );
		self::set_notice_state( 'review', [ 'until' => time() + 90 * DAY_IN_SECONDS ] );
		wp_send_json_success();
	}

	/**
	 * Show a notice when shortcodes are being hidden because the anonymous tier
	 * is exhausted. The probe below sets `astroway_rate_limit_hit_at` when this
	 * server's own quota runs out; we display the notice for 24h after the most
	 * recent hit, dismissible per-user. Visitors are unaffected either way:
	 * their iframes count against their own IP quota.
	 */
	public static function maybe_rate_limit_notice(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! self::is_own_screen() ) {
			return;
		}
		if ( self::notice_hidden( 'rate_limit' ) ) {
			return;
		}

		// The probe lives here now: it measures this server's quota, which is
		// what the site owner needs to know, and it costs one request per 5 min
		// instead of one per front-end render.
		PublicClient::rate_limit_active();

		$hit_at = (int) get_option( 'astroway_rate_limit_hit_at', 0 );
		if ( 0 === $hit_at || ( time() - $hit_at ) > DAY_IN_SECONDS ) {
			return;
		}

		$dismiss_url = wp_nonce_url(
			admin_url( 'admin-ajax.php?action=astroway_dismiss_rate_limit_notice' ),
			'astroway_dismiss_rate_limit_notice'
		);
		$signup_url  = self::api_url( '/dashboard/sign-up', [ 'source' => 'wp_plugin_rl' ] );
		?>
		<div class="notice notice-warning astroway-rl-notice" style="position:relative;">
			<?php echo self::notice_close_button( $dismiss_url, esc_html__( 'Hide for now', 'astroway' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_* above ?>
			<p style="padding-right:28px;">
				<strong><?php esc_html_e( 'This server has used up its anonymous AstroWay quota:', 'astroway' ); ?></strong>
				<?php esc_html_e( 'the free tier allows this site 300 requests an hour. Until the hour resets, widgets that would have been rendered into the page fall back to a frame loaded by the visitor\'s own browser, and preview and admin calls from this server will fail. Add a free API key to lift the limit and get 10,000 credits/month plus 60 req/min.', 'astroway' ); ?>
				<a href="<?php echo esc_url( $signup_url ); ?>" target="_blank" rel="noopener" class="button button-primary" style="margin-left:8px;"><?php esc_html_e( 'Get free API key', 'astroway' ); ?></a>
			</p>
			<?php echo self::notice_script(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup ?>
		</div>
		<?php
	}

	/**
	 * The saved key was sealed under salts this site no longer has. The plugin
	 * carries on without it, which is exactly why it has to be said: nothing on
	 * the front end breaks loudly enough for anyone to notice otherwise.
	 */
	public static function maybe_key_lost_notice(): void {
		if ( ! current_user_can( 'manage_options' ) || ! self::is_own_screen( true ) || ! Key::is_lost() ) {
			return;
		}
		// The key page says it in the key panel itself, where the fix is.
		$screen = get_current_screen();
		if ( $screen instanceof \WP_Screen && 'toplevel_page_' . Admin::PAGE_API_KEY === $screen->id ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'AstroWay can no longer read the saved API key: the security keys in wp-config.php have changed since it was saved. Widgets keep working without it.', 'astroway' ),
			esc_url( admin_url( 'admin.php?page=' . Admin::PAGE_API_KEY ) ),
			esc_html__( 'Paste the key again', 'astroway' )
		);
	}

	public static function dismiss_rate_limit_notice(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		check_admin_referer( 'astroway_dismiss_rate_limit_notice' );
		// Short, because the quota wall is a fact about today, not a preference.
		self::set_notice_state( 'rate_limit', [ 'until' => time() + 7 * DAY_IN_SECONDS ] );
		wp_send_json_success();
	}

	/**
	 * "I already left one" ends the ask for good. There is no way to check it:
	 * wordpress.org publishes reviews, not who wrote them, and matching a
	 * WordPress user to a wp.org account would be a guess. So it is taken at
	 * face value, which costs us nothing and spares an honest user the nagging.
	 */
	public static function review_prompt_done(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		check_admin_referer( 'astroway_review_prompt_done' );
		self::set_notice_state( 'review', [ 'done' => 1 ] );
		wp_send_json_success();
	}

	public static function activate(): void {
		if ( false === get_option( 'astroway_activated_at' ) ) {
			update_option( 'astroway_activated_at', time() );
		}
		SiteKey::schedule();
	}

	public static function deactivate(): void {
		// Per-user dismiss flag intentionally kept across deactivation cycles.
		// The digest tick is not: a deactivated plugin that keeps a cron entry
		// leaves WordPress firing an action nothing listens to.
		if ( class_exists( __NAMESPACE__ . '\\Digest' ) ) {
			wp_clear_scheduled_hook( Digest::EVENT );
		}
		wp_clear_scheduled_hook( SiteKey::EVENT );
	}
}
