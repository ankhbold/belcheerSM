
const geolocation = new ol.Geolocation({
    tracking: true, // Enable tracking to get position updates
    projection: 'EPSG:4326',
});

const positionFeature = new ol.Feature();
positionFeature.setStyle(
  new ol.style.Style({
    image: new ol.style.Circle({
      radius: 6,
      fill: new ol.style.Fill({
        color: '#3399CC',
      }),
      stroke: new ol.style.Stroke({
        color: '#fff',
        width: 2,
      }),
    }),
  })
);

document.getElementById('track').addEventListener('change', function () {
    const coordinates = geolocation.getPosition();
    console.log('Current Position:', coordinates);
    if(coordinates !== "undefined" &&  coordinates != undefined)
    {
        geolocation.setTracking(this.checked);

        const vectorSource = new ol.source.Vector();
        const transformedCoordinates = ol.proj.transform(coordinates, 'EPSG:4326', 'EPSG:3857');

        const pointFeature = new ol.Feature({
            geometry: new ol.geom.Point(transformedCoordinates), // Replace with your point's coordinates
        });
        vectorSource.addFeature(pointFeature);

        const pointStyle = new ol.style.Style({
            image: new ol.style.Circle({
            radius: 6,
            fill: new ol.style.Fill({ color: '#3399CC' }),
            stroke: new ol.style.Stroke({ color: 'fff', width: 2 }),
            }),
        });
        pointFeature.setStyle(pointStyle);

        const vectorLayer = new ol.layer.Vector({
            source: vectorSource,
        });
        map.addLayer(vectorLayer);
    }
});


