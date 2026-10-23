<?php
/**
 * Single FAQ: question, quick answer, full answer, related FAQs and CTA.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_terms = get_the_terms( get_the_ID(), DNS_V4_FAQ_TAX );
	$dns_v4_term  = $dns_v4_terms && ! is_wp_error( $dns_v4_terms ) ? $dns_v4_terms[0] : null;
	$dns_v4_long  = dns_v4_faq_long();
	?>
	<main id="main-content" class="dns-v4-faq">
		<section class="relative isolate overflow-hidden bg-surface">
			<div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-[460px] w-[460px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.14),transparent_65%)]"></div>
			<div class="container-x py-12 sm:py-16">
				<nav class="mb-5 flex flex-wrap items-center gap-2 text-sm font-semibold text-ink/60" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>">
					<a class="hover:text-primary" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_FAQ_CPT ) ); ?>"><?php esc_html_e( 'FAQs', 'dns-theme-v4' ); ?></a>
					<?php if ( $dns_v4_term ) : ?>
						<span aria-hidden="true">/</span>
						<a class="hover:text-primary" href="<?php echo esc_url( get_term_link( $dns_v4_term ) ); ?>"><?php echo esc_html( dns_v4_faq_short_cat( $dns_v4_term->name ) ); ?></a>
					<?php endif; ?>
				</nav>
				<h1 class="max-w-4xl font-display text-3xl leading-[1.1] tracking-tight text-ink text-balance sm:text-5xl"><?php the_title(); ?></h1>
			</div>
		</section>

		<article class="section pb-10 pt-10 sm:pt-14 lg:pb-14">
			<div class="container-x">
				<div class="mx-auto max-w-3xl">
					<div class="rounded-card border-l-4 border-accent bg-primary/5 px-6 py-5">
						<p class="eyebrow text-primary"><?php esc_html_e( 'Quick answer', 'dns-theme-v4' ); ?></p>
						<p class="mt-2 text-xl leading-relaxed text-ink"><?php echo esc_html( dns_v4_faq_short() ); ?></p>
					</div>
					<?php if ( '' !== $dns_v4_long ) : ?>
						<h2 class="mb-4 mt-12 font-display text-2xl text-ink sm:text-3xl"><?php esc_html_e( 'The full answer', 'dns-theme-v4' ); ?></h2>
						<div class="prose-dns-v4"><?php echo $dns_v4_long; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>

					<div class="mt-10 flex flex-wrap items-center gap-3 rounded-card bg-surface p-5">
						<p class="mr-auto font-semibold text-ink"><?php esc_html_e( 'Want advice for your backyard?', 'dns-theme-v4' ); ?></p>
						<?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-single' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</div>
			</div>
		</article>

		<?php
		$dns_v4_args = array(
			'post_type'      => DNS_V4_FAQ_CPT,
			'posts_per_page' => 4,
			'post__not_in'   => array( get_the_ID() ),
			'orderby'        => 'rand',
			'no_found_rows'  => true,
		);
		if ( $dns_v4_term ) {
			$dns_v4_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => DNS_V4_FAQ_TAX,
					'terms'    => array( $dns_v4_term->term_id ),
				),
			);
		}
		$dns_v4_related = new WP_Query( $dns_v4_args );
		if ( $dns_v4_related->have_posts() ) :
			?>
			<section class="pb-16 sm:pb-20">
				<div class="container-x">
					<div class="mx-auto max-w-3xl">
						<h2 class="mb-5 font-display text-2xl text-ink sm:text-3xl"><?php esc_html_e( 'Related questions', 'dns-theme-v4' ); ?></h2>
						<ul class="m-0 list-none space-y-3 p-0">
							<?php
							while ( $dns_v4_related->have_posts() ) :
								$dns_v4_related->the_post();
								?>
								<li>
									<a href="<?php the_permalink(); ?>" class="group flex items-start justify-between gap-4 rounded-card bg-white p-5 shadow-soft ring-1 ring-ink/10 transition hover:ring-primary">
										<span>
											<span class="block font-display text-lg text-ink"><?php the_title(); ?></span>
											<span class="mt-1 block text-sm text-ink/60"><?php echo esc_html( wp_trim_words( dns_v4_faq_short(), 22 ) ); ?></span>
										</span>
										<span class="mt-1 text-primary transition group-hover:translate-x-1"><?php dns_v4_the_icon( 'arrow', 'h-5 w-5' ); ?></span>
									</a>
								</li>
							<?php endwhile; ?>
						</ul>
					</div>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<?php get_template_part( 'template-parts/faq/cta' ); ?>
	</main>
	<?php
endwhile;
get_footer();
