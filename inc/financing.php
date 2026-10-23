<?php
/**
 * Financing calculator: product ranges, terms, default APR and scheduled
 * rate rules ("0% APR from Mar 1 to Mar 30").
 *
 * Everything the calculator needs is passed to the front end as one JSON
 * config on the component itself, so the block is self-contained and can be
 * dropped anywhere with the [dns_v4_financing] shortcode (and later ported
 * to the v1–v3 themes as a reusable block).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default product tabs (each dealer edits these).
 *
 * @return array[]
 */
function dns_v4_finance_default_products() {
	return array(
		array( 'label' => __( 'Hot Tub', 'dns-theme-v4' ), 'min' => 3000, 'max' => 30000, 'default' => 12000, 'step' => 500, 'interest' => 'Hot Tubs' ),
		array( 'label' => __( 'Swim Spa', 'dns-theme-v4' ), 'min' => 15000, 'max' => 70000, 'default' => 40000, 'step' => 1000, 'interest' => 'Swim Spas' ),
		array( 'label' => __( 'Sauna', 'dns-theme-v4' ), 'min' => 4000, 'max' => 25000, 'default' => 9000, 'step' => 500, 'interest' => 'Saunas' ),
		array( 'label' => __( 'Cold Plunge', 'dns-theme-v4' ), 'min' => 3000, 'max' => 15000, 'default' => 7000, 'step' => 250, 'interest' => 'Cold Plunge' ),
	);
}

/**
 * Product tabs, normalized (min < max, default and step within range).
 *
 * @return array[]
 */
function dns_v4_finance_products() {
	$rows = (array) dns_v4_opt( 'financing_products' );
	$out  = array();
	foreach ( $rows as $r ) {
		$label = isset( $r['label'] ) ? trim( $r['label'] ) : '';
		$min   = isset( $r['min'] ) ? (int) $r['min'] : 0;
		$max   = isset( $r['max'] ) ? (int) $r['max'] : 0;
		if ( '' === $label || $max <= $min ) {
			continue;
		}
		$step  = max( 50, isset( $r['step'] ) ? (int) $r['step'] : 500 );
		$def   = isset( $r['default'] ) && (int) $r['default'] ? (int) $r['default'] : (int) round( ( $min + $max ) / 2 / $step ) * $step;
		$out[] = array(
			'label'    => $label,
			'min'      => $min,
			'max'      => $max,
			'step'     => $step,
			'default'  => min( $max, max( $min, $def ) ),
			'interest' => dns_v4_interest( ! empty( $r['interest'] ) ? $r['interest'] : $label ),
		);
	}
	return $out ? $out : dns_v4_finance_default_products();
}

/**
 * Terms in months, ascending (e.g. 12, 24, 36, 48, 60, 72).
 *
 * @return int[]
 */
function dns_v4_finance_terms() {
	$terms = array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) dns_v4_opt( 'financing_terms' ) ) ) );
	$terms = array_values( array_unique( $terms ) );
	sort( $terms );
	return $terms ? $terms : array( 12, 24, 36, 48, 60, 72 );
}

/**
 * Valid scheduled rate rules.
 *
 * @return array[] label, start (Y-m-d), end (Y-m-d), apr (float), max_term (int, 0 = all terms).
 */
function dns_v4_finance_rules() {
	$out = array();
	foreach ( (array) dns_v4_opt( 'financing_rules' ) as $r ) {
		$start = isset( $r['start'] ) ? $r['start'] : '';
		$end   = isset( $r['end'] ) ? $r['end'] : '';
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $start ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $end ) || $end < $start || ! isset( $r['apr'] ) || '' === $r['apr'] ) {
			continue;
		}
		$out[] = array(
			'label'    => isset( $r['label'] ) ? $r['label'] : '',
			'start'    => $start,
			'end'      => $end,
			'apr'      => max( 0, (float) $r['apr'] ),
			'max_term' => isset( $r['max_term'] ) ? (int) $r['max_term'] : 0,
		);
	}
	return $out;
}

