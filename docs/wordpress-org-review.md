# OtterSynca Free 1.0.3 — review notes

This is a review candidate. Do not submit or publish a release before the owner reviews it.

## Distribution boundaries

Free is a complete manual developer deployment tool. It has no license check, contribution requirement, execution quota or trial expiry. Pro is a separate add-on hosted outside WordPress.org. Its webhook implementation and locked settings were removed from the Free package. Promotional/support links are restricted to the plugin's own administrator screens.

## External code and developer-tool review

The plugin deliberately retrieves user-selected source code from GitHub and installs it as a plugin or theme. An administrator must explicitly configure a repository/branch and manually initiate deployment. This developer-tool behavior must be disclosed for case-by-case review under the directory guidelines, particularly sections 5 and 8. Passing Plugin Check does not establish acceptance of that behavior.

The readme documents the GitHub service, transmitted information, authentication requirements, API documentation, terms and privacy policy. Pro installation/delivery is handled separately; Free does not download or install its own premium replacement.

## Package

Run `python3 scripts/package.py` to create `dist/otter-synca.zip`. The ZIP has a stable `otter-synca/` root. Git metadata, workflows, tests, scripts, documents, hidden files and old webhook instructions are excluded. The package is reproducible for the same source contents.

## Validation

`tests/deployment-regression.php` runs only through WP-CLI on an explicitly opted-in local site. It uses inert public fixtures in fernandocyfer/otter-synca-qa-fixtures and local malformed archives. It tests real plugin/theme downloads, replacement, path traversal, symbolic links, file-count limits, invalid package types, self-overwrite protection, concurrent deploy locking and recovery from a staged replacement failure.

GitHub Actions repeats the suite and Plugin Check using PHP 8.2 and PHP 8.5 with MySQL 8. Local validation also uses WordPress 7.1.5 with SQLite and PHP 8.2/8.5. The workflow also exercises the declared minimum combination, WordPress 5.0 and PHP 7.4, using the compatible official WP-CLI 2.12.0. Plugin Check runs on the current WordPress jobs because its own requirements exclude WordPress 5.0. Historical versions between these endpoints are not exhaustively covered.

The bundled Portuguese translations still use `load_plugin_textdomain()` so GitHub/manual ZIP installations can resolve `languages/` before WordPress.org language packs exist. Plugin Check reports a discouraged-function warning for this compatibility call. It is not suppressed; the warning is retained in reports for reviewer visibility.

## Delivery of Pro

Any contribution via https://buymeacoffee.com/cyfer is eligible for the separate Pro add-on. Delivery is manual after the maintainer verifies the reference or contribution email. The current Pro code uses EDD activation: provide a working key alongside the ZIP or first ship a tested contribution-based activation implementation. No automated receipt, email, license or lifetime-support guarantee has been configured in this Free preparation.

## Owner review before submission

- Review the Portuguese administrator interface, installation and manual deployment.
- Review the readme, external-service disclosure and package contents.
- Decide whether the declared minimum versions should be narrowed or tested further.
- Confirm the directory account/slug and provide actual screenshots to the submission.
- Submit only the Free ZIP after approval. Directory approval is performed by the WordPress Plugins team.

CI uses its temporary read-only GitHub token only for live fixture downloads to avoid shared-runner anonymous API limits. The public unauthenticated request contract is asserted separately, and real public deployments without tokens were verified locally. No CI token is written to options, artifacts or source files.
