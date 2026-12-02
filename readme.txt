=== OtterSynca - Git Deployment & Sync Tool ===
Contributors: cyferweb
Donate link: https://buymeacoffee.com/cyfer
Tags: deployment, github, git, developer-tools, updates
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manually deploy your own plugins and themes from GitHub to WordPress, with branch selection and deployment status.

== Description ==

OtterSynca is a developer tool for manually deploying your own WordPress plugins and themes from GitHub repositories. Choose the repository, branch, package type and destination slug, then explicitly start a deployment from the administrator screen.

The Free plugin includes:

* Manual deployment of one configured repository.
* Public repositories without a GitHub token, subject to GitHub API limits.
* Private repository access using a GitHub personal access token.
* Branch selection, deployment status and the deployed commit identifier.
* Package checks, staged replacement and recovery of the previous directory when replacement fails.
* Nonce and administrator-capability checks for deployment requests.

The repository root must contain the installable plugin or theme. OtterSynca does not run Composer, npm or other build commands. It does not deploy a whole WordPress installation, migrate a database, synchronize media or publish page-builder content.

Always test your code in staging and keep an independent backup. Successful file deployment does not verify the functionality of your code. Direct writable filesystem access and the PHP ZIP extension are required. Archive limits are 100 MB compressed, 250 MB extracted and 10,000 entries.

= External service: GitHub =

GitHub is required to retrieve the configured repository. OtterSynca contacts api.github.com and GitHub archive download hosts only when an administrator starts a deployment. The requests identify the repository owner/name, selected branch or resolved commit, and the OtterSynca version. A token is sent to GitHub only when configured. Do not grant access to repositories the plugin does not need.

For private repositories, use a fine-grained token limited to the selected repository with Contents: read-only permission. Organization approval may be required. GitHub rate limits and service availability apply.

* GitHub API documentation: https://docs.github.com/en/rest
* GitHub terms: https://docs.github.com/en/site-policy/github-terms/github-terms-of-service
* GitHub privacy statement: https://docs.github.com/en/site-policy/privacy-policies/github-general-privacy-statement

The plugin does not send telemetry to the developer. Support and contribution links open external websites only when clicked.

= Optional separate Pro add-on =

The Free plugin is fully usable without a contribution or Pro activation. The separate Pro add-on is distributed outside WordPress.org. Any contribution through Buy Me a Coffee gives access to that add-on after verification by the team. Visit https://ottersynca.com/#planos for the contribution and delivery process. Premium deployment code is not included or unlocked inside this Free package.

= Development and support =

Source: https://github.com/fernandocyfer/otter-synca
Issues: https://github.com/fernandocyfer/otter-synca/issues

== Installation ==

1. Upload the otter-synca folder to /wp-content/plugins/, or install its ZIP using Plugins > Add New > Upload Plugin.
2. Activate OtterSynca.
3. Open OtterSynca > Settings and enter the repository in owner/repository format.
4. Choose a branch, Plugin or Theme, and a destination slug.
5. For a private repository, configure a fine-grained token with read-only repository access.
6. Save settings, review your independent backup, then click Deploy Now.
7. Check the deployment status, commit identifier and the site itself.

== Frequently Asked Questions ==

= Does Free require a payment or contribution? =
No. All functionality included in Free remains available without payment, contribution or license activation.

= Can I use a public repository without a token? =
Yes. GitHub's unauthenticated API limits apply. A token can provide a higher limit and is required for private repositories.

= Does Free deploy automatically when I push code? =
No. Free deploys only when an administrator clicks Deploy Now. Automation is implemented in the separate Pro add-on, not in the Free package.

= Can I deploy arbitrary ZIP files or URLs? =
No. Configure a GitHub repository. OtterSynca resolves the selected branch to an immutable commit and retrieves that commit's archive from GitHub.

= Is there a full-site backup or guaranteed rollback? =
No. Free stages the new directory and temporarily preserves the previous target directory during replacement. It tries to restore that directory if replacement fails. It does not back up your database, uploads or whole site. Keep an independent backup and recovery plan.

= Can the plugin replace its own directory? =
No. Update OtterSynca itself using the normal WordPress plugin installation/update flow.

= What happens when I uninstall it? =
OtterSynca removes its saved configuration and deployment status. It does not uninstall the plugins or themes you deployed.

= How do I receive Pro after contributing? =
Send your Buy Me a Coffee contribution reference or the email used for the contribution to contato@cyfer.com.br. The team verifies it and provides the separate add-on and activation instructions. Delivery is not automated by Free.

== Screenshots ==

1. Manual deployment screen with repository, branch and commit status.
2. Settings for repository access and destination.
3. Getting started and support.

== Changelog ==

= 1.0.3 =
* Separate Pro webhook functionality from the Free distribution.
* Allow public GitHub repositories without a token.
* Validate plugin/theme headers before changing the target directory.
* Prevent deployments from replacing OtterSynca's own directory.
* Use WordPress filesystem APIs for copying, replacement and cleanup.
* Clarify GitHub service usage, configuration, contribution and delivery.
* Prepare a clean package for WordPress.org review.

= 1.0.2 =
* Hardened archive paths, credential storage and deployment staging.
* Improved admin feedback and translations.

= 1.0.1 =
* Internationalization and security improvements.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.3 =
Free remains a standalone manual deployment tool. Automatic deployment is provided by the separate Pro add-on. Review the package requirements and test in staging before updating production code.
