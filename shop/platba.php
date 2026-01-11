<?php
session_start();

$products = [
    1 => ['Tričko', 299],
    2 => ['Mikina', 899],
    3 => ['Kalhoty', 799],
    4 => ['Bunda', 1599],
];

function getCartTotal() {
    global $products;
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $id => $count) {
            $total += $products[$id][1] * $count;
        }
    }
    return $total;
}

$dopravy = [
    'ppl' => ['PPL Odběrná místa', 55],
    'ppl_adresa' => ['PPL na adresu', 80],
    'zasilkovna' => ['Zásilkovna', 70],
    'balikovna' => ['Balikovna', 60],
    'osobni' => ['Osobní odběr', 0],
];
$platby = [
    'online' => ['Online kartou', 0],
    'bank' => ['Převodem', 0],
    'dobirka' => ['Dobírka', 60],
    'prevzeti' => ['Při převzetí', 0],
];

$order_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['cart'] = [];
    $order_sent = true;
}

$doprava = $_POST['doprava'] ?? 'ppl';
$platba = $_POST['platba'] ?? 'online';
$mezisoucet = getCartTotal();
$doprava_cena = $dopravy[$doprava][1];
$platba_cena = $platby[$platba][1];
$celkem = $mezisoucet + $doprava_cena + $platba_cena;
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Platba – HotMan.cz</title>
    <link rel="stylesheet" href="style/style2.css">
</head>
<body>
    <div class="army-strip-top"></div>
    <div class="army-strip-bottom"></div>
<div class="background-animated-izs">
<div class="background-tape">
<div class="tape-full tape-full1"></div>
<div class="tape-full tape-full2"></div>
<div class="tape-full tape-full3"></div>
<div class="tape-full tape-full4"></div>
<div class="tape-full tape-full5"></div>
<div class="tape-full tape-full6"></div>
<div class="tape-full tape-full7"></div>
<div class="tape-full tape-full8"></div>
<div class="tape-full tape-full9"></div>
<div class="tape-full tape-full10"></div>
<div class="tape-full tape-full11"></div>
<div class="tape-full tape-full12"></div>
<div class="tape-full tape-full13"></div>
<div class="tape-full tape-full14"></div>
<div class="tape-full tape-full15"></div>
<div class="tape-full tape-full16"></div>
<div class="tape-full tape-full17"></div>
<div class="tape-full tape-full18"></div>
<div class="tape-full tape-full19"></div>
<div class="tape-full tape-full20"></div>
</div>

    <div class="army-strip-top"></div>
    <div class="army-strip-bottom"></div>
</div>
<div class="checkout-wrapper">
    <div class="checkout-form">
        <div class="form-header">
            <span class="icon">🚚</span>
            Dodací údaje a platba
        </div>
        <?php if ($order_sent): ?>
            <div class="checkout-order-success">Děkujeme! Objednávka byla úspěšně odeslána a uhrazena.</div>
        <?php else: ?>
        <form method="post">
            <div class="checkout-row">
                <label for="jmeno">Jméno *</label>
                <input type="text" required name="jmeno" id="jmeno" autocomplete="given-name">
            </div>
            <div class="checkout-row">
                <label for="prijmeni">Příjmení *</label>
                <input type="text" required name="prijmeni" id="prijmeni" autocomplete="family-name">
            </div>
            <div class="checkout-row">
                <label for="email">E-mail *</label>
                <input type="email" required name="email" id="email" autocomplete="email">
            </div>
            <div class="checkout-row">
                <label for="adresa">Adresa *</label>
                <input type="text" required name="adresa" id="adresa" autocomplete="street-address">
            </div>
            <div class="checkout-row">
                <label for="mesto">Město *</label>
                <input type="text" required name="mesto" id="mesto" autocomplete="address-level2">
            </div>
            <div class="checkout-row">
                <label for="psc">PSČ *</label>
                <input type="text" required name="psc" id="psc" autocomplete="postal-code">
            </div>
            <div class="checkout-row">
                <label for="tel">Telefon *</label>
                <input type="tel" required name="tel" id="tel" autocomplete="tel">
            </div>
            <div class="checkout-options">
                <label for="doprava">Způsob dopravy:</label>
                <select name="doprava" id="doprava">
                    <?php foreach ($dopravy as $key => $value): ?>
                        <option value="<?= $key ?>" <?= $doprava==$key?'selected':'' ?>><?= $value[0] ?> (+<?= $value[1] ?> Kč)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="checkout-options" style="margin-top:10px;">
                <label for="platba">Způsob platby:</label>
                <select name="platba" id="platba">
                    <?php foreach ($platby as $key => $value): ?>
                        <option value="<?= $key ?>" <?= $platba==$key?'selected':'' ?>><?= $value[0] ?> <?= $value[1]>0?"+".$value[1]." Kč":"" ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-pay-main">Uhradit objednávku</button>
        </form>
        <?php endif; ?>
    </div>
    <div class="checkout-right">
        <div class="košík-panel-title"><span class="icon">🛒</span>Košík</div>
        <?php if (empty($_SESSION['cart']) || $order_sent): ?>
            <div class="cart-empty">Košík je prázdný.</div>
        <?php else: ?>
            <ul class="cart-list-2">
                <?php foreach ($_SESSION['cart'] as $id => $count): ?>
                    <li>
                        <span class="name"><?= htmlspecialchars($products[$id][0]) ?></span>
                        <span class="qty">× <?= $count ?></span>
                        <span class="price"><?= $products[$id][1]*$count ?> Kč</span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="cart-summary">
                <div class="cart-summary-row">
                    <span class="label">Mezisoučet</span>
                    <span class="value"><?= $mezisoucet ?> Kč</span>
                </div>
                <div class="cart-summary-row">
                    <span class="label">Doprava</span>
                    <span class="value"><?= $doprava_cena ?> Kč</span>
                </div>
                <div class="cart-summary-row">
                    <span class="label">Platba</span>
                    <span class="value"><?= $platba_cena ?> Kč</span>
                </div>
                <div class="cart-summary-row total">
                    <span class="label">Celková cena s DPH</span>
                    <span class="value"><?= $celkem ?> Kč</span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
