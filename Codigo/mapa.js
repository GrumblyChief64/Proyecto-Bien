document.addEventListener("DOMContentLoaded", function () {
    if (typeof puntosNFC === "undefined" || !Array.isArray(puntosNFC)) {
    console.error(
        "Error: La variable 'puntosNFC' no está definida o no es un array."
    );
    return;
    }

    let CENTRO_MAPA = [40.677560541566336, -3.970476371448178];
    const ZOOM_INICIAL = 15;

    if (puntosNFC.length > 0 && puntosNFC[0].latitud && puntosNFC[0].longitud) {
    CENTRO_MAPA = [puntosNFC[0].latitud, puntosNFC[0].longitud];
    }

    const mapa = L.map("mapa").setView(CENTRO_MAPA, ZOOM_INICIAL);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution:
        '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(mapa);

    puntosNFC.forEach(function (punto) {
    if (punto.latitud && punto.longitud) {
        L.marker([punto.latitud, punto.longitud])
        .addTo(mapa)
        .bindPopup(
            `<b>Punto: ${punto.nombre_punto}</b><br>` +
            `Fragmento: ${punto.fragmento_nombre}`
        );
    }
    });

    if (puntosNFC.length > 1) {
    const bounds = puntosNFC.map((p) => [p.latitud, p.longitud]);
    mapa.fitBounds(bounds, { padding: [50, 50] });
    }
});
