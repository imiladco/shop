<?php
namespace Cnckaran_Core\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کارت کسب‌وکار برای گوگل (JSON-LD)، فقط در صفحهٔ اصلی */
final class Schema {

	public static function print_head(): void {
		if ( is_front_page() && Store::ready() && Store::all()['schema'] ) {
			echo '<script type="application/ld+json">' . wp_json_encode( self::data(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n";
		}
	}

	public static function data(): array {
		$all    = Store::all();
		$phones = array_map( [ Store::class, 'url' ], Store::rows( 'phones' ) );
		$hours  = [];
		foreach ( array_keys( Store::DAYS ) as $i => $day ) {
			if ( $all['hours'][ $i ]['on'] ) {
				$hours[] = [ '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $day, 'opens' => $all['hours'][ $i ]['from'], 'closes' => $all['hours'][ $i ]['to'] ];
			}
		}

		return array_filter( [
			'@context'  => 'https://schema.org',
			'@type'     => 'Store',
			'name'      => $all['name'],
			'url'       => home_url( '/' ),
			'image'     => get_site_icon_url( 512 ),
			'telephone' => $phones ? substr( $phones[0], 4 ) : '',
			'email'     => $all['email'],
			'hasMap'    => $all['map'],
			'address'   => '' !== $all['address'] ? array_filter( [ '@type' => 'PostalAddress', 'streetAddress' => $all['address'], 'postalCode' => $all['postcode'], 'addressCountry' => 'IR' ] ) : [],
			'openingHoursSpecification' => $hours,
			'sameAs'    => array_map( [ Store::class, 'url' ], Store::rows( 'pages' ) ),
		] );
	}
}
