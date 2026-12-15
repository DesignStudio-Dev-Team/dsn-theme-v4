<?php
/**
 * Job opening card: title, facts (department, place, type, pay) and a short
 * summary. The title links to the opening's page.
 *
 * $args:
 *  - job (array) dns_v4_career() data.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_job = isset( $args['job'] ) ? $args['job'] : array();
if ( ! $dns_v4_job ) {
	return;
}
$dns_v4_facts = array_filter(
	array(
		'pin'    => trim( $dns_v4_job['place'] . ( $dns_v4_job['remote'] ? ( '' !== $dns_v4_job['place'] ? ' · ' : '' ) . __( 'Work from home', 'dns-theme-v4' ) : '' ) ),
		'clock'  => $dns_v4_job['type_label'],
		'dollar' => $dns_v4_job['pay'],
	)
);
?>
<article class="group relative flex h-full flex-col rounded-card bg-white p-6 shadow-soft ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1 hover:shadow-lift sm:p-7">
	<?php if ( '' !== $dns_v4_job['department'] ) : ?>
		<p class="eyebrow text-primary"><?php echo esc_html( $dns_v4_job['department'] ); ?></p>
	<?php endif; ?>
	<h3 class="mt-2 font-display text-[clamp(1.25rem,2.4vw,1.5rem)] leading-snug text-balance text-ink"><a class="after:absolute after:inset-0" href="<?php echo esc_url( $dns_v4_job['url'] ); ?>"><?php echo esc_html( $dns_v4_job['title'] ); ?></a></h3>
	<?php if ( $dns_v4_facts ) : ?>
		<ul class="m-0 mt-3 flex list-none flex-wrap gap-x-5 gap-y-1.5 p-0 text-sm text-ink/75">
			<?php foreach ( $dns_v4_facts as $dns_v4_icon => $dns_v4_fact ) : ?>
				<li class="inline-flex items-center gap-1.5"><?php dns_v4_the_icon( $dns_v4_icon, 'h-4 w-4 text-primary' ); ?><?php echo esc_html( $dns_v4_fact ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<p class="mt-3 flex-1 text-ink/70 text-pretty"><?php echo esc_html( $dns_v4_job['summary'] ); ?></p>
	<p class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-ink"><?php esc_html_e( 'See the details', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-1' ); ?></p>
</article>
