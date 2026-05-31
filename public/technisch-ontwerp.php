<?php
declare(strict_types=1);

require __DIR__ . '/_layout.php';

render_page('Technisch ontwerp — Chef’s Choice (Sprint 2)', function (): string {
    $html = '';
    $html .= '<h1>Technisch ontwerp — Chef’s Choice (Sprint 2)</h1>';

    $html .= '<h2>Casus: “Chef’s Choice Webshop”</h2>';
    $html .= '<p>Chef’s Choice is een webshop voor hobbykoks en kookliefhebbers met exclusieve keukenartikelen (messen, gietijzeren pannen, bakvormen) en premium ingrediënten (truffelolie, saffraan).</p>';

    $html .= '<h3>Doel van de webshop</h3>';
    $html .= '<ol>';
    $html .= '<li>Productcatalogus met categorieën (Messen, Kookgerei, Bakbenodigdheden, Ingrediënten).</li>';
    $html .= '<li>“Chef’s Corner” met aanbevolen producten van professionele chefs.</li>';
    $html .= '<li>Winkelwagen + gebruiksvriendelijke checkout.</li>';
    $html .= '<li>Beheersysteem voor admins (producten, bestellingen, kortingscodes).</li>';
    $html .= '<li>Klantenreviews voor producten.</li>';
    $html .= '<li>Kortingscodes, bijv. <code>FIRSTCHEF</code> = 10% op eerste aankoop.</li>';
    $html .= '<li>Veilig & toegankelijk: bescherming tegen SQL-injectie, XSS en responsive design.</li>';
    $html .= '</ol>';

    $html .= '<h3>Rollen</h3>';
    $html .= '<ul>';
    $html .= '<li><strong>Gebruiker</strong>: producten bekijken, aanbevelingen volgen, bestellen, reviews achterlaten.</li>';
    $html .= '<li><strong>Klant</strong>: alles van gebruiker + bestellingen inzien + retour aanmaken.</li>';
    $html .= '<li><strong>Admin</strong>: producten toevoegen/wijzigen/beheren + bestellingen + kortingscodes beheren.</li>';
    $html .= '</ul>';

    $html .= '<h3>Unieke features</h3>';
    $html .= '<ul>';
    $html .= '<li><strong>Chef’s Corner</strong>: tips, recepten en chef-aanbevelingen.</li>';
    $html .= '<li><strong>Cadeaubon generator</strong>: gepersonaliseerde cadeaubonnen ontwerpen.</li>';
    $html .= '<li><strong>Receptensuggesties</strong>: bij geselecteerde producten passende recepten.</li>';
    $html .= '</ul>';

    $html .= '<h3>Design suggesties</h3>';
    $html .= '<p>Elegant en minimalistisch: veel witruimte, premium kleuren (goud en diepblauw), responsive layout, producten met gedetailleerde foto’s en beschrijvingen.</p>';

    $html .= '<h2>Scope</h2>';
    $html .= '<ul>';
    $html .= '<li><strong>ERD</strong> (3NF)</li>';
    $html .= '<li><strong>Flowchart</strong> voor complex algoritme (kortingscodes/checkout)</li>';
    $html .= '<li><strong>Projectstructuur</strong> + technische keuzes (PHP)</li>';
    $html .= '</ul>';

    $html .= '<h2>Functionele hoofdonderdelen</h2>';
    $html .= '<ul>';
    $html .= '<li><strong>Catalogus</strong>: categorieën, producten, varianten, voorraad.</li>';
    $html .= '<li><strong>Winkelwagen</strong>: items, aantallen, subtotalen.</li>';
    $html .= '<li><strong>Checkout</strong>: adres, verzendmethode, orderaanmaak.</li>';
    $html .= '<li><strong>Kortingscodes</strong>: percent/bedrag, minimum, geldigheid, limieten.</li>';
    $html .= '</ul>';

    $html .= '<h2>Technische keuzes (PHP)</h2>';
    $html .= '<ul>';
    $html .= '<li><strong>PHP</strong>: 8.2+ (OOP)</li>';
    $html .= '<li><strong>Database</strong>: MySQL/MariaDB (InnoDB), UTF8MB4</li>';
    $html .= '<li><strong>Data access</strong>: PDO + prepared statements</li>';
    $html .= '<li><strong>Architectuur</strong>: MVC-achtig (Controllers/Services/Repositories/Views)</li>';
    $html .= '<li><strong>Security basis</strong>: password_hash, CSRF op POST, input validatie</li>';
    $html .= '</ul>';

    $html .= '<h2>Database ontwerp (3NF)</h2>';
    $html .= '<ul>';
    $html .= '<li><strong>1NF</strong>: atomair (geen herhalende groepen).</li>';
    $html .= '<li><strong>2NF</strong>: geen gedeeltelijke afhankelijkheden in koppeltabellen.</li>';
    $html .= '<li><strong>3NF</strong>: geen transitieve afhankelijkheden; snapshots alleen voor order-historie.</li>';
    $html .= '</ul>';
    $html .= '<p>Zie: <a href="erd.php">ERD pagina</a>.</p>';

    $html .= '<h2>Belangrijk algoritme</h2>';
    $html .= '<p>Prijsberekening met kortingscodes combineert productprijzen (snapshots), staffelkorting, couponregels, verzendkosten en BTW.</p>';
    $html .= '<p>Zie: <a href="flowchart.php">Flowchart pagina</a>.</p>';

    $html .= '<h2>Projectstructuur (voorstel)</h2>';
    $html .= '<pre><code>'
        . h("public/\n  index.php\n  technisch-ontwerp.php\n  erd.php\n  flowchart.php\n  _layout.php\napp/\n  Controllers/\n  Services/\n  Repositories/\n  Models/\n  Views/\n  Http/\n  Config/\ndatabase/\n  schema.sql\ndocs/\n  (optioneel; bronmateriaal)\n")
        . '</code></pre>';

    $html .= '<h2>Conventies</h2>';
    $html .= '<ul>';
    $html .= '<li><strong>Geld</strong>: integer cents (bijv. price_cents).</li>';
    $html .= '<li><strong>Orderregels</strong>: snapshot van prijs/BTW/naam voor consistente historie.</li>';
    $html .= '<li><strong>Voorraad</strong>: op variantniveau.</li>';
    $html .= '</ul>';

    return $html;
});

