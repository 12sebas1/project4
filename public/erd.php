<?php
declare(strict_types=1);

require __DIR__ . '/_layout.php';

$erdMermaid = <<<'MERMAID'
erDiagram
  CUSTOMERS ||--o{ ORDERS : places
  CATEGORIES ||--o{ PRODUCTS : contains
  PRODUCTS ||--o{ PRODUCT_VARIANTS : has
  ORDERS ||--o{ ORDER_ITEMS : includes
  PRODUCT_VARIANTS ||--o{ ORDER_ITEMS : referenced_by

  DISCOUNT_CODES ||--o{ ORDER_DISCOUNTS : applied_to
  ORDERS ||--o{ ORDER_DISCOUNTS : has

  CUSTOMERS ||--o{ DISCOUNT_CODE_REDEMPTIONS : redeems
  DISCOUNT_CODES ||--o{ DISCOUNT_CODE_REDEMPTIONS : redeemed_as

  CUSTOMERS {
    int id PK
    varchar email UK
    varchar password_hash
    varchar first_name
    varchar last_name
    datetime created_at
    datetime updated_at
  }

  CATEGORIES {
    int id PK
    varchar name
    int parent_id FK "nullable (self-reference)"
    datetime created_at
    datetime updated_at
  }

  PRODUCTS {
    int id PK
    int category_id FK
    varchar name
    text description
    bool is_active
    datetime created_at
    datetime updated_at
  }

  PRODUCT_VARIANTS {
    int id PK
    int product_id FK
    varchar sku UK
    varchar variant_name "e.g. 250g / 500g"
    int price_cents
    decimal vat_rate "e.g. 0.09 or 0.21"
    int stock_qty
    bool is_active
    datetime created_at
    datetime updated_at
  }

  ORDERS {
    int id PK
    int customer_id FK "nullable for guest checkout"
    varchar status "draft/paid/shipped/cancelled"
    varchar currency_code "EUR"
    varchar email
    varchar shipping_name
    varchar shipping_address_line1
    varchar shipping_address_line2
    varchar shipping_postal_code
    varchar shipping_city
    varchar shipping_country_code
    int subtotal_cents
    int discount_total_cents
    int shipping_cents
    int vat_total_cents
    int total_cents
    datetime created_at
    datetime updated_at
  }

  ORDER_ITEMS {
    int id PK
    int order_id FK
    int product_variant_id FK
    varchar sku_snapshot
    varchar name_snapshot
    varchar variant_snapshot
    int quantity
    int unit_price_cents_snapshot
    decimal vat_rate_snapshot
    int line_subtotal_cents
    int line_discount_cents
    int line_vat_cents
    int line_total_cents
  }

  DISCOUNT_CODES {
    int id PK
    varchar code UK
    varchar discount_type "percent|fixed"
    int discount_value "percent(0-100) or fixed_cents"
    int min_subtotal_cents
    datetime starts_at
    datetime ends_at
    int max_redemptions "nullable"
    int max_redemptions_per_customer "nullable"
    bool is_active
    datetime created_at
    datetime updated_at
  }

  ORDER_DISCOUNTS {
    int id PK
    int order_id FK
    int discount_code_id FK
    varchar code_snapshot
    int discount_cents
    datetime created_at
  }

  DISCOUNT_CODE_REDEMPTIONS {
    int id PK
    int discount_code_id FK
    int customer_id FK "nullable (guest uses email only)"
    varchar email_snapshot
    int order_id FK "nullable until order exists"
    datetime redeemed_at
  }
MERMAID;

render_page('ERD — Chef’s Choice (3NF)', function () use ($erdMermaid): string {
    $html = '';
    $html .= '<h1>ERD — Chef’s Choice (3NF)</h1>';
    $html .= '<p class="muted">Onderstaande ERD is de genormaliseerde database-structuur voor de webshop.</p>';
    $html .= '<h2>Diagram</h2>';
    $html .= '<div class="mermaid">' . "\n" . h($erdMermaid) . "\n" . '</div>';
    $html .= '<h2>Korte motivatie</h2>';
    $html .= '<ul>';
    $html .= '<li><strong>Productvarianten</strong>: voorraad en prijs per variant (voorkomt herhaling).</li>';
    $html .= '<li><strong>Orderregels</strong>: snapshots van SKU/naam/prijs/BTW (historische consistentie).</li>';
    $html .= '<li><strong>Orderkortingen</strong>: koppelt kortingscode aan order met uiteindelijk bedrag (snapshot).</li>';
    $html .= '<li><strong>Redemptions</strong>: ondersteunt limieten per klant/totaal en reporting.</li>';
    $html .= '</ul>';
    return $html;
}, enableMermaid: true);

