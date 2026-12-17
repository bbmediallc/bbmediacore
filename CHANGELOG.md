# Changelog

Each `## [version]` section becomes the release notes on GitHub.

## [2.4.0] - 2026-12-17

### Changed
- WordPress no longer asks admins to confirm the administration email after
  logging in ("Remind me later" / "The email is correct"). The email itself
  doesn't change, and still gets WordPress's notices.

## [2.3.0] - 2026-12-16

### Changed
- WordPress updates no longer add that year's new default theme (Twenty
  Twenty-Five, etc.) to the site. WordPress itself still updates as normal,
  and themes already installed still get their updates. This uses WordPress's
  own CORE_UPGRADE_SKIP_NEW_BUNDLED setting; a site can turn it back on by
  setting it to false in wp-config.php.

## [2.2.0] - 2026-12-08

### Added
- Lead source: one Hidden field with the Parameter Name `bb_first_touch`
  now records everything in one line, e.g. `Google Organic | Referrer:
  https://www.google.com/ | Landing: /services | Campaign: google / cpc /
  spring`. Empty parts are left out. The four separate parameters still work.

### Changed
- The Lead source note on Brand Settings > Features says what each
  parameter records, instead of reading as "pick one of four".

## [2.1.0] - 2026-12-08

### Added
- First-touch lead source tracking for Gravity Forms, off by default. Turn
  it on per site under Dashboard > Brand Settings > Features. A small inline
  script (no extra file or request) saves how a visitor first found the
  site in a first-party cookie named `bb_ft` for 90 days and never
  overwrites it. When a Gravity Form is submitted, Hidden fields with these
  Parameter Names are filled in:
  - `bb_lead_source`: Google Ads, Facebook/Instagram, AI Assistant, Google
    Organic, Other Search, Other Website, Direct, or Unknown (no cookie:
    JavaScript or cookies blocked, or a bot)
  - `bb_first_referrer`: the site the visitor came from
  - `bb_first_landing`: the first page they saw
  - `bb_first_campaign`: utm_source / utm_medium / utm_campaign
  The source is worked out when the form is submitted, so page caching
  doesn't affect it. No names, emails or IP addresses are stored.

## [2.0.10] - 2026-10-30

### Fixed
- WordPress could silently turn off auto-updates for this plugin. It is
  hidden on the Plugins page from everyone but the brand admin, and when
  anyone else turned any plugin's auto-updates on or off, WordPress dropped
  the plugins it couldn't see from the auto-update list. The plugin now
  stays in that list while auto-update settings change, so its setting
  keeps whatever was chosen. It stays hidden on the Plugins page.

## [2.0.9] - 2026-10-27

### Added
- Elementor editor: a link field's options (open in new window, nofollow,
  custom attributes) are always visible instead of hidden behind the gear
  icon, so they're harder to forget. Moved here from B&B Media Elementor
  Add-Ons and the CountyOps Addon. Editor only; the live site doesn't change.

### Fixed
- Switching users with the User Switching plugin (or switching back) now
  lands on the custom dashboard instead of the default WordPress one, and
  User Switching's "Switched to..." notice still shows.

## [2.0.8] - 2026-10-26

### Added
- A featured image thumbnail column on the Pages list (a gray placeholder
  when a page has none), moved here from B&B Media Elementor Add-Ons. Sites
  still on an older Add-Ons keep its column and don't get a second one.

## [2.0.7] - 2026-10-26

### Added
- Font Awesome 7 (from cdnjs) on every front-end page, moved here from B&B
  Media Elementor Add-Ons, so every site with BB Media Core has it. Same
  "font-awesome-7" handle, so sites still on an older Add-Ons load it once.

## [2.0.6] - 2026-10-22

### Fixed
- The Updates screen said "Compatibility with WordPress 7.1.3: Not tested".
  "Tested up to: 7.1" covers every 7.1.x release, but WordPress compared it
  with the full version. On any 7.1.x site the update now reports that
  version as tested; a new branch (7.2) still needs the header raised.

## [2.0.5] - 2026-10-20

### Added
- Multisite: when network-activated, the company and company settings are
  set once for the whole network (from Dashboard > Brand Settings on any
  site). Tutorials stay per site. Activated on a single site, nothing changes.
- Network activation also turns off network-activated old K&C or Pace
  plugins.

### Fixed
- Multisite: visiting Network Admin's dashboard redirected to the main
  site's custom dashboard, and Network Admin's Dashboard menu was hidden.

## [2.0.4] - 2026-10-20

### Fixed
- The Updates screen said "Compatibility with WordPress ...: Not tested".
  WordPress reads that from the update information, not the installed
  plugin, so the updater now sends "Tested up to", "Requires at least" and
  "Requires PHP" from the plugin header.