/**
 * APR for a term on a date: the first active rule that covers the term,
 * otherwise the default rate.
 *
 * @param int         $term Months.
 * @param string|null $date Y-m-d (defaults to today in the site's time zone).
 * @return array{apr:float,rule:?array}
 */
function dns_v4_finance_rate( $term, $date = null ) {
	$date = $date ? $date : current_time( 'Y-m-d' );
	foreach ( dns_v4_finance_rules() as $rule ) {
		if ( $date >= $rule['start'] && $date <= $rule['end'] && ( ! $rule['max_term'] || $term <= $rule['max_term'] ) ) {
			return array( 'apr' => $rule['apr'], 'rule' => $rule );
		}
	}
	return array( 'apr' => max( 0, (float) dns_v4_opt( 'financing_apr' ) ), 'rule' => null );
}

/**
 * Monthly payment for an amount.
 *
 * @param float    $amount Amount financed.
 * @param int|null $term   Months (defaults to the longest term offered).
 * @return float
 */
function dns_v4_monthly( $amount, $term = null ) {
	$terms = dns_v4_finance_terms();
	$term  = $term ? (int) $term : end( $terms );
	$r     = dns_v4_finance_rate( $term )['apr'] / 100 / 12;
	return $r > 0 ? $amount * $r / ( 1 - pow( 1 + $r, -$term ) ) : $amount / $term;
}

/**
 * Front-end config for one calculator instance.
 *
 * @return array
 */
function dns_v4_finance_config() {
	$products = dns_v4_finance_products();
	$terms    = dns_v4_finance_terms();
	$default  = (int) dns_v4_opt( 'financing_default_term' );
	return array(
		'products'    => $products,
		'terms'       => $terms,
		'defaultTerm' => in_array( $default, $terms, true ) ? $default : end( $terms ),
		'apr'         => max( 0, (float) dns_v4_opt( 'financing_apr' ) ),
		'rules'       => dns_v4_finance_rules(),
		'today'       => current_time( 'Y-m-d' ),
		'currency'    => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
		'i18n'        => array(
			/* translators: %s: number of months */
			'months'    => __( '%s months', 'dns-theme-v4' ),
			/* translators: %s: number of years */
			'years'     => __( '%s years', 'dns-theme-v4' ),
			'year'      => __( '1 year', 'dns-theme-v4' ),
			/* translators: 1: APR, 2: months */
			'at'        => __( 'at %1$s APR for %2$s months', 'dns-theme-v4' ),
			/* translators: %s: amount per day */
			'perDay'    => __( 'That’s about %s a day', 'dns-theme-v4' ),
			/* translators: 1: promo label, 2: end date */
			'promo'     => __( '%1$s — through %2$s', 'dns-theme-v4' ),
			/* translators: 1: APR, 2: months */
			'promoTerm' => __( '%1$s APR available on terms up to %2$s months', 'dns-theme-v4' ),
			/* translators: 1: product, 2: amount, 3: months, 4: monthly */
			'lead'      => __( '%1$s financing: %2$s over %3$s months (est. %4$s/mo)', 'dns-theme-v4' ),
		),
	);
}

/**
 * Shortcode: [dns_v4_financing] — the full financing block anywhere
 * (pages, posts, page builders). Optional attributes override the copy:
 * [dns_v4_financing title="…" text="…" eyebrow="…"].
 *
 * @param array $atts Attributes.
 * @return string
 */
function dns_v4_financing_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'title' => '', 'text' => '', 'eyebrow' => '' ), $atts, 'dns_v4_financing' );
	ob_start();
	get_template_part( 'template-parts/home/financing', null, array_merge( array_filter( $atts ), array( 'force' => true ) ) );
	return ob_get_clean();
}
add_shortcode( 'dns_v4_financing', 'dns_v4_financing_shortcode' );
