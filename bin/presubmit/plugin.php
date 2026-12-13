<?php
/**
 * What the pre-submission runtime check exercises in Compatwise.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the plugin.
 */

return array(
	'prefix'           => 'compatwise',

	// Run a full scan of every installed plugin and theme, plus the report and Site Health test,
	// so every PHP path runs once under WP_DEBUG.
	'setup'            => static function () {
		$ids = array_keys( Compatwise_Targets::all() );
		$findings = 0;
		foreach ( $ids as $id ) {
			$r = Compatwise_Job::run( $id );
			$findings += is_array( $r ) ? $r['total'] : 0;
		}
		$report = Compatwise_Report::build( '8.6' );
		$health = Compatwise_Site_Health::run();
		Compatwise_Store::save_settings( array( 'runtime' => true ) );
		return 'targets=' . count( $ids ) . ' findings=' . $findings . ' rows=' . count( $report['rows'] ) . ' site_health=' . $health['status'];
	},

	'settings_page'    => static function () {
		Compatwise_Admin::render_settings();
	},

	'own_screen'       => 'toplevel_page_compatwise',

	'before_uninstall' => static function () {
		Compatwise_Report::dismiss( str_repeat( 'a', 32 ) );
		set_transient( 'compatwise_wporg_test', array( 'found' => false ), HOUR_IN_SECONDS );
	},
);
