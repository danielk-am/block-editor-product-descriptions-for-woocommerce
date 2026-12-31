# Working on Product Descriptions

Read [DESIGN.md](DESIGN.md) for editor layout and [SECURITY.md](SECURITY.md) for data boundaries.

- Link a GitHub issue to a feature branch and pull request. Keep the main plugin header, PDBLOCKS_VERSION, Stable tag and changelog aligned.
- The entry file registers HPOS and checkout block support. Keep one declaration per feature on before_woocommerce_init.
- Run `php tests/compatibility.php` and `node --check assets/js/editor.js` from the root. The PHP test uses a standalone mock. Run tests/run.php only in a disposable WordPress admin environment.
- Check .github/workflows/quality.yml for the static gate and the HPOS enabled and disabled jobs. Package with .distignore and retain assets/css and assets/js.
