# Trailstock — Inventory Dashboard

**[Live Demo](https://vldslvr.github.io/responsive-ui-bug-fixing/)**

Trailstock is an independent portfolio demo that simulates a small bug-fixing assignment on an existing inventory dashboard. The outdoor shop and its 14 products are fictional. This project was created for practice and does not represent commercial client work.

PHP 8.3 renders the HTML5 dashboard and calculates stock totals. CSS Grid and media queries handle the layout. Vanilla JavaScript filters products by name, category and stock status. The summary always covers the full catalog.

## Mobile comparison (390 px)

| Before | After |
| --- | --- |
| <img src="docs/screenshots/before-mobile-390.png" width="300" alt="The filter row extends beyond the header and the product table scrolls horizontally."> | <img src="docs/screenshots/after-mobile-390.png" width="300" alt="Summary cards fit in two columns, filters stack vertically and each product has a labeled card."> |

## Three fixes

| Defect | Fix |
| --- | --- |
| The product section forced the page to scroll horizontally on narrow screens. | Removed the 620 px minimum width. At 900 px and below, each table row becomes a card with labeled fields so all product details remain available. |
| Summary cards and filters were squeezed into single rows on phones. | Summary cards use two columns at 720 px and below. Filters switch to two columns at 900 px and stack at 540 px. |
| Reset filters kept the selected stock status, leaving some products hidden. | Reset now clears the search field and both dropdowns before updating the rows, result count and empty state. |

## Desktop after the fixes (1440 px)

<img src="docs/screenshots/after-desktop-1440.png" width="650" alt="Desktop dashboard with four summary cards, a single row of filters and the six-column inventory table">

## Run locally

With PHP 8.3 installed, run the built-in server from the project root.

```sh
php -S 127.0.0.1:8000
```

Open [Trailstock](http://127.0.0.1:8000/) in a browser. Press Ctrl+C to stop the server. No database, external packages or build step is required.

## Build the static demo

From the project root, run the following command with Bash and PHP 8.3 installed.

```sh
./scripts/build-demo.sh
```

Open `docs/index.html` directly in a browser to preview the demo. The PHP app calculates stock statuses and totals on each request. The static page captures them at build time and uses the same CSS and interactive JavaScript filters without a PHP server. Rebuild after changing the template, catalog or assets.

The output is ready for GitHub Pages to serve from `/docs` on `main`. The script preserves `docs/screenshots/` and does not publish anything.

## Compare versions

The `baseline` tag contains the three intentional defects. The `fixed` tag contains the corrected implementation. To inspect the changes without switching branches, run

```sh
git diff baseline fixed
```

## Verification

- **Manual layout checks in Chrome DevTools** at 320, 390, 768, 1024 and 1440 px confirmed that the page fit the viewport without horizontal scrolling. Cards and filters adapted to the available width, all product fields remained accessible on mobile, and the desktop layout was preserved.
- **Manual interaction checks** confirmed that search, combined filters, empty results and repeated resets worked as expected. Keyboard focus stayed visible during navigation. No console errors were observed.
- **Code checks** passed for PHP and JavaScript syntax and for JavaScript behavior with a simulated DOM. PHP classified 0 units as out of stock, 1 and 5 as low stock, and 6 as in stock.

## Limitations

The catalog is read-only and uses synthetic data. Verification did not include automated browser tests, cross-browser testing or screen reader testing.
