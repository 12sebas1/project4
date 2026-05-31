<?php
declare(strict_types=1);

require __DIR__ . '/_layout.php';

$flowMermaid = <<<'MERMAID'
flowchart TD
  A([Start checkout]) --> B[Load cart items]
  B --> C{Cart empty?}
  C -- Yes --> C1[Show empty cart / stop] --> Z([End])
  C -- No --> D[Compute subtotal_cents = sum(qty * unit_price)]

  D --> E{Coupon code entered?}
  E -- No --> F[Set coupon_discount_cents = 0]
  E -- Yes --> G[Fetch discount_code by code]
  G --> H{Code exists AND active?}
  H -- No --> H1[Reject coupon; set coupon_discount_cents=0; show message] --> I
  H -- Yes --> I{Now within starts_at..ends_at?}
  I -- No --> H1
  I -- Yes --> J{Subtotal >= min_subtotal?}
  J -- No --> H1
  J -- Yes --> K{Redemption limits exceeded?}
  K -- Yes --> H1
  K -- No --> L[Calculate coupon_discount_cents]

  L --> L1{discount_type}
  L1 -- percent --> L2[coupon_discount = round(subtotal * (value/100))]
  L1 -- fixed --> L3[coupon_discount = min(value_cents, subtotal)]
  L2 --> M
  L3 --> M

  F --> M[Compute staffel_discount_cents]
  M --> N{Eligible for staffel?}
  N -- No --> O[staffel_discount_cents = 0]
  N -- Yes --> P[Apply staffel rule (e.g. qty>=X or subtotal>=Y)]
  P --> Q[staffel_discount_cents = computed]
  O --> R
  Q --> R[discount_total_cents = min(subtotal, coupon_discount + staffel_discount)]

  R --> S[subtotal_after_discount = subtotal - discount_total]
  S --> T[Compute shipping_cents based on method + free-shipping threshold]
  T --> U[Compute vat_total_cents]
  U --> U1[vat_total = sum per line: round((line_net)*vat_rate)]
  U1 --> V[total_cents = subtotal_after_discount + shipping_cents + vat_total_cents]

  V --> W[Persist order + order_items snapshots]
  W --> X{Coupon was valid and applied?}
  X -- Yes --> Y[Persist order_discounts + redemption record]
  X -- No --> Y1[Skip discount persistence]
  Y --> Z([End])
  Y1 --> Z
MERMAID;

render_page('Flowchart — Kortingscode + checkout prijsberekening', function () use ($flowMermaid): string {
    $html = '';
    $html .= '<h1>Flowchart — Kortingscode + checkout prijsberekening</h1>';
    $html .= '<p class="muted">Complex algoritme: kortingscode + staffelkorting + verzendkosten + BTW.</p>';
    $html .= '<h2>Flow</h2>';
    $html .= '<div class="mermaid">' . "\n" . h($flowMermaid) . "\n" . '</div>';
    $html .= '<h2>Input/Output</h2>';
    $html .= '<ul>';
    $html .= '<li><strong>Input</strong>: cart items (variant_id, qty), optioneel coupon code, gekozen verzendmethode.</li>';
    $html .= '<li><strong>Output</strong>: subtotal, discount_total, shipping, vat_total, total + aangemaakte order.</li>';
    $html .= '</ul>';
    return $html;
}, enableMermaid: true);

