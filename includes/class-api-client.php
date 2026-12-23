<?php
namespace AstroWay\WPPlugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ApiClient {

	private string $api_key;
	private string $base;

	public function __construct( ?string $api_key = null ) {
		if ( null === $api_key ) {
			$api_key = Key::current();
		}
		$this->api_key = trim( $api_key );
		$this->base    = rtrim( ASTROWAY_API_BASE, '/' );
	}

	public function has_key(): bool {
		return '' !== $this->api_key && 0 === strpos( $this->api_key, 'aw_' );
	}

	/**
	 * The configured key when it looks like one, '' otherwise.
	 *
	 * PublicData needs the value itself, not a yes/no, and the rule for what
	 * counts as a key belongs in one place: the settings field takes free text
	 * and collects pasted URLs and dashboard labels as readily as keys.
	 */
	public function key(): string {
		return $this->has_key() ? $this->api_key : '';
	}

	/** Routes of the api's free set the keyed cards use: the site key opens them. */
	private const SITE_KEY_PATHS = [ '/retrograde-periods', '/moon-voc', '/planetary-hours', '/horoscope/yearly', '/horoscope/compatibility', '/chinese/zodiac/animal', '/planets', '/vedic/kundli', '/numerology/pythagorean/chart', '/vedic/dashas/vimshottari/maha', '/vedic/dashas/vimshottari/antar', '/vedic/varga/D9' ];

	/** Whether the sky cards can ask at all: the owner's key, or the site's own. */
	public function can_read_sky(): bool {
		return $this->has_key() || '' !== SiteKey::key();
	}

	/** Whether this route can be asked at all: the owner's key, or the site key where its set has the route. */
	public function can_read( string $path ): bool {
		return $this->has_key() || ( in_array( $path, self::SITE_KEY_PATHS, true ) && '' !== SiteKey::key() );
	}

	/** The site key for a free-set route when the owner has no key; '' otherwise. */
	private function site_key_for( string $path ): string {
		return ! $this->has_key() && in_array( $path, self::SITE_KEY_PATHS, true ) ? SiteKey::key() : '';
	}

	public function ping_health(): array {
		return $this->get( '/health' );
	}

	public function get_keys_me( bool $force_fresh = false ): array {
		$cache_key = 'keys_me_' . md5( $this->api_key );
		if ( ! $force_fresh ) {
			$cached = Cache::get( $cache_key );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}

		$response = $this->get( '/auth/keys/me' );

		// Block A not yet shipped — fall back to existing /v1/keys/usage
		if ( 404 === ( $response['status'] ?? 0 ) ) {
			$response = $this->fallback_keys_usage();
		}

		if ( 200 === ( $response['status'] ?? 0 ) ) {
			Cache::set( $cache_key, $response, Cache::TTL_KEYS_ME );
		}
		return $response;
	}

	private function fallback_keys_usage(): array {
		$resp = $this->get( '/keys/usage' );
		if ( 200 !== ( $resp['status'] ?? 0 ) ) {
			return $resp;
		}
		$usage            = $resp['data']['data'] ?? [];
		$resp['fallback'] = true;
		$resp['data']     = [
			'ok'   => true,
			'data' => [
				'plan'                      => $usage['plan'] ?? null,
				'rate_limit_per_min'        => $usage['rateLimit'] ?? null,
				'credits_used_this_period'  => $usage['usage']['month'] ?? null,
				'credits_total_this_period' => null,
				'credits_remaining'         => null,
				'period_end'                => null,
				'domain'                    => null,
				'status'                    => null,
			],
		];
		return $resp;
	}

	/**
	 * One call to any endpoint, for the generated shortcode registry.
	 *
	 * The registry knows 682 endpoints and needs no method of its own for each;
	 * what it needs is the transport, the headers and the error shape that the
	 * hand-written calls above already agree on.
	 *
	 * @since 1.2.0
	 *
	 * @param string $method GET or POST.
	 * @param string $path   Path under /v1, with a leading slash.
	 * @param array  $params Query for GET, JSON body for POST.
	 * @param string $lang   Language of the answer, sent as Accept-Language.
	 *                       The api reads that header on GET and POST alike and
	 *                       answers in Ukrainian, its source language, without it.
	 */
	public function call( string $method, string $path, array $params = [], string $lang = '' ): array {
		$site_key = $this->site_key_for( $path );
		if ( 'POST' !== strtoupper( $method ) ) {
			$result = $this->get( $path, $params, $lang, $site_key );
		} else {
			$response = wp_remote_post(
				$this->base . $path,
				[
					'timeout' => 10,
					'headers' => $this->headers( $lang, $site_key ) + [ 'Content-Type' => 'application/json' ],
					// An empty PHP array encodes as [], the api expects an object.
					'body'    => (string) wp_json_encode( $params ? $params : new \stdClass() ),
				]
			);
			$result = $this->normalize( $response );
		}
		if ( '' !== $site_key && in_array( (int) ( $result['status'] ?? 0 ), [ 401, 403 ], true ) ) {
			SiteKey::note( (int) $result['status'], (string) ( $result['data']['error']['code'] ?? '' ), $site_key );
		}
		return $result;
	}

