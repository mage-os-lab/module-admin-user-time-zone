# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## 1.0.1
### Added
- **Timezone** field in the admin user form (System > Permissions > All Users).
- Italian translation (`i18n/it_IT.csv`).
- MIT `LICENSE` file.
### Fixed
- The module could not be loaded: classes used the `Vendor\AdminTimezone` namespace while `composer.json` autoloaded `MageOS\NewsletterCoupon`. Everything now lives in `MageOS\AdminUserTimeZone`.
- `etc/adminhtml/di.xml` had no `<config>` root, so the plugin was never registered.
- An invalid time zone saved on a user no longer breaks the admin: the store time zone is used instead.
### Changed
- The `timezone` column is added by a Schema Patch instead of a Data Patch.
- `module.xml` loads after `Magento_Backend` and `Magento_User`; `composer.json` declares the PHP and Magento module versions it needs.

## 1.0.0
### Added
- First Commit