<?php
/**
 * FAQ landing page (/faqs/), in the layout chosen under DesignStudio v4
 * Options → Layouts: Concierge (template-parts/faq/landing-concierge.php) or
 * Explorer (landing-explorer.php). When a page uses the FAQs template, /faqs/
 * redirects to it (see inc/faq.php).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/faq/landing', dns_v4_faq_landing_layout() );
get_footer();
