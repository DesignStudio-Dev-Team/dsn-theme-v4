<?php
/**
 * Template Name: Contact & Showrooms
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content/page-hero', null, array( 'eyebrow' => __( 'We’re here to help', 'lumina' ), 'text' => has_excerpt() ? get_the_excerpt() : __( 'Questions, pricing, service or a wet-test booking — reach out and a real person will reply fast.', 'lumina' ) ) );
	?>
	<section class="section pt-12">
		<div class="container-x grid gap-12 lg:grid-cols-[1fr_1fr] lg:gap-16">
			<div>
				<div class="grid gap-4 sm:grid-cols-2">
					<?php if ( lumina_opt( 'phone' ) ) : ?>
						<a href="<?php echo esc_url( lumina_tel() ); ?>" class="rounded-card border border-ink/10 p-6 transition hover:border-primary/40 hover:shadow-soft" data-track="call">
							<?php lumina_the_icon( 'phone', 'h-6 w-6 text-primary' ); ?>
							<p class="mt-4 text-sm text-ink/55"><?php esc_html_e( 'Call or text', 'lumina' ); ?></p>
							<p class="font-display text-xl text-ink"><?php echo esc_html( lumina_opt( 'phone' ) ); ?></p>
						</a>
					<?php endif; ?>
					<?php if ( lumina_opt( 'email' ) ) : ?>
						<a href="mailto:<?php echo esc_attr( lumina_opt( 'email' ) ); ?>" class="rounded-card border border-ink/10 p-6 transition hover:border-primary/40 hover:shadow-soft">
							<?php lumina_the_icon( 'mail', 'h-6 w-6 text-primary' ); ?>
							<p class="mt-4 text-sm text-ink/55"><?php esc_html_e( 'Email', 'lumina' ); ?></p>
							<p class="break-all font-display text-xl text-ink"><?php echo esc_html( lumina_opt( 'email' ) ); ?></p>
						</a>
					<?php endif; ?>
				</div>
				<div class="prose-lumina mt-10"><?php the_content(); ?></div>
			</div>
			<div class="rounded-card bg-white p-6 shadow-lift ring-1 ring-ink/5 sm:p-8">
				<h2 class="font-display text-3xl text-ink"><?php esc_html_e( 'Send us a message', 'lumina' ); ?></h2>
				<div class="mt-6"><?php lumina_lead_form( array( 'source' => 'contact', 'button' => __( 'Send message', 'lumina' ) ) ); ?></div>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_template_part( 'template-parts/home/showrooms' );
get_footer();
