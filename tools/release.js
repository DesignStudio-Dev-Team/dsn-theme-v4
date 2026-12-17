/**
 * Release helper: `npm run release 4.1.0`
 *
 * - checks the number (x.y.z, higher than the current version and than every git tag),
 * - writes it into style.css (Version:), functions.php (DNS_V4_VERSION) and package.json,
 * - rebuilds the compiled CSS so the release ships it,
 * - prints the git steps. It commits and pushes nothing by itself.
 */
'use strict';

const fs = require( 'fs' );
const path = require( 'path' );
const { execSync } = require( 'child_process' );

const root = path.resolve( __dirname, '..' );
const file = ( name ) => path.join( root, name );
const read = ( name ) => fs.readFileSync( file( name ), 'utf8' );
const write = ( name, text ) => fs.writeFileSync( file( name ), text );
const fail = ( msg ) => {
	console.error( '\n✖ ' + msg + '\n' );
	process.exit( 1 );
};
const parse = ( v ) => v.split( '.' ).map( Number );
const newer = ( a, b ) => {
	const x = parse( a );
	const y = parse( b );
	for ( let i = 0; i < 3; i++ ) {
		if ( x[ i ] !== y[ i ] ) {
			return x[ i ] > y[ i ];
		}
	}
	return false;
};

const version = ( process.argv[ 2 ] || '' ).replace( /^v/i, '' );
if ( ! /^\d+\.\d+\.\d+$/.test( version ) ) {
	fail( 'Give the new version as three numbers, for example: npm run release 4.1.0' );
}

const style = read( 'style.css' );
const fn = read( 'functions.php' );
const pkg = read( 'package.json' );
const mStyle = style.match( /^Version:\s*(\S+)/m );
const mFn = fn.match( /define\(\s*'DNS_V4_VERSION',\s*'([^']+)'\s*\)/ );
const mPkg = pkg.match( /"version":\s*"([^"]+)"/ );
if ( ! mStyle || ! mFn || ! mPkg ) {
	fail( 'Could not find the version in style.css, functions.php or package.json.' );
}

// The highest number already used: the files, and any git tag (the last release may not have been written back to the files).
let highest = [ mStyle[ 1 ], mFn[ 1 ], mPkg[ 1 ] ].reduce( ( a, b ) => ( newer( b, a ) ? b : a ) );
try {
	execSync( 'git fetch --tags --quiet', { cwd: root, stdio: 'ignore' } );
} catch ( e ) {
	console.warn( '! Could not fetch tags from GitHub; checking local tags only.' );
}
try {
	execSync( 'git tag', { cwd: root } ).toString().split( /\r?\n/ ).forEach( ( t ) => {
		const v = t.trim().replace( /^v/i, '' );
		if ( /^\d+\.\d+\.\d+$/.test( v ) && newer( v, highest ) ) {
			highest = v;
		}
	} );
} catch ( e ) {
	// Not a git checkout: the files are all we have.
}
if ( ! newer( version, highest ) ) {
	fail( 'Version ' + version + ' is not higher than the latest one (' + highest + ').' );
}

write( 'style.css', style.replace( /^(Version:\s*)\S+/m, '$1' + version ) );
write( 'functions.php', fn.replace( /(define\(\s*'DNS_V4_VERSION',\s*')[^']+('\s*\))/, '$1' + version + '$2' ) );
write( 'package.json', pkg.replace( /("version":\s*")[^"]+(")/, '$1' + version + '$2' ) );
console.log( '✔ style.css, functions.php and package.json are now ' + version + ' (was ' + highest + ').' );

console.log( '… building the CSS' );
try {
	execSync( 'npm run build', { cwd: root, stdio: 'inherit' } );
} catch ( e ) {
	fail( 'The CSS build failed. The version numbers were already changed; fix the build and run `npm run build`.' );
}

console.log( `
Next steps:
  git add -A
  git commit -m "Release ${ version }"
  git push
  Then on GitHub: Releases → Draft a new release → new tag v${ version } (on the branch you just pushed) → write what changed → Publish release.
Sites then show "Update available" within about 12 hours (or right away with Dashboard → Updates → Check again).
` );
