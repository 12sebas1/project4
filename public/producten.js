const producten = [
    {id: 1, naam: "Kookpan", categorie: "Keuken", prijs: 29.99, voorraad: 100, beschrijving: "Een stevige kookpan van roestvrij staal, perfect voor het bereiden van heerlijke maaltijden."},
    {id: 2, naam: "Koekenpan", categorie: "Keuken", prijs: 19.99, voorraad: 150, beschrijving: "Een anti-aanbak koekenpan van hoge kwaliteit, ideaal voor het bakken van pannenkoeken, eieren en meer."},
    {id: 3, naam: "Snijplank", categorie: "Keuken", prijs: 9.99, voorraad: 200, beschrijving: "Een duurzame snijplank gemaakt van bamboe, perfect voor het snijden van groenten, vlees en brood."},
    {id: 4, naam: "mes", categorie: "Keuken", prijs: 14.99, voorraad: 250, beschrijving: "Een scherp keukenmes van roestvrij staal, ideaal voor het snijden van vlees, groenten en fruit."},
    {id: 5, naam: "gehakt" , categorie: "Vlees", prijs: 4.99, voorraad: 300, beschrijving: "Vers gehakt van rundvlees, perfect voor het maken van hamburgers, gehaktballen en meer."},
    {id: 6, naam: "kipfilet", categorie: "Vlees", prijs: 6.99, voorraad: 250, beschrijving: "Malse kipfilet van hoge kwaliteit, ideaal voor het bereiden van gezonde maaltijden."},
    {id: 7, naam: "varkenshaas", categorie: "Vlees", prijs: 9.99, voorraad: 200, beschrijving: "Een sappige varkenshaas van topkwaliteit, perfect voor het maken van heerlijke gerechten."},
    {id: 8, naam: "rundersteak", categorie: "Vlees", prijs: 14.99, voorraad: 150, beschrijving: "Een malse rundersteak van hoge kwaliteit, ideaal voor het bereiden van een smakelijke maaltijd."},
    {id: 9, naam: "zalmfilet", categorie: "Vis", prijs: 12.99, voorraad: 100, beschrijving: "Verse zalmfilet van topkwaliteit, perfect voor het bereiden van gezonde en smakelijke gerechten."},
    {id: 10, naam: "sla", categorie: "Groenten", prijs: 3.99, voorraad: 200, beschrijving: "Een frisse salade van gemengde groenten, ideaal als bijgerecht of lichte maaltijd."},
    {id: 11, naam: "brood", categorie: "Bakkerij", prijs: 2.99, voorraad: 300, beschrijving: "Vers gebakken brood van hoge kwaliteit, perfect voor het maken van sandwiches of als bijgerecht."},
    {id: 12, naam: "tomaten", categorie: "Groenten", prijs: 1.99, voorraad: 250, beschrijving: "Rijpe tomaten van topkwaliteit, ideaal voor het maken van sauzen, salades en meer."}
];
function renderProducts(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = '';
    producten.forEach(p => {
        const card = document.createElement('article');
        card.className = 'product';
        card.innerHTML = `
            <h3>${p.naam}</h3>
            <p class="beschrijving">${p.beschrijving}</p>
            <p class="prijs">Prijs: €${p.prijs.toFixed(2)}</p>
            <p class="voorraad" id="voorraad-${p.id}">Voorraad: ${p.voorraad}</p>
            <button id="buy-${p.id}" onclick="voegToeAanWinkelwagen(${p.id})" ${p.voorraad === 0 ? 'disabled' : ''}>Voeg toe aan winkelwagen</button>
            <button id="remove-${p.id}" onclick="verwijderLaatsteItem(${p.id})">Verwijder laatste item</button>
            <p class="gekochte-aantal" id="gekocht-${p.id}">Gekocht: 0</p>
        `;
        container.appendChild(card);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    renderProducts('producten');
    updateTotaalUI();
});

const winkelwagen = {};

function voegToeAanWinkelwagen(productId) {
    const product = producten.find(p => p.id === productId);
    if (product && product.voorraad > 0) {
        winkelwagen[productId] = (winkelwagen[productId] || 0) + 1;
        const gekochtElement = document.getElementById(`gekocht-${productId}`);
        if (gekochtElement) {
            gekochtElement.textContent = `Gekocht: ${winkelwagen[productId]}`;
        }
        // Verlaag de voorraad en update de UI
        product.voorraad = Math.max(0, product.voorraad - 1);
        const voorraadEl = document.getElementById(`voorraad-${productId}`);
        if (voorraadEl) voorraadEl.textContent = `Voorraad: ${product.voorraad}`;
        // disable knop als geen voorraad
        const buyBtn = document.getElementById(`buy-${productId}`);
        if (buyBtn && product.voorraad === 0) buyBtn.disabled = true;
        // Toon een tijdelijk bericht dat het product is toegevoegd
        if (typeof toonKoopBericht === 'function') {
            toonKoopBericht(product.naam);
        }
        // Update totaalprijs in de UI
        updateTotaalUI();
    }
}

function verwijderLaatsteItem(productId) {
    if (productId === undefined || productId === null) return;
    const id = Number(productId);
    const product = producten.find(p => p.id === id);
    const huidigAantal = winkelwagen[id] || 0;
    if (product && huidigAantal > 0) {
        winkelwagen[id] = huidigAantal - 1;
        const gekochtElement = document.getElementById(`gekocht-${id}`);
        if (gekochtElement) {
            gekochtElement.textContent = `Gekocht: ${winkelwagen[id]}`;
        }
        // Verhoog de voorraad terug en update de UI
        product.voorraad = (product.voorraad || 0) + 1;
        const voorraadEl = document.getElementById(`voorraad-${id}`);
        if (voorraadEl) voorraadEl.textContent = `Voorraad: ${product.voorraad}`;
        // enable koopknop als voorraad terug is
        const buyBtn = document.getElementById(`buy-${id}`);
        if (buyBtn && product.voorraad > 0) buyBtn.disabled = false;
        // Update totaalprijs in de UI
        updateTotaalUI();
    }
}

const tijd = 1000;
function toonKoopBericht(tekst) {
    const bestaande = document.getElementById('koop-bericht');
    if (bestaande) bestaande.remove();
    const msg = document.createElement('div');
    msg.id = 'koop-bericht';
    msg.className = 'koop-bericht';
    msg.textContent = `Je hebt ${tekst} gekocht!`;
    msg.style.position = 'fixed';
    msg.style.right = '20px';
    msg.style.bottom = '20px';
    msg.style.background = 'rgba(0,0,0,0.8)';
    msg.style.color = 'white';
    msg.style.padding = '10px 14px';
    msg.style.borderRadius = '6px';
    msg.style.zIndex = 10000;
    document.body.appendChild(msg);
    setTimeout(() => {
        msg.remove();
    }, tijd);
}

function berekenTotalePrijs() {
    let totaal = 0;
    for (const productId in winkelwagen) {
        const product = producten.find(p => p.id === Number(productId));
        if (product) {
            totaal += product.prijs * winkelwagen[productId];
        }
    }
    return totaal.toFixed(2);
}


function updateTotaalUI() {
    const el = document.getElementById('totaal-prijs');
    if (!el) return;
    el.textContent = berekenTotalePrijs();
}

function checkout() {
    const totaalPrijs = berekenTotalePrijs();
    if (parseFloat(totaalPrijs) === 0) {
        alert('Je winkelwagen is leeg!');
        return;
    }
    alert(`Je totale prijs is €${totaalPrijs}. Bedankt voor je aankoop!`);
    // Reset winkelwagen en update UI
    for (const productId in winkelwagen) {
        winkelwagen[productId] = 0;
        const gekochtElement = document.getElementById(`gekocht-${productId}`);
        if (gekochtElement) {
            gekochtElement.textContent = `Gekocht: 0`;
        }
    }
    // Update totaalprijs naar 0
    updateTotaalUI();
}