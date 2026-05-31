<?php
// Producten pagina
include 'includes/index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>producten</title>
</head>
<body>
    <script src="producten.js"></script>
    <h1>Producten</h1>
    <p>Hier vind je een overzicht van alle producten die we aanbieden. Klik op een product om het toe te voegen aan je winkelmand.</p>
    <div class="producten">
        <p> prijs: totaal <span id="totaal-prijs">0.00</span></p>
    <button onclick="checkout()">Checkout</button>
</body>
</html>