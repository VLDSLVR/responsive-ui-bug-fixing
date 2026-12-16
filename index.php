<?php

$products = require __DIR__ . '/data/products.php';
$categories = array_unique(array_column($products, 'category'));
sort($categories);
$statuses = ['available' => 'In stock', 'low' => 'Low stock', 'out' => 'Out of stock'];
$counts = array_fill_keys(array_keys($statuses), 0);

foreach ($products as $index => $product) {
    $status = match (true) {
        $product['quantity'] === 0 => 'out',
        $product['quantity'] <= 5 => 'low',
        default => 'available',
    };
    $products[$index]['status'] = $status;
    $counts[$status]++;
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trailstock — Inventory Dashboard</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="assets/js/inventory.js" defer></script>
</head>
<body>
<svg width="0" height="0" aria-hidden="true" class="symbols" xmlns="http://www.w3.org/2000/svg">
    <symbol id="total" viewBox="0 0 24 24">
        <path d="m12 2 9 5v10l-9 5-9-5V7zM3 7l9 5 9-5m-9 5v10M7.5 4.5l9 5V13"/>
    </symbol>
    <symbol id="available" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
    </symbol>
    <symbol id="low" viewBox="0 0 24 24">
        <path d="M10.3 4a2 2 0 0 1 3.4 0l8 14a2 2 0 0 1-1.7 3H4a2 2 0 0 1-1.7-3zM12 10v4m0 3v.1"/>
    </symbol>
    <symbol id="out" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/><path d="M8 12h8"/>
    </symbol>
    <symbol id="pack" viewBox="0 0 40 40">
        <rect x="16" y="4" width="8" height="7" rx="3" fill="none" stroke="#34413f" stroke-width="2"/>
        <rect x="6" y="19" width="28" height="15" rx="4" fill="#34413f"/>
        <rect x="9" y="7" width="22" height="29" rx="6"/>
        <rect x="9" y="8" width="22" height="10" rx="4" fill="white" opacity=".21"/>
        <path d="M14 15v6m12-6v6M13 25h14" stroke="#303a39" stroke-width="2"/>
        <rect x="13" y="26" width="14" height="7" rx="2" fill="white" opacity=".18"/>
    </symbol>
    <symbol id="tent" viewBox="0 0 40 40">
        <path d="M1 31Q9 9 16 8l10 2q6 1 13 20l-14 4z"/>
        <path d="M1 31Q9 9 16 8q-5 4 9 26z" fill="#fff" opacity=".25"/>
        <path d="M5 31q5-13 10-17 0 6 7 19z" fill="#394747"/>
        <path d="m1 30 24 3 14-4" fill="none" stroke="#313d3d" stroke-width="2"/>
    </symbol>
    <symbol id="stove" viewBox="0 0 40 40">
        <path d="M18 23V12L7 9V5l4 6h18l4-6v4l-11 3v11z" fill="#414c4c"/>
        <path d="M14 13h12l-3 4h-6zM12 20h13v3H12z" fill="#89918f"/>
        <rect x="8" y="23" width="24" height="13" rx="5"/>
        <path d="M9 35h22" stroke="#424c4a" stroke-width="2"/><path d="M12 27h9v4h-9z" fill="#fff" opacity=".7"/>
    </symbol>
    <symbol id="poles" viewBox="0 0 40 40">
        <?php foreach ([0, 9] as $offset): ?>
            <g transform="translate(<?= $offset ?> 0) rotate(24 16 20)">
                <path d="M15 6h2v31h-2zM11 31h10v2H11z" fill="#35403f"/>
                <rect x="14" y="12" width="4" height="13" rx="1"/>
                <rect x="13" y="2" width="6" height="11" rx="2" fill="#35403f"/>
            </g>
        <?php endforeach ?>
    </symbol>
    <symbol id="bag" viewBox="0 0 40 40">
        <g transform="rotate(25 20 20)">
            <rect x="11" y="2" width="18" height="36" rx="9"/>
            <ellipse cx="20" cy="10" rx="6" ry="5" fill="#384344"/>
            <path d="M11 17h18m-18 6h18m-17 6h16" stroke="#fff" opacity=".45"/>
        </g>
    </symbol>
    <symbol id="bottle" viewBox="0 0 40 40">
        <rect x="15" y="3" width="10" height="8" rx="2" fill="#374443"/>
        <path d="M15 10h10q3 2 3 6v17q0 3-3 3H15q-3 0-3-3V16q0-4 3-6"/>
        <path d="M15 16v16" stroke="white" stroke-width="2" opacity=".35"/>
    </symbol>
</svg>
<header>
    <div class="container topbar">
        <div class="brand">
            <svg viewBox="0 0 40 32" width="38" height="32" aria-hidden="true">
                <path fill="#b7d99e" d="M1 28 16 3l4 7-11 18zm13 0 12-20 13 20h-8l-5-9-5 9z"/>
            </svg>
            Trailstock
        </div>
        <nav aria-label="Inventory sections">
            <a href="#overview">Overview</a>
            <a href="#products">Products</a>
        </nav>
    </div>
</header>
<main class="container" id="overview">
    <h1>Inventory</h1>
    <dl class="summary" aria-label="Stock overview">
        <?php foreach (['total' => 'Total products'] + $statuses as $key => $label): ?>
            <div class="card <?= $key ?>">
                <dt>
                    <svg class="icon" aria-hidden="true"><use href="#<?= $key ?>"/></svg>
                    <?= $label ?>
                </dt>
                <dd><?= $counts[$key] ?? count($products) ?></dd>
            </div>
        <?php endforeach ?>
    </dl>
    <section id="products" aria-labelledby="products-title">
        <div class="panel-heading">
            <h2 id="products-title">Products</h2>
            <span role="status" id="count"><?= count($products) ?> of <?= count($products) ?> products</span>
        </div>
        <form role="search" aria-label="Filter products">
            <div class="search">
                <svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                    <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                </svg>
                <input type="search" id="search" aria-label="Search by product name" placeholder="Search products…">
            </div>
            <select id="category" aria-label="Category">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option><?= escape($category) ?></option>
                <?php endforeach ?>
            </select>
            <select id="status" aria-label="Stock status">
                <option value="">All stock statuses</option>
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?= $key ?>"><?= $label ?></option>
                <?php endforeach ?>
            </select>
            <button type="button" id="reset">
                <svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                    <path d="M3 4v6h6M3 10a9 9 0 1 1 1 7"/>
                </svg>
                Reset filters
            </button>
        </form>
        <div class="table-wrap" tabindex="0" role="region" aria-labelledby="products-title">
            <table role="table" aria-labelledby="products-title">
                <thead role="rowgroup">
                    <tr role="row">
                        <th role="columnheader" scope="col">Product</th>
                        <th role="columnheader" scope="col">SKU</th>
                        <th role="columnheader" scope="col">Category</th>
                        <th role="columnheader" scope="col" class="number">Unit price</th>
                        <th role="columnheader" scope="col" class="number">Quantity</th>
                        <th role="columnheader" scope="col">Stock status</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    <?php foreach ($products as $product): ?>
                        <tr data-status="<?= $product['status'] ?>" role="row">
                            <th role="rowheader" scope="row">
                                <svg class="thumbnail" aria-hidden="true" fill="<?= escape($product['color']) ?>">
                                    <use href="#<?= escape($product['icon']) ?>"/>
                                </svg>
                                <?= escape($product['name']) ?>
                            </th>
                            <td role="cell" class="sku" data-label="SKU"><?= escape($product['sku']) ?></td>
                            <td role="cell" class="category" data-label="Category"><?= escape($product['category']) ?></td>
                            <td role="cell" class="number" data-label="Unit price">$<?= number_format($product['price'], 2) ?></td>
                            <td role="cell" class="number" data-label="Quantity"><?= $product['quantity'] ?></td>
                            <td role="cell"><span class="badge <?= $product['status'] ?>"><?= $statuses[$product['status']] ?></span></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div id="empty" hidden>
            <h3>No products found</h3>
            <p>Try a different product name or change your filters.</p>
        </div>
    </section>
</main>
</body>
</html>
