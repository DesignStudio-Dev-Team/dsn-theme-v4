<?php
/**
 * Language switcher — the languages come from WPML (nothing is shown when
 * fewer than two are active). Links go to the current page's translation, or
 * to that language's home page when there is none.
 *
 * Args: 'style' => 'dropdown' (globe icon with a flag + name menu, header) | 'chips' (native names, mobile menu).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

$lumina_langs = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0, 'orderby' => 'custom' ) );
if ( ! is_array( $lumina_langs ) || count( $lumina_langs ) < 2 ) {
	return;
}
$lumina_class = isset( $args['class'] ) ? $args['class'] : '';

if ( isset( $args['style'] ) && 'dropdown' === $args['style'] ) :
	$lumina_menu_id = wp_unique_id( 'lang-menu-' );
	?>
	<nav aria-label="<?php esc_attr_e( 'Language', 'lumina' ); ?>" class="lang-menu relative <?php echo esc_attr( $lumina_class ); ?>" data-lang-menu>
		<button type="button" class="icon-btn" data-lang-toggle aria-expanded="false" aria-controls="<?php echo esc_attr( $lumina_menu_id ); ?>" aria-label="<?php esc_attr_e( 'Choose language', 'lumina' ); ?>"><?php lumina_the_icon( 'globe' ); ?></button>
		<ul id="<?php echo esc_attr( $lumina_menu_id ); ?>" class="lang-menu__panel" hidden>
			<?php foreach ( $lumina_langs as $lumina_l ) : ?>
				<?php $lumina_active = ! empty( $lumina_l['active'] ); ?>
				<li>
					<a href="<?php echo esc_url( $lumina_l['url'] ); ?>" class="lang-menu__item<?php echo $lumina_active ? ' is-active' : ''; ?>" hreflang="<?php echo esc_attr( $lumina_l['language_code'] ); ?>" lang="<?php echo esc_attr( $lumina_l['language_code'] ); ?>"<?php echo $lumina_active ? ' aria-current="page"' : ''; ?>>
						<?php if ( ! empty( $lumina_l['country_flag_url'] ) ) : ?>
							<img src="<?php echo esc_url( $lumina_l['country_flag_url'] ); ?>" alt="" width="24" height="16" class="lang-menu__flag">
						<?php endif; ?>
						<span><?php echo esc_html( $lumina_l['native_name'] ); ?></span>
						<?php if ( $lumina_active ) : ?>
							<?php lumina_the_icon( 'check', 'ml-auto h-4 w-4 text-primary' ); ?>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
	return;
endif;
?>
<nav aria-label="<?php esc_attr_e( 'Language', 'lumina' ); ?>" class="<?php echo esc_attr( $lumina_class ); ?>">
	<ul class="flex flex-wrap items-center gap-2">
		<?php foreach ( $lumina_langs as $lumina_l ) : ?>
			<?php $lumina_active = ! empty( $lumina_l['active'] ); ?>
			<li>
				<a href="<?php echo esc_url( $lumina_l['url'] ); ?>" class="chip<?php echo $lumina_active ? ' chip--active' : ''; ?>" hreflang="<?php echo esc_attr( $lumina_l['language_code'] ); ?>" lang="<?php echo esc_attr( $lumina_l['language_code'] ); ?>"<?php echo $lumina_active ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $lumina_l['native_name'] ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
