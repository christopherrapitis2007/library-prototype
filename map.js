// Χάρτης με τη θέση της βιβλιοθήκης (Leaflet)
const map = L.map('map').setView([37.9430, 23.6470], 15);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
}).addTo(map);

L.marker([37.9430, 23.6470])
    .addTo(map)
    .bindPopup('<b>Δημοτική Βιβλιοθήκη</b><br>Σας περιμένουμε!')
    .openPopup();
