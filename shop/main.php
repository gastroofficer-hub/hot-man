<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Přidání do košíku
if (isset($_GET['add'])) {
    $product_id = $_GET['add'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += 1;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header('Location: main.php');
    exit;
}

// Odebrání z košíku
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] -= 1;
        if ($_SESSION['cart'][$product_id] <= 0) {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header('Location: main.php');
    exit;
}

$products = [
    1 => ['Tričko', 299, 'https://www.armyshop.cz/Image/ImageByFileName/QwA6AFwAQgBlAG4AZQBmAGkAdABcAFcAZQBiAHMAXABDAGEAdABhAGwAbwBnAHUAZQBJAG0AYQBnAGUAcwBcADEAMAAzADcANwA0AFwAMQAwADMANwA3ADQAXwBjAHIAbgAuAHAAbgBnAA%3d%3d?size=Big'],
    2 => ['Mikina', 899, 'https://www.armyshop.cz/Image/ImageByFileName/QwA6AFwAQgBlAG4AZQBmAGkAdABcAFcAZQBiAHMAXABDAGEAdABhAGwAbwBnAHUAZQBJAG0AYQBnAGUAcwBcADEAMAAyADgAOQA0AFwAMQAwADIAOAA5ADQAYwByAG4AMAAxAC4AagBwAGUAZwA%3d?size=Big'],
    3 => ['Kalhoty', 799, 'https://www.armyshop.cz/Image/ImageByFileName/QwA6AFwAQgBlAG4AZQBmAGkAdABcAFcAZQBiAHMAXABDAGEAdABhAGwAbwBnAHUAZQBJAG0AYQBnAGUAcwBcADEAMAAwADUANAAzAFwAMAAxADMAOAAzAGgALgBqAHAAZwA%3d?size=Big'],
    4 => ['Bunda', 1599, 'https://www.armyshop.cz/Image/ImageByFileName/QwA6AFwAQgBlAG4AZQBmAGkAdABcAFcAZQBiAHMAXABDAGEAdABhAGwAbwBnAHUAZQBJAG0AYQBnAGUAcwBcADEAMAAzADEAOAAwAFwAMgAwAC0AMwA1ADkAOAAtADYAMwAtAHMAaABvAHAALgBqAHAAZwA%3d?size=Big'],
];

