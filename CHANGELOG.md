# Changelog

All notable changes to Compatwise. Versions follow the plugin's Stable tag.

## 1.1.0
* New: warns when the server's PHP is behind the latest patch release or near its end of security support, with a ready message to send your host.
* New: security support end date for each PHP version, and the recommended next version.
* New: Copy summary button, for a client, a developer or your host.
* New: "Before you switch" checklist: back up, test on staging, know the way back.
* New: results grouped by what to do next: Fix first, Keep an eye on, All good.
* New: code removed in a PHP version your site already runs is shown as "Already fails on PHP x" instead of counting as a break caused by the upgrade.
* New: lines the plugin authors marked with phpcs:ignore for PHPCompatibility are shown as "Marked safe by author" and do not count.
* Changed: "Tested only up to" now warns after 3 missed WordPress releases, the same rule as the WordPress.org directory.
* New: the first screen asks before anything is sent to WordPress.org; "Code only" works fully offline.
* Cleaner screens with less text, a simpler Settings page, and the first screen now loads with the page instead of after it.

## 1.0.1
* New check screen: every plugin and theme listed live with its result, the file being read, overall progress and time left.
* New results summary at the top of the overview.
* Fixed: a backtick inside a quoted SQL string was reported as a shell command.
* Fixed: WordPress functions such as mysql_to_rfc3339() were reported as the removed mysql extension.

## 1.0.0
* First release: PHP 8.4, 8.5 and 8.6 readiness scan with 215 rules, plugin health from WordPress.org, live notice recorder, Site Health test, Plugins screen verdicts, CSV export and WP-CLI.
