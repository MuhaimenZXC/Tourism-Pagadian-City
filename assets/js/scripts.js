let map;
let markers = [];

document.addEventListener('DOMContentLoaded', function () {
    // Default center (Pagadian City)
    const pagadian = [7.8257, 123.4370];

    // Initialize Leaflet Map
    map = L.map('map').setView(pagadian, 13);

    // Add OpenStreetMap Tile Layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Fetch markers
    fetch('api/map_data.php')
        .then(response => response.json())
        .then(data => {
            data.forEach(place => {
                const lat = parseFloat(place.latitude);
                const lng = parseFloat(place.longitude);

                if (!isNaN(lat) && !isNaN(lng)) {
                    const marker = L.marker([lat, lng]).addTo(map);

                    const popupContent = `
                        <div class="text-center">
                            <h6>${place.name}</h6>
                            <p class="mb-1">${place.description.substring(0, 50)}...</p>
                            <img src="${place.image_path}" style="width:100px; height:70px; object-fit:cover;">
                        </div>
                    `;

                    marker.bindPopup(popupContent);
                    markers.push({ id: place.id, marker: marker });
                }
            });
        })
        .catch(err => console.error('Error loading map data:', err));
});

function focusMap(lat, lng) {
    if (map) {
        map.flyTo([lat, lng], 16);
        // Find and open popup for this location if it exists
        // (Optional: loop through markers to open specific popup)
    } else {
        console.error("Map not initialized");
    }
}
