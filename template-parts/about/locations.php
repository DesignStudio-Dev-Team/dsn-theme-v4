<?php
/**
 * About Us: showrooms (from Locations, or the main address) and a gallery of
 * storefront photos.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id     = isset( $args['id'] ) ? $args['id'] : 'about-locations';
$dns_v4_rooms  = dns_v4_showrooms();
$dns_v4_plain  = $dns_v4_rooms ? array() : dns_v4_locations();
$dns_v4_photos = dns_v4_about_rows( 'storefronts', 'image' );
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-surface">
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'locations', __( 'Come see us in person', 'dns-theme-v4' ) ), (string) dns_v4_about( 'locations_text' ) ?: __( 'Stop by, look around and talk with a local team that knows your area.', 'dns-theme-v4' ) ); ?>

		<?php if ( $dns_v4_photos ) : ?>
			<ul class="m-0 mt-12 grid list-none auto-rows-[200px] gap-4 p-0 sm:grid-cols-2 lg:auto-rows-[220px] lg:grid-cols-3" data-lightbox-group>
				<?php foreach ( $dns_v4_photos as $dns_v4_i => $dns_v4_photo ) : ?>
					<?php
					$dns_v4_big  = 0 === $dns_v4_i && count( $dns_v4_photos ) > 2;
					$dns_v4_full = (string) wp_get_attachment_image_url( (int) $dns_v4_photo['image'], 'large' );
					$dns_v4_cap  = isset( $dns_v4_photo['caption'] ) ? (string) $dns_v4_photo['caption'] : '';
					?>
					<li class="reveal group relative overflow-hidden rounded-card bg-ink shadow-soft <?php echo $dns_v4_big ? 'sm:col-span-2 lg:row-span-2' : ''; ?>" style="--d:<?php echo (int) ( $dns_v4_i % 3 ) * 80; ?>ms">
						<figure class="m-0 h-full">
							<a class="block h-full" href="<?php echo esc_url( $dns_v4_full ); ?>" data-lightbox data-caption="<?php echo esc_attr( $dns_v4_cap ); ?>">
								<?php echo dns_v4_img( (int) $dns_v4_photo['image'], 'dns-v4-wide', array( 'class' => 'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-110', 'alt' => $dns_v4_cap ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/10 to-transparent opacity-80 transition group-hover:opacity-100" aria-hidden="true"></span>
								<span class="pointer-events-none absolute right-4 top-4 grid h-10 w-10 translate-y-1 place-items-center rounded-full bg-white/90 text-ink opacity-0 shadow-soft transition group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:opacity-100" aria-hidden="true"><?php dns_v4_the_icon( 'plus', 'h-5 w-5' ); ?></span>
								<?php if ( '' !== $dns_v4_cap ) : ?>
									<span class="pointer-events-none absolute inset-x-0 bottom-0 translate-y-1 px-5 pb-4 text-left text-sm font-semibold text-white transition group-hover:translate-y-0 sm:text-base"><?php echo esc_html( $dns_v4_cap ); ?></span>
								<?php endif; ?>
								<span class="sr-only"><?php esc_html_e( '(opens a larger photo)', 'dns-theme-v4' ); ?></span>
							</a>
						</figure>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $dns_v4_rooms || $dns_v4_plain ) : ?>
			<ul class="m-0 mt-12 grid list-none gap-6 p-0 sm:grid-cols-2 <?php echo count( $dns_v4_rooms ? $dns_v4_rooms : $dns_v4_plain ) > 2 ? 'lg:grid-cols-3' : ''; ?>">
				<?php
				$dns_v4_list = $dns_v4_rooms ? $dns_v4_rooms : $dns_v4_plain;
				foreach ( $dns_v4_list as $dns_v4_i => $dns_v4_room ) :
					$dns_v4_img   = $dns_v4_rooms ? ( $dns_v4_room['thumb'] ? $dns_v4_room['thumb'] : ( $dns_v4_room['gallery'] ? $dns_v4_room['gallery'][0] : 0 ) ) : 0;
					$dns_v4_hours = $dns_v4_rooms ? array_slice( $dns_v4_room['hours'], 0, 4 ) : array();
					$dns_v4_phone = isset( $dns_v4_room['phone'] ) ? (string) $dns_v4_room['phone'] : '';
					$dns_v4_map   = isset( $dns_v4_room['map'] ) ? (string) $dns_v4_room['map'] : '';
					$dns_v4_url   = isset( $dns_v4_room['url'] ) ? (string) $dns_v4_room['url'] : '';
					$dns_v4_l1    = $dns_v4_rooms ? $dns_v4_room['line1'] : $dns_v4_room['line1'];
					$dns_v4_l2    = $dns_v4_rooms ? $dns_v4_room['line2'] : $dns_v4_room['line2'];
					?>
					<li class="reveal group flex flex-col overflow-hidden rounded-card bg-white shadow-soft ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1.5 hover:shadow-lift" style="--d:<?php echo (int) ( $dns_v4_i % 3 ) * 80; ?>ms">
						<?php if ( $dns_v4_img ) : ?>
							<div class="overflow-hidden"><?php echo dns_v4_img( $dns_v4_img, 'dns-v4-card', array( 'class' => 'aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
						<div class="flex flex-1 flex-col p-6">
							<h3 class="font-display text-2xl text-ink"><?php echo esc_html( $dns_v4_room['name'] ); ?></h3>
							<p class="mt-2 flex gap-2 text-ink/75"><?php dns_v4_the_icon( 'pin', 'mt-1 h-4 w-4 shrink-0 text-primary' ); ?><span><?php echo esc_html( $dns_v4_l1 ); ?><br><?php echo esc_html( $dns_v4_l2 ); ?></span></p>
							<?php if ( $dns_v4_hours ) : ?>
								<ul class="m-0 mt-3 list-none space-y-0.5 p-0 text-sm text-ink/70">
									<?php foreach ( $dns_v4_hours as $dns_v4_line ) : ?>
										<li><?php echo esc_html( $dns_v4_line ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<p class="mt-4 flex flex-wrap gap-x-5 gap-y-1 text-sm font-semibold">
								<?php if ( '' !== $dns_v4_map && '#' !== $dns_v4_map ) : ?>
									<a class="text-action hover:underline" href="<?php echo esc_url( $dns_v4_map ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions', 'dns-theme-v4' ); ?><span class="sr-only"> <?php esc_html_e( '(opens in a new tab)', 'dns-theme-v4' ); ?></span></a>
								<?php endif; ?>
								<?php if ( '' !== $dns_v4_phone ) : ?>
									<a class="text-action hover:underline" href="<?php echo esc_url( dns_v4_tel( $dns_v4_phone ) ); ?>"><?php echo esc_html( $dns_v4_phone ); ?></a>
								<?php endif; ?>
								<?php if ( '' !== $dns_v4_url ) : ?>
									<a class="text-action hover:underline" href="<?php echo esc_url( $dns_v4_url ); ?>"><?php esc_html_e( 'Showroom details', 'dns-theme-v4' ); ?></a>
								<?php endif; ?>
							</p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
