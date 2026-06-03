// Google Maps Integration

function initMapPreview() {
    // Default location (can be changed to your preferred location)
    const defaultLocation = { lat: 40.7128, lng: -74.0060 }; // New York
    
    // Create the map
    const map = new google.maps.Map(document.getElementById("mapPreview"), {
        zoom: 14,
        center: defaultLocation,
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: false,
        styles: [
            {
                featureType: "poi",
                stylers: [{ visibility: "off" }]
            }
        ]
    });
    
    // Add a marker
    new google.maps.Marker({
        position: defaultLocation,
        map: map,
        title: "Sample Business Location",
        icon: {
            url: "https://maps.google.com/mapfiles/ms/icons/blue-dot.png"
        }
    });
}

// For business panel - full map functionality
function initBusinessMap() {
    const defaultLocation = { lat: 40.7128, lng: -74.0060 };
    
    const map = new google.maps.Map(document.getElementById("businessMap"), {
        zoom: 14,
        center: defaultLocation,
        mapTypeControl: true,
        streetViewControl: true
    });
    
    const marker = new google.maps.Marker({
        position: defaultLocation,
        map: map,
        draggable: true,
        title: "Drag to set your business location"
    });
    
    // Update hidden form fields with latitude and longitude
    google.maps.event.addListener(marker, 'dragend', function() {
        document.getElementById('businessLat').value = marker.getPosition().lat();
        document.getElementById('businessLng').value = marker.getPosition().lng();
    });
    
    // Add search box
    const input = document.getElementById("businessAddress");
    const searchBox = new google.maps.places.SearchBox(input);
    
    map.addListener("bounds_changed", () => {
        searchBox.setBounds(map.getBounds());
    });
    
    searchBox.addListener("places_changed", () => {
        const places = searchBox.getPlaces();
        
        if (places.length === 0) {
            return;
        }
        
        // Clear existing markers
        marker.setMap(null);
        
        // For each place, get the location and set the marker
        const bounds = new google.maps.LatLngBounds();
        places.forEach(place => {
            if (!place.geometry) return;
            
            // Set marker at the place's location
            marker.setPosition(place.geometry.location);
            marker.setMap(map);
            
            // Update form fields
            document.getElementById('businessLat').value = place.geometry.location.lat();
            document.getElementById('businessLng').value = place.geometry.location.lng();
            
            if (place.geometry.viewport) {
                bounds.union(place.geometry.viewport);
            } else {
                bounds.extend(place.geometry.location);
            }
        });
        map.fitBounds(bounds);
    });
}

// For customer panel - search functionality
function initCustomerMap() {
    const map = new google.maps.Map(document.getElementById("customerMap"), {
        zoom: 12,
        center: { lat: 40.7128, lng: -74.0060 }
    });
    
    // This would be populated with actual business locations from your database
    const businesses = [
        { lat: 40.7128, lng: -74.0060, name: "Business 1", type: "salon" },
        { lat: 40.7228, lng: -74.0060, name: "Business 2", type: "spa" },
        { lat: 40.7028, lng: -74.0160, name: "Business 3", type: "gym" }
    ];
    
    // Add markers for each business
    businesses.forEach(business => {
        new google.maps.Marker({
            position: { lat: business.lat, lng: business.lng },
            map: map,
            title: business.name,
            icon: {
                url: getMarkerIcon(business.type),
                scaledSize: new google.maps.Size(32, 32)
            }
        });
    });
    
    // Add search functionality
    const input = document.getElementById("mapSearch");
    const searchBox = new google.maps.places.SearchBox(input);
    
    map.addListener("bounds_changed", () => {
        searchBox.setBounds(map.getBounds());
    });
    
    searchBox.addListener("places_changed", () => {
        const places = searchBox.getPlaces();
        
        if (places.length === 0) {
            return;
        }
        
        // For demo, just center the map on the first result
        const bounds = new google.maps.LatLngBounds();
        places.forEach(place => {
            if (!place.geometry) return;
            bounds.extend(place.geometry.location);
        });
        map.fitBounds(bounds);
    });
}

function getMarkerIcon(type) {
    const icons = {
        salon: "https://maps.google.com/mapfiles/ms/icons/pink-dot.png",
        spa: "https://maps.google.com/mapfiles/ms/icons/purple-dot.png",
        gym: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
        default: "https://maps.google.com/mapfiles/ms/icons/blue-dot.png"
    };
    return icons[type] || icons.default;
}

// Initialize the appropriate map based on the page
function initMap() {
    if (document.getElementById("mapPreview")) {
        initMapPreview();
    }
    if (document.getElementById("businessMap")) {
        initBusinessMap();
    }
    if (document.getElementById("customerMap")) {
        initCustomerMap();
    }
}

// Make sure the initMap function is available globally
window.initMapPreview = initMapPreview;
window.initBusinessMap = initBusinessMap;
window.initCustomerMap = initCustomerMap;
window.initMap = initMap;