### Changed
- The plugin is always named BB Media Core (Plugins page and "View
  details"), whichever company is active. Only support@bandbmedia.com sees
  it there. The per-company "Plugin name" and "Plugin description"
  settings are removed.

## [2.0.3] - 2026-10-20

### Fixed
- Screens other plugins open at `/wp-admin/?...` (WooCommerce's email
  preview, Gravity Forms' entry column picker) were sent to the custom
  dashboard. Only a plain visit to `/wp-admin/` is redirected now.
- WooCommerce customers were offered the custom dashboard and support
  form. They now get neither, and the support form rejects their tickets.

### Security
- Company settings files are now `brands/<id>/brand.php` instead of
  `brand.json`, so visitors can't open them in a browser to read the
  support email addresses.

### Changed
- Tested up to WordPress 7.1.

## [2.0.2] - 2026-10-20

### Changed
- WordPress's update screens always show the B&B Media icon, to match the
  "BB Media Core" name WordPress shows there, whichever company is active.
- Only support@bandbmedia.com sees this plugin on the Plugins page, and its
  available updates on the Updates screen and in the update counts.
  Background auto-updates still run.

## [2.0.1] - 2026-10-20

### Fixed
- The Plugins page "Enable auto-updates" link now always shows for this
  plugin. WordPress hid it whenever GitHub couldn't be reached, such as
  while the repository is private.
- Added an `Update URI` header so WordPress.org never offers a different
  plugin with the same folder name as an update.

### Changed
- Brand Settings company picker: the radio button now sits next to the
  company name instead of above the logo.
- Brand Settings company list: the "Type" column is replaced by each
  company's support ticket recipients.

## [2.0.0] - 2026-10-20

The all-in-one release: one plugin for B&B Media, KNC Marketing and Pace
Marketing, with Brand Settings and Tutorials. See 1.7.0 and 1.7.1 below
for everything that changed since 1.6.6.

### Fixed
- KNC and Pace logos were invisible in Brand Settings (SVG logos had no size).

### Changed
- Dashboard > Tutorial Videos only appears while tutorials are enabled.

## [1.7.1] - 2026-10-20

### Changed
- Brand Settings and Tutorial Videos moved from the Settings menu to the
  Dashboard menu (still visible only to support@bandbmedia.com).
- KNC support tickets no longer go to chelsey@kncmarketingagency.com.

## [1.7.0] - 2026-10-20

One plugin now serves B&B Media, KNC Marketing and Pace Marketing (and any
company added later). It replaces the separate `knccore` and `pacecore` plugins.

### Added
- Brand choice on first activation, shown only to support@bandbmedia.com.
  Sites updating from BB Media Core 1.6.x are set to B&B Media automatically.
- Settings > Brand Settings panel (support@bandbmedia.com only): switch the
  active company, edit any company's name, logos, colors, support emails and
  blog feed, or add a new company.
- The Plugins page shows the active company's plugin name and description.
- Activating on a site that still runs the old `knccore` or `pacecore` plugin
  turns the old plugin off and pre-selects that company.
- Tutorials: an optional Dashboard > Tutorials page listing video links
  (e.g. Loom), turned on per site under Brand Settings > Features. The list is
  edited at Settings > Tutorial Videos (support@bandbmedia.com only), with
  drag-to-reorder. Needs no other plugin.
- Sites running the one-off ACF tutorials version have their videos copied
  over automatically, with tutorials turned on.
- New brand color "Accent" (tutorial icons).
- Test channel: sites with `define('BBCORE_UPDATE_CHANNEL', 'beta');` in
  wp-config.php are also offered pre-release versions (tags like
  `v1.7.0-beta.1`). All other sites ignore them.
- Support ticket emails include the site's address.
- The login logo links to the company's website instead of wordpress.org.

### Changed
- KNC's dashboard uses KNC navy and orange instead of B&B blue.
- Pace's login box uses Pace navy and green instead of KNC's navy and orange.
- KNC and Pace now update from GitHub like B&B Media, and get the B&B login
  button styling in their own colors.
- All three companies use the same login layout and fixes (B&B's centered
  box, plus KNC/Pace's form background, input focus and icon font fixes).

### Fixed
- Update check compared against a hard-coded "1.6.5" instead of the
  installed version.
- Update check called GitHub every time WordPress read its update list.
  It now runs only when WordPress refreshes updates, cached for 1 hour
  (10 minutes after a failed check). Dashboard > Updates > "Check again"
  always asks GitHub fresh.
- Removed the after-update "reactivate" step, which could never run: a
  deactivated plugin's code isn't loaded.
- Support form no longer accepts submissions from logged-out visitors.
- Dashboard paragraph spacing rule (`custom-dashboard-layout p`) was missing
  its leading dot.
- Release zip no longer contains `.DS_Store` / `__MACOSX` files.

## [1.6.6]

Last release before this repository. KNC Core and Pace Marketing Core were
maintained as separate copies.
