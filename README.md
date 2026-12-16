<div align="center">

<img src=".github/assets/logo-animated.svg" alt="Compatwise logo" width="140" height="140">

<h1>Compatwise</h1>

<p><b>Will your plugins work on the next PHP?</b><br>
Check if your plugins and themes will work on PHP 8.4, 8.5, 8.6 and the latest WordPress. Spot closed, abandoned and outdated plugins early.</p>

<p>
<a href="https://wordpress.org/plugins/compatwise/"><img src="https://img.shields.io/wordpress/plugin/v/compatwise?style=flat-square&label=WordPress.org&color=16A34A" alt="WordPress.org version"></a>
<a href="https://wordpress.org/plugins/compatwise/"><img src="https://img.shields.io/wordpress/plugin/installs/compatwise?style=flat-square&color=1e1b24" alt="Active installs"></a>
<a href="https://wordpress.org/plugins/compatwise/"><img src="https://img.shields.io/wordpress/plugin/dt/compatwise?style=flat-square&color=1e1b24" alt="Downloads"></a>
<a href="https://wordpress.org/support/plugin/compatwise/reviews/"><img src="https://img.shields.io/wordpress/plugin/stars/compatwise?style=flat-square&color=1e1b24" alt="Rating"></a>
<a href="https://wordpress.org/plugins/compatwise/"><img src="https://img.shields.io/wordpress/plugin/tested/compatwise?style=flat-square&color=1e1b24" alt="Tested up to"></a>
<a href="https://wordpress.org/plugins/compatwise/"><img src="https://img.shields.io/wordpress/plugin/required-php/compatwise?style=flat-square&color=1e1b24" alt="Requires PHP"></a>
<img src="https://img.shields.io/badge/Plugin%20Check-0%20errors-16A34A?style=flat-square" alt="Plugin Check: 0 errors, 0 warnings">
<a href="LICENSE"><img src="https://img.shields.io/badge/license-GPLv2%2B-1e1b24?style=flat-square" alt="GPLv2 or later"></a>
</p>

<p>
<a href="https://wordpress.org/plugins/compatwise/"><img src="https://img.shields.io/badge/Download-WordPress.org-3858E9?style=for-the-badge&logo=wordpress&logoColor=white" alt="Download from WordPress.org"></a>
<a href="https://playground.wordpress.net/?plugin=compatwise&networking=yes&url=%2Fwp-admin%2Fadmin.php%3Fpage%3Dcompatwise"><img src="https://img.shields.io/badge/Try%20it-Live%20demo-1e1b24?style=for-the-badge&logo=wordpress&logoColor=white" alt="Try it in WordPress Playground"></a>
</p>

<p>
<a href="#why-compatwise"><b>Features</b></a>
&nbsp;·&nbsp;
<a href="#screenshots"><b>Screenshots</b></a>
&nbsp;·&nbsp;
<a href="#quick-start"><b>Quick start</b></a>
&nbsp;·&nbsp;
<a href="#privacy-and-outside-services"><b>Privacy</b></a>
&nbsp;·&nbsp;
<a href="#development"><b>Development</b></a>
</p>

</div>

<img src=".github/assets/banner.png" alt="Compatwise: Will your plugins work on the next PHP?" width="100%">

