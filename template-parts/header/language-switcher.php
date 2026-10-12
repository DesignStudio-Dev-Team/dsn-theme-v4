<?php
/**
 * Language switcher — the languages come from WPML (nothing is shown when
 * fewer than two are active). Links go to the current page's translation, or
 * to that language's home page when there is none.
 *
 * Args: 'style' => 'codes' (compact EN · NL · FR, top bar) | 'chips' (native names, mobile menu).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

$lumina_langs = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0, 'orderby' => 'custom' ) );
if ( ! is_array( $lumina_langs ) || count( $lumina_langs ) < 2 ) {
	return;
}
$lumina_chips = isset( $args['style'] ) && 'chips' === $args['style'];
?>
<nav aria-label="<?php esc_attr_e( 'Language', 'lumina' ); ?>" class="<?php echo esc_attr( isset( $args['class'] ) ? $args['class'] : '' ); ?>">
	<ul class="flex items-center <?php echo $lumina_chips ? 'flex-wrap gap-2' : 'gap-3'; ?>">
		<?php foreach ( $lumina_langs as $lumina_l ) : ?>
			<?php
			$lumina_active = ! empty( $lumina_l['active'] );
			$lumina_class  = $lumina_chips ? 'chip' . ( $lumina_active ? ' chip--active' : '' ) : 'uppercase tracking-wide ' . ( $lumina_active ? 'font-semibold text-accent' : 'hover:text-accent' );
			?>
			<li>
				<a href="<?php echo esc_url( $lumina_l['url'] ); ?>" class="<?php echo esc_attr( $lumina_class ); ?>" hreflang="<?php echo esc_attr( $lumina_l['language_code'] ); ?>" lang="<?php echo esc_attr( $lumina_l['language_code'] ); ?>" title="<?php echo esc_attr( $lumina_l['native_name'] ); ?>"<?php echo $lumina_active ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $lumina_chips ? $lumina_l['native_name'] : $lumina_l['language_code'] ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
