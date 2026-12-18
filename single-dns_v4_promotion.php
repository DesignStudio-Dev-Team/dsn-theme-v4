<?php
/**
 * Promotion page (/{slug}/{offer}/): the offer with its countdown, code and
 * buttons; the full details and fine print beside an "at a glance" panel
 * (dates, showrooms, add to calendar, copy link); the models in the offer;
 * more offers; the lead band. An ended promotion sends visitors to the
 * Promotions page (inc/promotions.php).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_p = dns_v4_promotion( get_the_ID() );
	if ( ! $dns_v4_p ) {
		continue;
	}
	$dns_v4_dark     = $dns_v4_p['dark'];
	$dns_v4_muted    = $dns_v4_dark ? 'text-white/80' : 'text-ink/70';
	$dns_v4_rooms    = dns_v4_promotion_showrooms( $dns_v4_p );
	$dns_v4_products = dns_v4_promotion_products( $dns_v4_p );
	$dns_v4_more     = dns_v4_promotions( 'running', 3, $dns_v4_p['id'] );
	// Its own fine print, else the default (Promotions → Settings).
	$dns_v4_terms    = '' !== trim( $dns_v4_p['terms'] ) ? $dns_v4_p['terms'] : (string) dns_v4_opt( 'promotions_terms' );
	$dns_v4_terms    = array_values( array_filter( array_map( 'trim', explode( "\n", $dns_v4_terms ) ) ) );
	// The text, filtered once. When it opens with its own heading, the
	// "About this offer" heading would only repeat it.
	$dns_v4_body     = trim( (string) apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core filter.
	$dns_v4_own_head = (bool) preg_match( '/^\s*<h[1-6][\s>]/i', $dns_v4_body );
	$dns_v4_name     = dns_v4_promotions_label();
	// The form: its own shortcode, the default promotion form, or the theme's
	// quote form with this promotion filled in. Placed at the bottom, beside
	// the details, or not at all (Promotion details → Form).
	$dns_v4_form     = array(
		'source'  => 'promotion',
		'product' => $dns_v4_p['title'],
		'form'    => $dns_v4_p['form'],
		'title'   => '' !== $dns_v4_p['form_title'] ? $dns_v4_p['form_title'] : __( 'Questions about this offer?', 'dns-theme-v4' ),
		'text'    => '' !== $dns_v4_p['form_text'] ? $dns_v4_p['form_text'] : __( 'Tell us a little about what you’re looking for. A member of our local team will get back to you with pricing, how this offer applies to you and financing options — no pressure, no obligation.', 'dns-theme-v4' ),
	);
	$dns_v4_side     = 'side' === $dns_v4_p['form_place'];
	// The same column split, width and faded line as the big offer on the Promotions page.
	$dns_v4_lay  = dns_v4_promotion_layout( $dns_v4_p );
	$dns_v4_left = (int) $dns_v4_lay['split'];
	?>
	<section class="promo-spotlight promo-spotlight--hero promo-hero--<?php echo esc_attr( $dns_v4_lay['width'] ); ?> promo-spotlight--rule-<?php echo esc_attr( $dns_v4_lay['rule'] ); ?> relative isolate grid items-center overflow-hidden <?php echo esc_attr( $dns_v4_p['tone'] ); ?>" style="--split:<?php echo (int) $dns_v4_left; ?>fr <?php echo (int) ( 100 - $dns_v4_left ); ?>fr;--split-pos:<?php echo (int) $dns_v4_left; ?>%">
		<div class="pointer-events-none absolute -left-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.3),transparent_65%)]" aria-hidden="true"></div>
		<div class="promo-spotlight__text">
				<nav class="text-sm <?php echo $dns_v4_dark ? 'text-white/75' : 'text-ink/65'; ?>" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
					<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a>
					<span class="mx-1.5" aria-hidden="true">/</span><a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PROMO_CPT ) ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a>
				</nav>
				<p class="mt-6 flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[.18em]">
					<?php $dns_v4_pill = 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 ' . ( $dns_v4_dark ? 'bg-white/15' : 'bg-white ring-1 ring-ink/10' ); ?>
					<?php if ( 'upcoming' === $dns_v4_p['state'] ) : ?>
						<span class="<?php echo esc_attr( $dns_v4_pill ); ?>"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-3.5 w-3.5' ); ?><?php esc_html_e( 'Coming soon', 'dns-theme-v4' ); ?></span>
					<?php elseif ( $dns_v4_p['kind_url'] ) : ?>
						<?php /* The kind's own page: more offers like this one. */ ?>
						<a class="<?php echo esc_attr( $dns_v4_pill . ' transition hover:underline' ); ?>" href="<?php echo esc_url( $dns_v4_p['kind_url'] ); ?>"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-3.5 w-3.5' ); ?><?php echo esc_html( $dns_v4_p['kind_label'] ); ?></a>
					<?php else : ?>
						<span class="<?php echo esc_attr( $dns_v4_pill ); ?>"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-3.5 w-3.5' ); ?><?php echo esc_html( $dns_v4_p['kind_label'] ); ?></span>
					<?php endif; ?>
					<?php if ( $dns_v4_p['badge'] ) : ?>
						<span class="rounded-full bg-accent px-3 py-1 text-on-accent"><?php echo esc_html( $dns_v4_p['badge'] ); ?></span>
					<?php endif; ?>
				</p>
				<?php if ( $dns_v4_p['has_value'] ) : ?>
					<h1 class="mt-4 font-display text-3xl leading-tight text-balance sm:text-4xl"><?php the_title(); ?></h1>
					<p class="promo-value mt-3 font-display text-[clamp(2.4rem,6vw,4.75rem)] leading-[1] tracking-tight text-balance"><?php echo esc_html( $dns_v4_p['value'] ); ?></p>
				<?php else : ?>
					<?php // No headline offer: the title is the big line, shown once. ?>
					<h1 class="promo-value mt-4 font-display text-[clamp(2.4rem,6vw,4.75rem)] leading-[1] tracking-tight text-balance"><?php the_title(); ?></h1>
				<?php endif; ?>
				<?php if ( $dns_v4_p['subhead'] ) : ?>
					<p class="mt-4 max-w-xl text-lg <?php echo esc_attr( $dns_v4_muted ); ?>"><?php echo esc_html( $dns_v4_p['subhead'] ); ?></p>
				<?php endif; ?>
				<?php get_template_part( 'template-parts/promotion/countdown', null, array( 'promo' => $dns_v4_p, 'dark' => $dns_v4_dark ) ); ?>
				<?php get_template_part( 'template-parts/promotion/code', null, array( 'promo' => $dns_v4_p, 'dark' => $dns_v4_dark ) ); ?>
				<div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
					<?php get_template_part( 'template-parts/promotion/cta', null, array( 'promo' => $dns_v4_p, 'size' => 'btn-lg', 'second' => true ) ); ?>
				</div>
			</div>
			<div class="promo-spotlight__media relative">
				<?php if ( $dns_v4_p['thumb'] ) : ?>
					<?php // The whole graphic at its own shape: nothing of the offer is cropped away, a tall flyer just stands tall. ?>
					<div class="promo-photo relative flex items-center justify-center overflow-hidden rounded-card bg-black/10 p-3 shadow-lift sm:p-4">
						<?php echo dns_v4_img( $dns_v4_p['thumb'], 'large', array( 'class' => 'block h-auto max-h-[640px] w-auto max-w-full rounded-btn', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php else : ?>
					<div class="relative grid aspect-[16/9] place-items-center lg:aspect-[4/3] overflow-hidden rounded-card <?php echo $dns_v4_dark ? 'bg-white/5 ring-1 ring-white/10' : 'bg-white ring-1 ring-ink/10'; ?>" aria-hidden="true">
						<span class="promo-orb grid h-44 w-44 place-items-center rounded-full bg-accent text-on-accent shadow-lift sm:h-56 sm:w-56"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-20 w-20' ); ?></span>
					</div>
				<?php endif; ?>
			</div>
	</section>

	<section class="section bg-white">
		<div class="container-x grid gap-10 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-14">
			<div class="min-w-0">
				<?php if ( '' !== $dns_v4_body ) : ?>
					<?php if ( ! $dns_v4_own_head ) : ?>
						<h2 class="mb-5 font-display text-2xl text-ink sm:text-3xl"><?php esc_html_e( 'About this offer', 'dns-theme-v4' ); ?></h2>
					<?php endif; ?>
					<div class="prose-dns-v4 [&>*:first-child]:mt-0"><?php echo $dns_v4_body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- post content after the_content filters. ?></div>
				<?php elseif ( $dns_v4_p['excerpt'] ) : ?>
					<p class="text-lg leading-relaxed text-ink/80"><?php echo esc_html( $dns_v4_p['excerpt'] ); ?></p>
				<?php endif; ?>
				<?php if ( $dns_v4_terms ) : ?>
					<details class="promo-terms group mt-8 rounded-card border border-ink/10 bg-surface">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-semibold text-ink">
							<span class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'info', 'h-5 w-5 text-primary' ); ?><?php esc_html_e( 'Fine print', 'dns-theme-v4' ); ?></span>
							<?php dns_v4_the_icon( 'chevron', 'h-5 w-5 transition group-open:rotate-180' ); ?>
						</summary>
						<ul class="m-0 list-disc space-y-1.5 px-5 pb-5 pl-10 text-sm leading-relaxed text-ink/75">
							<?php foreach ( $dns_v4_terms as $dns_v4_t ) : ?>
								<li><?php echo esc_html( ltrim( $dns_v4_t, "-•* \t" ) ); ?></li>
							<?php endforeach; ?>
						</ul>
					</details>
				<?php endif; ?>
			</div>

			<?php // A form beside the details makes the column too tall to stick. ?>
			<div class="<?php echo $dns_v4_side ? 'grid content-start gap-6' : 'lg:sticky lg:top-28 lg:self-start'; ?>">
				<section class="rounded-card bg-surface p-6 ring-1 ring-ink/5" aria-labelledby="promo-glance">
					<h2 id="promo-glance" class="font-display text-xl text-ink"><?php esc_html_e( 'At a glance', 'dns-theme-v4' ); ?></h2>
					<dl class="mt-4 space-y-4 text-[15px]">
						<?php if ( ! $dns_v4_p['hide_dates'] && ( $dns_v4_p['start'] || $dns_v4_p['end'] ) ) : ?>
							<div class="flex gap-3">
								<dt class="shrink-0"><?php dns_v4_the_icon( 'calendar', 'mt-0.5 h-5 w-5 text-primary' ); ?><span class="sr-only"><?php esc_html_e( 'When', 'dns-theme-v4' ); ?></span></dt>
								<dd class="m-0 text-ink/80">
									<?php if ( $dns_v4_p['start'] ) : ?>
										<span class="block"><?php /* translators: %s: date and time */ echo esc_html( sprintf( __( 'Starts %s', 'dns-theme-v4' ), dns_v4_promotion_when( $dns_v4_p['start'] ) ) ); ?></span>
									<?php endif; ?>
									<?php if ( $dns_v4_p['end'] ) : ?>
										<span class="block font-semibold text-ink"><?php /* translators: %s: date and time */ echo esc_html( sprintf( __( 'Ends %s', 'dns-theme-v4' ), dns_v4_promotion_when( $dns_v4_p['end'] ) ) ); ?></span>
									<?php endif; ?>
								</dd>
							</div>
						<?php endif; ?>
						<div class="flex gap-3">
							<dt class="shrink-0"><?php dns_v4_the_icon( 'pin', 'mt-0.5 h-5 w-5 text-primary' ); ?><span class="sr-only"><?php esc_html_e( 'Where', 'dns-theme-v4' ); ?></span></dt>
							<dd class="m-0 text-ink/80">
								<?php if ( $dns_v4_p['place'] ) : ?>
									<?php echo esc_html( $dns_v4_p['place'] ); ?>
								<?php elseif ( $dns_v4_p['showrooms'] && $dns_v4_rooms ) : ?>
									<?php esc_html_e( 'At', 'dns-theme-v4' ); ?>
									<?php foreach ( $dns_v4_rooms as $dns_v4_n => $dns_v4_room ) : ?>
										<?php echo $dns_v4_n ? ', ' : ''; ?><a class="text-action hover:underline" href="<?php echo esc_url( $dns_v4_room['url'] ); ?>"><?php echo esc_html( $dns_v4_room['name'] ); ?></a>
									<?php endforeach; ?>
								<?php elseif ( count( $dns_v4_rooms ) > 1 ) : ?>
									<?php esc_html_e( 'At all our showrooms', 'dns-theme-v4' ); ?>
								<?php elseif ( $dns_v4_rooms ) : ?>
									<?php esc_html_e( 'At', 'dns-theme-v4' ); ?> <a class="text-action hover:underline" href="<?php echo esc_url( $dns_v4_rooms[0]['url'] ); ?>"><?php echo esc_html( $dns_v4_rooms[0]['name'] ); ?></a>
								<?php else : ?>
									<?php esc_html_e( 'In our showroom', 'dns-theme-v4' ); ?>
								<?php endif; ?>
							</dd>
						</div>
						<?php if ( $dns_v4_p['code'] && 'upcoming' !== $dns_v4_p['state'] ) : ?>
							<div class="flex gap-3">
								<dt class="shrink-0"><?php dns_v4_the_icon( 'tag', 'mt-0.5 h-5 w-5 text-primary' ); ?><span class="sr-only"><?php esc_html_e( 'Promo code', 'dns-theme-v4' ); ?></span></dt>
								<dd class="m-0 text-ink/80"><?php esc_html_e( 'Mention code', 'dns-theme-v4' ); ?> <strong class="font-mono tracking-wider text-ink"><?php echo esc_html( $dns_v4_p['code'] ); ?></strong></dd>
							</div>
						<?php endif; ?>
					</dl>
					<div class="mt-6 flex flex-wrap gap-2">
						<?php if ( $dns_v4_p['is_event'] && $dns_v4_p['start'] ) : ?>
							<a class="btn btn-sm btn-outline" href="<?php echo esc_url( add_query_arg( 'ics', '1', $dns_v4_p['url'] ) ); ?>" download><?php dns_v4_the_icon( 'calendar', 'h-4 w-4' ); ?><?php esc_html_e( 'Add to calendar', 'dns-theme-v4' ); ?></a>
						<?php endif; ?>
						<button type="button" class="btn btn-sm btn-outline" data-copy="<?php echo esc_attr( $dns_v4_p['url'] ); ?>" data-copy-done="<?php esc_attr_e( 'Link copied', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'link', 'h-4 w-4' ); ?><span data-copy-label><?php esc_html_e( 'Copy link', 'dns-theme-v4' ); ?></span></button>
					</div>
				</section>
				<?php if ( $dns_v4_side ) : ?>
					<section class="scroll-mt-32 rounded-card bg-white p-6 shadow-soft ring-1 ring-ink/5" id="promo-form" aria-labelledby="promo-form-title">
						<h2 id="promo-form-title" class="font-display text-xl text-ink"><?php echo esc_html( $dns_v4_form['title'] ); ?></h2>
						<p class="mt-2 text-[15px] text-ink/70"><?php echo esc_html( $dns_v4_form['text'] ); ?></p>
						<div class="mt-5">
							<?php
							dns_v4_form(
								array(
									'place' => 'page',
									'form'  => $dns_v4_form['form'],
								)
							);
							?>
						</div>
					</section>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $dns_v4_products ) : ?>
		<section class="section border-t border-ink/10 bg-white">
			<div class="container-x">
				<?php dns_v4_section_heading( __( 'Models in this offer', 'dns-theme-v4' ), '', 'left' ); ?>
				<ul class="m-0 mt-10 grid list-none gap-6 p-0 sm:grid-cols-2 lg:grid-cols-4">
					<?php foreach ( $dns_v4_products as $dns_v4_prod ) : ?>
						<li><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_prod ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $dns_v4_more ) : ?>
		<section class="section promo-list bg-surface<?php echo 'bottom' === $dns_v4_p['form_place'] ? ' pb-0' : ''; ?>">
			<div class="container-x">
				<div class="flex flex-wrap items-end justify-between gap-4">
					<h2 class="font-display text-3xl leading-tight text-ink sm:text-4xl"><?php esc_html_e( 'More offers running now', 'dns-theme-v4' ); ?></h2>
					<?php /* translators: %s: promotions name, e.g. Promotions */ ?>
					<a class="inline-flex items-center gap-1.5 font-semibold text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PROMO_CPT ) ); ?>"><?php echo esc_html( sprintf( __( 'All %s', 'dns-theme-v4' ), $dns_v4_name ) ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
				</div>
				<ul class="promo-masonry m-0 mt-10 list-none p-0" data-cols="3">
					<?php foreach ( $dns_v4_more as $dns_v4_i => $dns_v4_r ) : ?>
						<li class="mb-6 break-inside-avoid"><?php get_template_part( 'template-parts/promotion/card', null, array( 'promo' => $dns_v4_r, 'i' => $dns_v4_i ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php
	if ( 'bottom' === $dns_v4_p['form_place'] ) {
		get_template_part(
			'template-parts/location/lead',
			null,
			array_merge(
				$dns_v4_form,
				array(
					'id'      => 'promo-form',
				)
			)
		);
	}
endwhile;
get_footer();
