<?php
namespace Course\Wrap;
defined( 'ABSPATH' ) || exit;

final class Trace {
	private static $ms    = 0;
	private static $seen  = 0;
	private static $calls = 0;

	public static function add( $ms, $seen ) {
		self::$ms   += $ms;
		self::$seen += $seen;
		++self::$calls;
	}
	public static function report( $response ) {
		if ( self::$calls && defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			$metric = sprintf( 'wrap;dur=%.3F;desc="%d calls, %d products"', 
				self::$ms, self::$calls, self::$seen );
			$response->header( 'Server-Timing', $metric, false );
		}
		return $response;
	}
}
add_filter( 'rest_post_dispatch', array( Trace::class, 'report' ) );
