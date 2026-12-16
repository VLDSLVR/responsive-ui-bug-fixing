# Trailstock — Inventory Dashboard

Trailstock is a standalone portfolio demo for a fictional outdoor gear shop. It uses original illustrations and synthetic product data. It does not represent commercial client work.

## Run locally

From the project root with PHP 8.3 installed, run

```sh
php -S 127.0.0.1:8000
```

Open [Trailstock](http://127.0.0.1:8000/) in a browser. Press Ctrl+C to stop the server. No installation or build step is required.

## Baseline behavior

Search by product name and combine category and stock filters. The summary covers the entire catalog. Low stock means 1–5 units.

This initial version intentionally includes mobile overflow, cramped summary and filter layouts at 390px, and a reset button that retains the selected stock status. These issues are included for a future bug-fixing case study.
