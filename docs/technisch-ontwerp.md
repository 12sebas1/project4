# Technisch ontwerp — Project 4 “Chef’s Choice” (Sprint 2)

## 1. Scope (Sprint 2)
Dit document beschrijft het **technisch ontwerp**, inclusief:
- **ERD** (genormaliseerd t/m **Derde Normaalvorm (3NF)**)
- **Flowchart** voor een **complex algoritme** (kortingscodes + staffelkorting + verzendkosten + BTW)
- **Projectstructuur** en technische keuzes voor een PHP-webshop

**Context**: “Chef’s Choice” is een webshop voor (culinaire) producten waarbij klanten kunnen browsen, een winkelwagen vullen, afrekenen en optioneel kortingscodes gebruiken.

## 2. Functionele hoofdonderdelen (hoog niveau)
- **Catalogus**: categorieën, producten, productvarianten (bijv. formaat/gewicht), voorraad.
- **Winkelwagen**: items, aantallen, prijsregels, subtotalen.
- **Checkout**: adres, verzendmethode, betaalstatus (basis), orderaanmaak.
- **Kortingscodes**: percent/bedrag, minimum bestelbedrag, geldigheid, limieten, gebruik per klant.

## 3. Technische keuzes (PHP)
- **Taal/runtime**: PHP 8.2+ (OOP).
- **Architectuur**: simpele MVC-achtige structuur met duidelijke scheiding:
  - **Controllers** (HTTP/requests)
  - **Services** (business rules, zoals prijsberekening)
  - **Repositories** (database queries)
  - **Views** (templates)
- **Database**: MySQL/MariaDB (InnoDB), UTF8MB4.
- **Data access**: PDO met prepared statements.
- **Validatie**: server-side (services/validators), basis input sanitization.
- **Security (basis)**:
  - Wachtwoorden gehasht met `password_hash()`
  - Prepared statements (SQL-injectie mitigatie)
  - CSRF tokens bij POST (checkout, login, coupon)

## 4. Database ontwerp (3NF)
### 4.1 Entiteiten & relaties (samenvatting)
- **customers** 1—N **orders**
- **orders** 1—N **order_items** (orderregels)
- **products** 1—N **product_variants**
- **product_variants** N—M **orders** via **order_items**
- **categories** 1—N **products**
- **discount_codes** N—M **orders** via **order_discounts**
- **customers** N—M **discount_codes** via **discount_code_redemptions**

### 4.2 Normalisatie (3NF)
- **1NF**: alle attributen atomair (geen herhalende groepen).
- **2NF**: geen gedeeltelijke afhankelijkheden in tabellen met samengestelde sleutels (koppeltabellen hebben alleen afhankelijkheden van de volledige sleutel).
- **3NF**: geen transitieve afhankelijkheden; afgeleide waarden (zoals totaalbedragen) worden in principe berekend, of als snapshot opgeslagen met duidelijke intentie (bijv. `orders.*_cents` als order-snapshot).

### 4.3 ERD (Mermaid)
Zie ook `docs/erd.md`.

## 5. Belangrijk algoritme: prijsberekening met kortingscodes (flow)
### 5.1 Waarom dit “complex” is
De berekening combineert:
- Productprijzen per variant (snapshot in orderregels)
- Staffelkorting (op basis van totaal aantal items of subtotal)
- Kortingscode-regels (minimumbedrag, geldigheid, type korting)
- Verzendkosten (bijv. gratis boven drempel)
- BTW over (subtotaal − korting + verzending)

### 5.2 Flowchart
Zie `docs/flowchart-korting-checkout.md`.

## 6. Projectstructuur (voorstel)
Aanbevolen structuur (zonder framework):

- `public/`
  - `index.php` (front controller)
  - `assets/`
- `app/`
  - `Controllers/`
  - `Services/`
  - `Repositories/`
  - `Models/` (DTO/entities)
  - `Views/`
  - `Http/` (Request/Response helpers)
  - `Config/`
- `database/`
  - `schema.sql`
  - `seeds.sql` (optioneel)
- `docs/`
  - `technisch-ontwerp.md`
  - `erd.md`
  - `flowchart-korting-checkout.md`

## 7. Belangrijke afspraken (conventies)
- **Bedragen** worden opgeslagen als **integer cents** (bijv. `price_cents`) om afrondingsfouten te voorkomen.
- **Orderregels** slaan prijs-snapshots op (`unit_price_cents`, `vat_rate`) zodat historische orders consistent blijven.
- **Voorraad** zit op variantniveau (`product_variants.stock_qty`).
- **Kortingscode gebruik** wordt vastgelegd in `discount_code_redemptions` (per klant) en `order_discounts` (per order).