> **Now on WordPress.org:** [wordpress.org/plugins/compatwise](https://wordpress.org/plugins/compatwise/). Install it from **Plugins > Add New** in your dashboard.

## Why Compatwise

<table>
<tr>
<td width="33%" valign="top">

**One answer per plugin**<br>
Every plugin and theme gets one verdict for the PHP version you pick: Will break, Needs attention or Ready.

</td>
<td width="33%" valign="top">

**215 rules from php.net**<br>
Removed and deprecated functions, classes, ini settings and syntax from PHP 7.0 to 8.6, read from the official migration guides.

</td>
<td width="33%" valign="top">

**Fewer false alarms**<br>
Calls guarded by function_exists() and functions a plugin ships itself are shown as safe. Anything else can be marked "Not a problem".

</td>
</tr>
<tr>
<td width="33%" valign="top">

**Plugin health, if you agree**<br>
Closed, abandoned and untested plugins, with a link to find a maintained alternative. Asks before it contacts WordPress.org.

</td>
<td width="33%" valign="top">

**Your server's PHP**<br>
Whether your PHP is behind the latest patch, when security support ends, and a ready message for your host.

</td>
<td width="33%" valign="top">

**Built to finish**<br>
Short batches that never time out, no exec(), Site Health, CSV report and `wp compatwise check --php=8.5`.

</td>
</tr>
</table>

## Screenshots

<table>
<tr>
<td width="50%" valign="top"><img src=".github/assets/screenshot-1.png" alt="Results: one verdict per plugin and theme, grouped by what to do next, for PHP 8.4, 8.5 or 8.6."><br><sub>Results: one verdict per plugin and theme, grouped by what to do next, for PHP 8.4, 8.5 or 8.6.</sub></td>
<td width="50%" valign="top"><img src=".github/assets/screenshot-2.png" alt="The check runs live: every plugin and theme, the file being read and the time left."><br><sub>The check runs live: every plugin and theme, the file being read and the time left.</sub></td>
</tr>
<tr>
<td width="50%" valign="top"><img src=".github/assets/screenshot-3.png" alt="Details: each finding with its file, line and how to fix it."><br><sub>Details: each finding with its file, line and how to fix it.</sub></td>
<td width="50%" valign="top"><img src=".github/assets/screenshot-4.png" alt="A ready message for your host when your server's PHP is behind."><br><sub>A ready message for your host when your server's PHP is behind.</sub></td>
</tr>
<tr>
<td width="50%" valign="top"><img src=".github/assets/screenshot-5.png" alt="Settings in plain words: default PHP version, WordPress.org status, Live warnings and your data."><br><sub>Settings in plain words: default PHP version, WordPress.org status, Live warnings and your data.</sub></td>
</tr>
</table>

## Quick start

1. In your dashboard go to **Plugins > Add New**, search for **Compatwise** and click **Install Now**. Or [download it from WordPress.org](https://wordpress.org/plugins/compatwise/).
2. Activate it.
3. Open **Compatwise** in the admin menu and click once. There is nothing to set up.

## How it works

Compatwise reads each plugin and theme file on your own server, without running it, and matches it against the PHP migration rules for the version you choose. Results are saved, so the Plugins screen and Site Health show them without scanning again.

## Privacy and outside services

Compatwise works without any outside service: the code scan runs on your own server. Only if you agree, on the first screen or in Compatwise > Settings, it asks one service, WordPress.org (api.wordpress.org), in two ways that WordPress itself already uses:

1. The Plugin Directory API, through `plugins_api()`, the same call as the Add Plugins screen.
2. The PHP version check, through `wp_check_php_version()`, the same call behind the "PHP update required" notice on the Dashboard. It sends your PHP version number only, and the answer is cached.

* **What is sent and when:** the folder name (slug) of each installed plugin, one request per plugin, and your PHP version number, when you open the Compatwise screen, run a check there or run it with WP-CLI. The Plugins screen and Site Health only show saved results and send nothing. Nothing is sent before you agree, and you can switch it off at any time, which also deletes what was fetched. Answers are cached for 12 hours. Nothing is sent in the background, and nothing about your site's content, users or visitors is sent.
* **Why:** to read each plugin's public status: whether it is closed, when it was last updated, which WordPress version it was tested with, and its latest version.
* **Service provider:** WordPress.org. Privacy policy: https://wordpress.org/about/privacy/

Plugins that are not listed on WordPress.org (premium or custom plugins) are shown as "Not on WordPress.org". Their code is still scanned on your own server.

## WP-CLI

```bash
wp compatwise check --php=8.5
wp compatwise check --php=8.6 --format=json
```

## Requirements

| | |
|---|---|
| WordPress | 6.6 or later (tested up to 7.2) |
| PHP | 7.4 or later (tested on 7.4 and 8.5) |
| Database | MySQL, MariaDB or SQLite |
| Account, API key or cloud | None |

## Development

```bash
git clone https://github.com/ReadyMadeWP/compatwise.git
cd compatwise

# A local test site with the plugin mounted (no Docker needed)
npx @wp-playground/cli@latest server --mount=.:/wordpress/wp-content/plugins/compatwise --login --blueprint=.github/dev-blueprint.json

# The same checks we run before every release: Plugin Check plus WP_DEBUG on PHP 7.4 and 8.5
bash bin/presubmit/run.sh
```

- Main file: `compatwise.php`. Plain PHP, JS and CSS, no build step.
- Follow the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/). Escape output, sanitise input, check capabilities and nonces.
- See [CONTRIBUTING.md](CONTRIBUTING.md) and [SECURITY.md](SECURITY.md).

## Releasing (maintainers)

Releases go to WordPress.org from GitHub Actions.

1. Bump the version in `compatwise.php` (header and `COMPATWISE_VERSION`) and `Stable tag` in `readme.txt`, and add a changelog entry.
2. Push a tag equal to that version, for example `git tag 1.1.1 && git push origin 1.1.1`.
3. The **Deploy to WordPress.org** workflow checks that all versions match, builds the package from `.distignore`, commits trunk and the new tag to SVN, and attaches the zip to a GitHub release.

Banners, icons and screenshots in `.wordpress-org/` update on their own when they change on `main`. The repository needs the `SVN_USERNAME` and `SVN_PASSWORD` secrets.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

GPLv2 or later. See [LICENSE](LICENSE).

Made by [Pritam Sonone](https://profiles.wordpress.org/digitalpritam/).