	/**
	 * A call whose answer is remembered, and whose failure is remembered too.
	 *
	 * The second half is the half worth having. Without it an exhausted quota
	 * turns every page render into another request, which is exactly what keeps
	 * the quota exhausted instead of letting it recover.
	 *
	 * @since 1.3.0
	 *
	 * @param string $method GET or POST.
	 * @param string $path   Path under /v1, with a leading slash.
	 * @param array  $params Query for GET, JSON body for POST.
	 * @param int    $ttl    Seconds the answer stays true.
	 * @param string $prefix Cache key prefix, so two callers asking the same
	 *                       question with different lifetimes do not share one entry.
	 * @param string $lang   Language of the answer; part of the cache key.
	 * @return array|null The payload under `data`, or null when the call failed.
	 */
	public function cached_call( string $method, string $path, array $params, int $ttl, string $prefix = 'api_', string $lang = '' ): ?array {
		// Without a language the key is the one 1.5.5 wrote, so an upgrade does
		// not throw away every cached answer at once.
		$key    = $prefix . md5( $path . '|' . strtoupper( $method ) . '|' . (string) wp_json_encode( $params ) . ( '' !== $lang ? '|' . $lang : '' ) );
		$cached = Cache::get( $key );
		if ( is_array( $cached ) ) {
			PageCache::cap( $ttl );
			return $cached;
		}
		if ( false !== Cache::get( $key . '_neg' ) ) {
			PageCache::cap( PublicData::NEGATIVE_TTL );
			return null;
		}

		$response = $this->call( $method, $path, $params, $lang );
		$payload  = $response['data']['data'] ?? null;
		if ( 200 !== (int) ( $response['status'] ?? 0 ) || ! is_array( $payload ) ) {
			Cache::set( $key . '_neg', 'fail', PublicData::NEGATIVE_TTL );
			// A page cache must not keep the empty card longer than we wait to ask again.
			PageCache::cap( PublicData::NEGATIVE_TTL );
			return null;
		}

		Cache::set( $key, $payload, $ttl );
		PageCache::cap( $ttl );
		return $payload;
	}

	private function get( string $path, array $params = [], string $lang = '', string $site_key = '' ): array {
		$url = $this->base . $path;
		if ( ! empty( $params ) ) {
			// add_query_arg() leaves values raw: an & or # in a city would split the query. null and false were dropped before encoding and stay dropped.
			$url = add_query_arg( rawurlencode_deep( array_filter( $params, static fn( $v ) => null !== $v && false !== $v ) ), $url );
		}
		$response = wp_remote_get(
			$url,
			[
				'timeout' => 5,
				'headers' => $this->headers( $lang, $site_key ),
			]
		);
		return $this->normalize( $response );
	}

	private function headers( string $lang = '', string $site_key = '' ): array {
		$headers = [
			'Accept'              => 'application/json',
			'X-AstroWay-Site-URL' => home_url(),
		];
		if ( $this->has_key() ) {
			$headers['X-Api-Key'] = $this->api_key;
		} elseif ( '' !== $site_key ) {
			$headers['X-Api-Key'] = $site_key;
		}
		// A header rather than ?lang=: a GET route that validates its query
		// strictly would refuse a parameter it does not declare.
		if ( '' !== $lang ) {
			$headers['Accept-Language'] = $lang;
		}
		return $headers;
	}

	private function normalize( $response ): array {
		if ( is_wp_error( $response ) ) {
			return [
				'status' => 0,
				'error'  => $response->get_error_message(),
			];
		}
		$status  = (int) wp_remote_retrieve_response_code( $response );
		$body    = (string) wp_remote_retrieve_body( $response );
		$headers = wp_remote_retrieve_headers( $response );

		return [
			'status'      => $status,
			'data'        => json_decode( $body, true ),
			'retry_after' => 429 === $status ? (int) ( $headers['retry-after'] ?? 0 ) : null,
			'rate_limit'  => [
				'limit'     => (int) ( $headers['x-ratelimit-limit'] ?? 0 ),
				'remaining' => (int) ( $headers['x-ratelimit-remaining'] ?? 0 ),
			],
			'credits'     => [
				'used'      => (int) ( $headers['x-credits-used'] ?? 0 ),
				'remaining' => (int) ( $headers['x-credits-remaining'] ?? 0 ),
			],
		];
	}
}
