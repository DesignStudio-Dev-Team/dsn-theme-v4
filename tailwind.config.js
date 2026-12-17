/** @type {import('tailwindcss').Config} */
// Colors are CSS custom properties holding "r g b" channels (set per palette in
// inc/assets.php → dns_v4_css_variables()), so opacity modifiers like bg-ink/60 work.
const rgb = ( v ) => `rgb(var(${ v }) / <alpha-value>)`;
// Text colour whose opacity never drops below a palette-computed minimum (WCAG AA 4.5:1).
// A function colour, so opacity modifiers (text-ink/45) still generate their classes.
const floor = ( channels, minVar ) => ( { opacityValue } ) =>
	undefined === opacityValue ? `rgb(${ channels })` : `rgb(${ channels } / max(${ opacityValue }, var(${ minVar }, 0)))`;

module.exports = {
	content: [ './*.php', './inc/**/*.php', './template-parts/**/*.php', './page-templates/**/*.php', './woocommerce/**/*.php', './assets/js/*.js' ],
	safelist: [ 'admin-bar', 'is-scrolled', 'is-open', 'is-active', 'is-saved', 'lg:grid-cols-2', 'lg:grid-cols-3', 'lg:grid-cols-4', 'popups--center', 'popups--right', 'popups--left', 'popup--light', 'popup--dark', 'popup--brand', 'header-fade--soft', 'header-fade--medium', 'header-fade--strong' ],
	theme: {
		extend: {
			colors: {
				primary: rgb( '--c-primary' ),
				accent: rgb( '--c-accent' ),
				ink: rgb( '--c-ink' ),
				surface: rgb( '--c-surface' ),
				'on-accent': rgb( '--c-on-accent' ),
			},
			// Light/dark mode: the same utility classes resolve to mode-aware
			// tokens (see dns_v4_mode_tokens()). `bg-ink` stays a deep section
			// color in both modes while `text-ink` / `border-ink` flip.
			// `text-action`: text links in the accent (action) color, kept readable.
			// text-ink/… and text-white/… never go below the faintest opacity that still reaches
			// 4.5:1 for the active palette (--c-text-min / --c-white-min, dns_v4_mode_tokens()).
			// `text-accent` is the readable link colour too (the raw accent fails as text).
			textColor: {
				ink: floor( 'var(--c-text)', '--c-text-min' ),
				white: floor( '255 255 255', '--c-white-min' ),
				primary: rgb( '--c-primary-text' ),
				action: rgb( '--c-action-text' ),
				accent: rgb( '--c-action-text' ),
			},
			placeholderColor: { ink: rgb( '--c-text' ) },
			borderColor: { ink: rgb( '--c-line' ) },
			divideColor: { ink: rgb( '--c-line' ) },
			ringColor: { ink: rgb( '--c-line' ) },
			backgroundColor: { ink: rgb( '--c-deep' ), white: rgb( '--c-card' ), surface: rgb( '--c-surface' ) },
			fontFamily: {
				display: [ 'var(--font-display)' ],
				body: [ 'var(--font-body)' ],
			},
			borderRadius: {
				card: 'var(--radius)',
				btn: 'var(--radius-btn)',
			},
			boxShadow: {
				soft: '0 1px 2px rgb(0 0 0 / .04), 0 8px 24px -12px rgb(var(--c-ink) / .12)',
				lift: '0 2px 4px rgb(0 0 0 / .04), 0 24px 48px -16px rgb(var(--c-ink) / .22)',
			},
			maxWidth: { container: '1360px' },
			keyframes: { 'hub-fill': { from: { width: '0' }, to: { width: '100%' } } },
			animation: { 'hub-fill': 'hub-fill var(--hub-dur, 6s) linear forwards' },
		},
	},
	plugins: [],
};
