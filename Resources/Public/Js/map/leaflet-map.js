// See post: http://asmaloney.com/2014/01/code/creating-an-interactive-map-with-leaflet-and-openstreetmap/

// The map and its markers are read only from the map element of the plugin (id "leaflet-map")
// and from the marker list that belongs to it, never from other elements of the page.
// Reads a JSON value from a data attribute, null if it is missing or not valid JSON.
var readJsonData = function(element, name) {
    var value = element.getAttribute('data-' + name);
    if (value === null || value === '') {
        return null;
    }
    try {
        return JSON.parse(value);
    } catch (e) {
        return null;
    }
};

var mapElement = document.getElementById('leaflet-map');
var mapData = mapElement ? readJsonData(mapElement, 'map') : null;
if(mapData != null && typeof mapData === 'object') {
    var map = L.map( mapElement, {
        // center and zoom ahs to be set manually if no fitBounds is activated
        // center: [50.0, 11.0],
        // zoom: 8
        zoomControl: mapData.zoomControl
    });

    L.tileLayer( 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        subdomains: ['a', 'b', 'c']
    }).addTo( map )

    var myIcon = L.icon({
        iconUrl: mapData.mapIcon,
        iconRetinaUrl: mapData.mapIconRetina,
        iconSize: [16, 24],
        iconAnchor: [16, 24],
        popupAnchor: [-8, -20],
    });

    var isSingleView = mapElement.classList.contains('single');

// get markers(items) from each item and push it to an array
    var markers = [];
    if(isSingleView)
    {
        markers.push(readJsonData(mapElement, 'marker'));
    } else {
        var listItems = mapElement.parentNode.querySelectorAll(':scope > ul.list-data li.list-item');
        for (var j = 0; j < listItems.length; ++j) {
            markers.push(readJsonData(listItems[j], 'marker'));
        }
    }
    markers = markers.filter(function(marker) {
        return marker != null && typeof marker === 'object';
    });


// automatically zoom and centering depending of markers
    var arrayOfLatLngs = [];
    for (var i=0; i < markers.length; ++i)
    {
        arrayOfLatLngs.push([markers[i].lat, markers[i].lng]);
    }
    if (arrayOfLatLngs.length > 0) {
        var bounds = new L.LatLngBounds(arrayOfLatLngs);
        map.fitBounds(bounds);
    }


    // Build popup content as DOM nodes: record values (title, teaser, location)
    // are plain text and must never be interpreted as HTML.
    var createTextElement = function(tagName, text) {
        var element = document.createElement(tagName);
        element.textContent = text != null ? String(text) : '';
        return element;
    };

    // Only http(s) links (absolute or relative to the current page) are used in popups,
    // so that e.g. "javascript:" URLs can never be executed by a click.
    var getSafeUri = function(uri) {
        if (uri == null || String(uri) === '') {
            return null;
        }
        try {
            var url = new URL(String(uri), window.location.href);
            return (url.protocol === 'http:' || url.protocol === 'https:') ? url.href : null;
        } catch (e) {
            return null;
        }
    };

    if(isSingleView)
    {
        // set content for popup
        for ( var i=0; i < markers.length; ++i )
        {
            L.marker( [markers[i].lat, markers[i].lng], {icon: myIcon} )
                .bindPopup( createTextElement('p', markers[i].title) )
                .addTo( map );
        }
    } else {
        // set content for popup
        for ( var i=0; i < markers.length; ++i )
        {
            var popupContent = document.createElement('div');
            var uri = getSafeUri(markers[i].uri);
            var title = createTextElement(uri !== null ? 'a' : 'span', markers[i].title);
            if (uri !== null) {
                title.setAttribute('href', uri);
            }
            popupContent.appendChild(title);
            popupContent.appendChild(createTextElement('p', markers[i].teaser));
            L.marker( [markers[i].lat, markers[i].lng], {icon: myIcon} )
                .bindPopup( popupContent )
                .addTo( map );
        }
    }
}
