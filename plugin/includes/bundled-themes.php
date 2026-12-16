<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Major WordPress updates copy in that year's default theme (Twenty
// Twenty-Five, etc.). This WordPress setting skips only that copy; the update
// itself, and updates to themes already installed, run as normal. A site can
// still turn it off with define( 'CORE_UPGRADE_SKIP_NEW_BUNDLED', false ); in
// wp-config.php.
if ( ! defined( 'CORE_UPGRADE_SKIP_NEW_BUNDLED' ) ) {
	define( 'CORE_UPGRADE_SKIP_NEW_BUNDLED', true );
}