function getCartTotal() {
    global $products;
    $total = 0;
    foreach ($_SESSION['cart'] as $id => $count) {
        $total += $products[$id][1] * $count;
    }
    return $total;
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>HotMan - Obchod s oblečením</title>
    <link rel="stylesheet" href="style/style.css" >
    <link rel="icon" type="image/png" sizes="32x32" href="images/logo.png">
<link rel="icon" type="image/png" sizes="16x16" href="images/logo.png">

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Košík
        var cartToggle = document.getElementById('cart-toggle');
        var cartPanel  = document.getElementById('cart-panel');
        var closeCart  = document.getElementById('close-cart');

        if (localStorage.getItem('cartOpen') === '1') {
            cartPanel.classList.add('open');
        }
        cartToggle.addEventListener('click', function(e) {
            e.preventDefault();
            cartPanel.classList.add('open');
            localStorage.setItem('cartOpen', '1');
        });
        closeCart.addEventListener('click', function() {
            cartPanel.classList.remove('open');
            localStorage.setItem('cartOpen', '0');
        });

        // Filtrování produktů
        var filterLinks = document.querySelectorAll('.filter-link');
        var productCards = document.querySelectorAll('.product-card');
        filterLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                var filter = this.getAttribute('data-filter');
                productCards.forEach(function(card) {
                    var title = card.querySelector('.product-title').textContent.trim();
                    if (filter === '*' || !filter || title === filter) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
    </script>
</head>
<body>
<nav class="topnav">
<a href="main.php" class="logo">
    <img src="images/logo.png" alt="Logo firmy" style="height:100px; width:auto;">
</a>
    <ul>
        <li class="dropdown">
            <a href="#" class="filter-link" data-filter="*">Oblečení, obuv ▼</a>
            <div class="dropdown-content">
                <a href="#" class="filter-link" data-filter="Bunda">Bundy</a>
                <a href="#" class="filter-link" data-filter="Mikina">Mikiny</a>
                <a href="#" class="filter-link" data-filter="Kalhoty">Kalhoty</a>
                <a href="#" class="filter-link" data-filter="Tričko">Trička</a>
                <a href="#" class="filter-link" data-filter="Boty">Boty</a>
            </div>
        </li>
        <li class="dropdown">
            <a href="#" class="filter-link" data-filter="*">Batohy a brašny ▼</a>
            <div class="dropdown-content">
                <a href="#" class="filter-link" data-filter="Batoh">Batohy</a>
                <a href="#" class="filter-link" data-filter="Brašna">Brašny</a>
            </div>
        </li>
        <li class="dropdown">
            <a href="#" class="filter-link" data-filter="*">Vybavení ▼</a>
            <div class="dropdown-content">
                <a href="#" class="filter-link" data-filter="Batoh">Opasky</a>
                <a href="#" class="filter-link" data-filter="Pouzdro">Pouzdra</a>
                <a href="#" class="filter-link" data-filter="Nůž">Nože</a>
            </div>
        </li>
        <li><a href="#">Outdoor</a></li>
        <li><a href="about.php">O nás</a></li>
    </ul>
   <div class="cart-icon">
        <a href="#" id="cart-toggle">
            <span class="cart-nav-icon" style="font-size:1.42em;vertical-align:-4px;">🛒</span>
            <span class="cart-nav-label">Košík</span>
            <span class="cart-count" style="color:#ff5555;font-weight:bold;">(<?= array_sum($_SESSION['cart']); ?>)</span>
        </a>
    </div>
</nav>
<header>
    <h1>HotMan.cz</h1>
    <p class="subtitle">Policejní a vojenský e-shop | Pro službu – pro výkon</p>
</header>
<div class="main-content">
    <div class="product-grid">
        <?php foreach ($products as $id => $product): ?>
            <div class="product-card">
                <img src="<?= $product[2] ?>" alt="<?= htmlspecialchars($product[0]) ?>">
                <div class="product-title"><?= htmlspecialchars($product[0]) ?></div>
                <div class="product-price"><?= $product[1] ?> Kč</div>
                <a href="main.php?add=<?= $id ?>" class="btn-add">Přidat do košíku</a>
            </div>
        <?php endforeach; ?>
    </div>
    <aside id="cart-panel" class="cart-panel">
        <div class="cart-header">
            <span class="cart-icon-panel" style="font-size:2em;">🛒</span>
            <h2>Tvůj košík</h2>
            <span id="close-cart" class="cart-close">&times;</span>
        </div>
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="cart-empty"><p>Košík je prázdný.</p></div>
        <?php else: ?>
            <ul class="cart-list">
            <?php foreach ($_SESSION['cart'] as $id => $count): ?>
                <li>
                    <img src="<?= $products[$id][2] ?>"
                        alt="<?= htmlspecialchars($products[$id][0]) ?>"
                        class="cart-img" />
                    <span class="cart-product"><?= htmlspecialchars($products[$id][0]) ?></span>
                    <span class="cart-count">× <?= $count ?></span>
                    <span class="cart-price"><?= $products[$id][1] * $count ?> Kč</span>
                    <a href="main.php?remove=<?= $id ?>" class="btn-remove">🗑️</a>
                </li>
            <?php endforeach; ?>
            </ul>
            <div class="cart-total">Celkem: <span><?= getCartTotal() ?> Kč</span></div>
            <a href="platba.php" class="btn-pay">K platbě</a>
        <?php endif; ?>
    </aside>
</div>
</body>
</html>
