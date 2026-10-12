<?php
/**
 * Utility top bar: phone, showroom, hours, secondary links.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
if ( ! lumina_opt( 'topbar' ) ) {
	return;
}
$lumina_tone = isset( $args['tone'] ) ? $args['tone'] : 'dark';
$lumina_hours = array_filter( array_map( 'trim', explode( "\n", (string) lumina_opt( 'hours' ) ) ) );
?>
<div class="topbar hidden border-b text-[13px] lg:block <?php echo 'light' === $lumina_tone ? 'border-white/15 text-white/80' : 'border-ink/5 bg-surface text-ink/70'; ?>">
	<div class="container-x flex h-10 items-center justify-between gap-6">
		<div class="flex items-center gap-6">
			<?php if ( lumina_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( lumina_tel() ); ?>" class="inline-flex items-center gap-2 font-semibold hover:text-accent" data-track="call">
					<?php lumina_the_icon( 'phone', 'h-3.5 w-3.5' ); ?><?php echo esc_html( lumina_opt( 'phone' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( lumina_opt( 'address_line1' ) ) : ?>
				<a href="<?php echo esc_url( lumina_map_url() ); ?>" class="inline-flex items-center gap-2 hover:text-accent" target="_blank" rel="noopener">
					<?php lumina_the_icon( 'pin', 'h-3.5 w-3.5' ); ?><?php echo esc_html( trim( lumina_opt( 'address_line1' ) . ', ' . lumina_opt( 'address_line2' ), ', ' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $lumina_hours ) : ?>
				<span class="hidden items-center gap-2 xl:inline-flex"><?php lumina_the_icon( 'clock', 'h-3.5 w-3.5' ); ?><?php echo esc_html( $lumina_hours[0] ); ?></span>
			<?php endif; ?>
		</div>
		<div class="flex items-center gap-5">
			<ul class="flex items-center gap-5">
				<?php
				lumina_menu_links(
					'top-bar-right',
					'hover:text-accent',
					array_filter(
						array(
							__( 'Financing', 'lumina' ) => home_url( '/#financing' ),
							__( 'Service', 'lumina' )   => home_url( '/#showrooms' ),
							__( 'Journal', 'lumina' )   => get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '',
						)
					)
				);
				?>
				<?php foreach ( lumina_socials() as $lumina_net => $lumina_url ) : ?>
					<li class="hidden xl:block"><a href="<?php echo esc_url( $lumina_url ); ?>" target="_blank" rel="noopener" class="hover:text-accent" aria-label="<?php echo esc_attr( ucfirst( $lumina_net ) ); ?>"><?php lumina_the_icon( $lumina_net, 'h-3.5 w-3.5' ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<?php get_template_part( 'template-parts/header/language-switcher' ); ?>
		</div>
	</div>
</div>
