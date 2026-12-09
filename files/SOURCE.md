# Bundled libraries

These folders hold Symfony libraries, unchanged apart from leaving out their tests. Each is MIT licensed, see the LICENSE file in its folder.

| Folder | Library | Version | Source |
|---|---|---|---|
| symfony-yaml | symfony/yaml | 7.4.25 (7.4 LTS, released 2026-11-27) | https://github.com/symfony/yaml |
| symfony-deprecation-contracts | symfony/deprecation-contracts | 3.8.1 | https://github.com/symfony/deprecation-contracts |
| symfony-polyfill-ctype | symfony/polyfill-ctype | 1.37.0 | https://github.com/symfony/polyfill-ctype |

symfony/yaml 7.4 is Symfony's long-term support version: PHP 8.2 or newer, bug fixes until November 2028 and security fixes until November 2029.

To update, replace each folder with the same files from a newer release tag on GitHub (leaving out Tests and phpunit.xml.dist), and update this table.
