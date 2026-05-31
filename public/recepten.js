const recepten = [
    {id: 1, categorie: 'Voorgerecht', naam: 'Bruschetta', ingrediënten: ['stokbrood', 'tomaten', 'basilicum', 'knoflook', 'olijfolie']},
    {id: 2, categorie: 'Voorgerecht', naam: 'Caprese Salade', ingrediënten: ['tomaten', 'mozzarella', 'basilicum', 'olijfolie', 'balsamicoazijn']},
    {id: 3, categorie: "Hoofdgerecht", naam: "Stoofvlees" , ingrediënten: ["rundvlees", "ui", "wortel", "selderij", "rode wijn"]},
    {id: 4, categorie: 'Hoofdgerecht', naam: 'Spaghetti Bolognese', ingrediënten: ['spaghetti', 'rundergehakt', 'tomatensaus', 'ui', 'knoflook']},
    {id: 5, categorie: 'Nagerecht', naam: 'Tiramisu', ingrediënten: ['mascarpone', 'lange vingers', 'koffie', 'cacao', 'suiker']}
    ];
function renderRecepten(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = '';   }