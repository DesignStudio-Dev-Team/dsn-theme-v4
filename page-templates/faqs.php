<?php
/**
 * Template Name: FAQs
 *
 * The FAQ landing page as a page, so its texts are edited in the page editor:
 * the main editor is the intro under the heading, and the "FAQ page" box has
 * the heading, section texts and layout (inc/meta-boxes.php). Blank fields
 * keep the layout's own text. The questions themselves come from FAQs in the
 * admin menu. Markup: template-parts/faq/landing-concierge.php or
 * landing-explorer.php; /faqs/ redirects here (inc/faq.php).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/faq/landing', dns_v4_faq_landing_layout() );
get_footer();
