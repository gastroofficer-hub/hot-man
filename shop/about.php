<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>HotMan - Obchod s oblečením</title>
    <link rel="stylesheet" href="style/style.css" />
    <link rel="stylesheet" href="style/style3.css" />
</head>
<body>
    <!-- MAJÁKY -->
    <div class="body-beacon-left"></div>
    <div class="body-beacon-right"></div>
    <img src="https://nabor.policie.gov.cz/SCRIPT/ViewImage.aspx?docid=22777836&size=original" alt="" class="about-bg-left">
    <img src="https://nabor.policie.gov.cz/SCRIPT/ViewImage.aspx?docid=22777837&size=original" alt="" class="about-bg-right">

    <div class="army-strip-bottom"></div>
    
    <!-- HLAVNÍ OBSAH NAD POZADÍM -->
    <nav class="topnav">
        <a href="main.php" class="logo">
            <img src="images/logo.png" alt="Logo firmy" style="height:100px; width:auto;">
        </a>
        <ul>
            <li class="dropdown">
                <a href="#" class="filter-link" data-filter="*">Oblečení, obuv ▼</a>
                <div class="dropdown-content">
                    <a href="main.php" class="filter-link" data-filter="Bunda">Bundy</a>
                    <a href="main.php" class="filter-link" data-filter="Mikina">Mikiny</a>
                    <a href="main.php" class="filter-link" data-filter="Kalhoty">Kalhoty</a>
                    <a href="main.php" class="filter-link" data-filter="Tričko">Trička</a>
                    <a href="main.php" class="filter-link" data-filter="Boty">Boty</a>
                </div>
            </li>
            <!-- Další položky menu... -->
            <li class="dropdown">
                <a href="#" class="filter-link" data-filter="*">Batohy a brašny ▼</a>
                <div class="dropdown-content">
                    <a href="main.php" class="filter-link" data-filter="Batoh">Batohy</a>
                    <a href="main.php" class="filter-link" data-filter="Brašna">Brašny</a>
                </div>
            </li>
            <li class="dropdown">
                <a href="#" class="filter-link" data-filter="*">Vybavení ▼</a>
                <div class="dropdown-content">
                    <a href="main.php" class="filter-link" data-filter="Batoh">Opasky</a>
                    <a href="main.php" class="filter-link" data-filter="Pouzdro">Pouzdra</a>
                    <a href="main.php" class="filter-link" data-filter="Nůž">Nože</a>
                </div>
            </li>
            <li><a href="main.php">Outdoor</a></li>
            <li><a href="about.php">O nás</a></li>
        </ul>
        <div class="cart-icon">
            <a href="#" id="cart-toggle">
                <span class="cart-nav-icon" style="font-size:1.42em;vertical-align:-4px;">🛒</span>
                <span class="cart-nav-label">Košík</span>
                <span class="cart-count" style="color:#ff5555;font-weight:bold;">
                    (
                    <?= isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                    )
                </span>
            </a>
        </div>
    </nav>
    <header>
        <h1>HotMan.cz</h1>
        <p class="subtitle">Policejní a vojenský e-shop | Pro službu – pro výkon</p>
    </header>
    <div class="about-content">
        <div class="section-title">Naše mise</div>
        <p>
            Jsme český internetový obchod zaměřený na vybavení <span class="about-highlight">pro bezpečnostní složky i náročné profesionály</span>. Naší misí je dodat Vám <span class="about-highlight">jistotu v každé situaci. </span> Věříme, že kvalitní vybavení není jen o komfortu, ale hlavně o bezpečí a životnosti, proto nabízíme produkty, na které se můžete spolehnout jak ve službě tak i při každodenním nošení. Chceme, abyste měli to <span class="about-highlight">nejkvalitnější</span>, protože když jde o bezpečnost, kompromisy nemají místo. Oblékněte si oblečení a vybavte se vybavením, které obstojí v terénu i v náročných podmínkách, a posuňte svůj výkon na novou úroveň. Jsme tady pro ty, kteří vyžadují od vybavení maximum <span class="about-highlight">právě pro Vás</span>!
        </p>
        <div class="section-title">Proč si vybrat zrovna nás?</div>
        <div class="about-row">
            <div class="about-col">
                <span class="about-icon">🛡️</span>
                <strong>Speciální sortiment</strong><br>
                Vyrábíme produkty, z kvalitního materiálu, který musí projít značnou atestací, námahou v nepříznivích podmínkách, kdy následně poté je teprve užit k ušití. Jelikož sami víme, že služby jsou dlouhé a občas namáhavé chceme, aby jste se ve své uniformě cítili dobře a taktéž, aby látka plnila svůj účel.
            </div>
            <div class="about-col">
                <span class="about-icon">👮‍♂️</span>
                <strong>Zaměření na službu</strong><br>
                Spolupracujeme s příslušníky Policie ČR, městskými strážníky i členy bezpečnostních agentur v přímém výkonu služby. Ti prvotně produkt otestují, zhodnotí a následně poté se začne teprve prodávat.
            </div>
            <div class="about-col">
                <span class="about-icon">⚡</span>
                <strong>Rychlost a spolehlivost</strong><br>
                Garantujeme rychlé doručení a férové jednání. Vše skladem, možnost osobního vyzvednutí.
            </div>
        </div>
        <hr>
        <div class="section-title">Kdo jsme?</div>
        <p>
            Jsme tým <span class="about-highlight">bývalých i současných policistů</span>. Sami jsme stáli na straně zákona a dobře víme, co v akci oceníte. Snažíme se nabídnout jen to, co bychom sami rádi používali v ostré službě nebo při výcviku.
        </p>
        <div class="section-title">Kontaktuj nás</div>
        <p>
            Potřebujete poradit či doporučit správné vybavení?<br>
            Kontaktujte nás na <a href="mailto:info@hotman.cz" style="color:#e3cb7a">info@hotman.cz</a> nebo na tel. <a href="tel:+420721112053" style="color:#e3cb7a">+420 721 XXX XXX</a>.
        </p>
    </div>
</body>
</html>
