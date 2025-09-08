var format = "image/png";
var currentZoomLevel = 5;
var minZoomLevel = 0;
var currentSoumLayer = null;
var selectedSoumLayerName = "selectedSoumLayer";
var resolutions = [0.703125, 0.3515625, 0.17578125, 0.087890625, 0.0439453125, 0.02197265625, 0.010986328125, 0.0054931640625, 0.00274658203125, 0.001373291015625, 6.866455078125E-4, 3.4332275390625E-4, 1.71661376953125E-4, 8.58306884765625E-5, 4.291534423828125E-5, 2.1457672119140625E-5, 1.0728836059570312E-5, 5.364418029785156E-6, 2.682209014892578E-6, 1.341104507446289E-6, 6.705522537231445E-7, 3.3527612686157227E-7];
var gridNames = ['EPSG:4326:0', 'EPSG:4326:1', 'EPSG:4326:2', 'EPSG:4326:3', 'EPSG:4326:4', 'EPSG:4326:5', 'EPSG:4326:6', 'EPSG:4326:7', 'EPSG:4326:8', 'EPSG:4326:9', 'EPSG:4326:10', 'EPSG:4326:11', 'EPSG:4326:12', 'EPSG:4326:13', 'EPSG:4326:14', 'EPSG:4326:15', 'EPSG:4326:16', 'EPSG:4326:17', 'EPSG:4326:18', 'EPSG:4326:19', 'EPSG:4326:20', 'EPSG:4326:21'];
var selection_layer_id = null;

var imageExtent = [9628837.998896, 5055333.171471, 13488444.190902, 6870205.771979];

var topoMap = new ol.layer.Tile({
    visible: false,
    name: "topoMap",
    title: "Topo Map",
    baseLayer: true,
    noSwitcherDelete: true,
    source: new ol.source.XYZ({
        url: 'https://server.arcgisonline.com/ArcGIS/rest/services/' +
            'World_Topo_Map/MapServer/tile/{z}/{y}/{x}'
    })
});

var googleMap = new ol.layer.Tile({
    visible: false,
    name: "googleMap",
    title: "Google Map",
    baseLayer: true,
    noSwitcherDelete: true,
    source: new ol.source.XYZ({
        url: 'https://mt1.google.com/vt/lyrs=s&x={x}&y={y}&z={z}'
    })
});

var openStreetMap = new ol.layer.Tile({
    visible: false,
    title: "Open Street Map",
    name: "openStreetMap",
    baseLayer: true,
    noSwitcherDelete: true,
    preload: 4,
    source: new ol.source.OSM({
        crossOrigin: 'anonymous'
    })
});

var masterMapLayer = new ol.layer.Tile({
    title: "Байр зүй 1:100000",
    opacity: 1,
    name: "masterMap",
    baseLayer: true,
    noSwitcherDelete: true,
    visible: true,
    source: new ol.source.WMTS({
        attributions: 'Tiles © Mongolian Base Map',
        url: 'https://geo.nsdi.gov.mn/geoserver/gwc/service/wmts/',
        layer: 'MasterMap',
        matrixSet: 'EPSG:4326',
        format: 'image/png',
        projection: 'EPSG:4326',
        tileGrid: new ol.tilegrid.WMTS({
            tileSize: [256, 256],
            extent: [-180.0, -90.0, 180.0, 90.0],
            origin: [-180.0, 90.0],
            resolutions: resolutions,
            matrixIds: gridNames,
        }),
        style: '',
        wrapX: true
    }),
})

var baseLayers = new ol.layer.Group({
    title: 'Суурь давхаргууд',
    openInLayerSwitcher: true,
    noSwitcherDelete: true,
    layers: [
        openStreetMap,
        googleMap,
        // masterMapLayer,
        topoMap
    ]
});

var baseAdminLayers = new ol.layer.Group({
    name: "AdminUnitGroup",
    title: 'Засаг захиргааны нэгж',
    openInLayerSwitcher: true,
    noSwitcherDelete: true,
    layers: []
});

var proj = new ol.proj.Projection({
    code: 'EPSG:4326',
    units: 'm'
});

var view = new ol.View({
    center: ol.extent.getCenter(imageExtent),
    zoom: currentZoomLevel,
    minZoom: minZoomLevel
});

var container = null;
if ($('#mappopup').length) {
    container = $('#mappopup')[0];
}

var content = null;
if ($('#mappopup-content').length) {
    content = $('#mappopup-content')[0];
}

var closer = null;
if ($('#mappopup-closer').length) {
    closer = $('#mappopup-closer')[0];
}

var overlay = null;
if (container != null) {

    overlay = new ol.Overlay({
        element: container,
        autoPan: true,
        autoPanAnimation: {
            duration: 250
        }
    });


    closer.onclick = function() {
        overlay.setPosition(undefined);
        closer.blur();
        return false;
    };
}

const mousePositionControl = new ol.control.MousePosition({
    coordinateFormat: ol.coordinate.createStringXY(4),
    projection: 'EPSG:4326',
    // comment the following two lines to have the mouse position
    // be placed within the map.
    className: 'custom-mouse-position',
    target: document.getElementById('mouse-position'),
  });

var map = new ol.Map({
    target: 'mapid',
    //renderer: 'canvas',
    projection: proj,
    //controls: ol.control.defaults().extend([ new ol.control.ScaleLine({ units:'metric' }) ]),
    layers: [baseLayers, baseAdminLayers],
    overlays: [overlay],
    view: view,
    controls: [
        new ol.control.Zoom(),
        new ol.control.ScaleLine(),
        // new ol.control.FullScreen(),
        new ol.control.FullScreen({source: 'mapid'}),
        mousePositionControl,
    ]
});

openStreetMap.setVisible(true);
function changeBaseMap(mapName='openStreetMap') {
    baseLayers.getLayers().forEach(function(layer) {
        if (typeof layer !== 'undefined' && layer.get('name') != undefined && layer.get('name') === mapName) {
            layer.setVisible(true);
        } else {
            layer.setVisible(false);
        }
    });
}

function layerVisible(layerName)
{
    var layer_is_visible = false;
    map.getLayers().forEach(function(layer) {
        if (typeof layer !== "undefined" && (layer.get("name") !== undefined) && (layer.get("name") === layerName))
        {
            var isLayerVisible = layer.getVisible()
            if (isLayerVisible === true)
            {
                layer_is_visible = true;
            }else{
                layer_is_visible = false;
            }
        }
    });
    return layer_is_visible;
}

function layerVisibleById(layerId)
{
    var layer_is_visible = false;
    map.getLayers().forEach(function(layer) {
        if (typeof layer !== "undefined" && (layer.get("id") != undefined) && (layer.get("id") === layerId))
        {
            var isLayerVisible = layer.getVisible()
            if (isLayerVisible)
            {
                layer_is_visible = true;
            }else{
                layer_is_visible = false;
            }
        }
    });
    return layer_is_visible;
}

function layerRemoveById(layerId)
{
    var is_remove_layer = false;
    map.getLayers().forEach(function(layer) {
        if (typeof layer !== "undefined" && (layer.get("id") != undefined) && (layer.get("id") === parseInt(layerId)))
        {
            map.removeLayer(layer);
            is_remove_layer = true;
        }
    });
    return is_remove_layer;
}

function addLayar(layer_type_id, layer_group_id, layerName, geoserver_full_url, is_visible)
{
    if(layer_group_id == layer_data_cube) {
        var dateInput = document.getElementById('layers-date').value;
        if (!dateInput) {
            Swal.fire({
                text: 'Огноо сонгоно уу.',
                icon: 'error',
                confirmButtonText: 'OK',
                width: '25em',
            });
        }
    }

    var layer_is_add = false;
    var layer_is_visible = false;
    var currentLayer = null;
    map.getLayers().forEach(function(layer) {
        if (typeof layer !== "undefined" && (layer.get("name") != undefined) && (layer.get("name") === layerName))
        {
            layer_is_add = true;
            currentLayer = layer;
            // currentLayer.setOpacity(0.1);
            var isLayerVisible = layer.getVisible();
            if (isLayerVisible)
            {
                layer_is_visible = true;
            }else{
                layer_is_visible = false;
            }
        }
    });

    if(layer_is_add)
    {
        currentLayer.setVisible(is_visible);
    }else{
        let is_wmts = false;
        let wmts_layer_name = "";
        switch (layer_type_id) {
            case 12: {
                is_wmts = true;
                wmts_layer_name = "pasture:pasture_base_layer";
                break
            }
            case 7: {
                is_wmts = true;
                wmts_layer_name = "pasture:pasture_map";
                break
            }
            case 135: {
                is_wmts = true;
                wmts_layer_name = "pasture:pasture_water_land";
                break
            }
            default: {
                is_wmts = false;
                break
            }
        }
        if (is_wmts) {
            layer = new ol.layer.Tile({
                name: layerName,
                id: layer_type_id,
                title: layerName,
                noSwitcherDelete: true,
                source: new ol.source.WMTS({
                    visible:is_visible,
                    url: "https://belcheer.mn/geoserver/gwc/service/wmts?",
                    projection: "EPSG:4326",
                    format: "image/png",
                    matrixSet: "EPSG:4326",
                    layer: wmts_layer_name,
                    tileGrid: new ol.tilegrid.WMTS({
                        tileSize: [256, 256],
                        extent: [-180.0, -90.0, 180.0, 90.0],
                        origin: [-180.0, 90.0],
                        resolutions: resolutions,
                        matrixIds: gridNames,
                    }),
                    crossOrigin: "anonymous",
                    wrapX: true
                })
            });

        } else {
            layer = new ol.layer.Tile({
                name: layerName,
                id: layer_type_id,
                title: layerName,
                noSwitcherDelete: true,
                source: new ol.source.TileWMS({
                    visible:is_visible,
                    url: geoserver_full_url,
                    params: {'FORMAT': format,
                        'VERSION': '1.1.1',
                        tiled: true,
                        "LAYERS": 'pasture:pasture_base_layer',
                        "exceptions": 'application/vnd.ogc.se_inimage',
                        viewparams: "layer_id:" + layer_type_id
                    },
                    crossOrigin: "anonymous"
                })
            });
        }
        map.addLayer(layer);
        // layer.setZIndex(1);
    }

}
var dataCubeChangeZoomLevel = 10;

function showDatacubLayer(layer_type_id, is_visible) {
    var view = map.getView();
    var specificZoomLevel = 6;
    view.setZoom(specificZoomLevel);

    if(layer_type_id == 195) { //hiimel daguulin zurag
        if(is_visible) {
            changeLayerVisible(map, 'ModisRGB', true, geoserver_url, "rgbLayer");
        } else {
            map.removeLayer(rgb);
            rgb = null;
        }
    } else if(layer_type_id == 196) { //urgamaljliin index
        if(is_visible) {
            changeLayerVisible(map, 'ModisIndices', true, geoserver_url, "pastureIndexLayer");
        } else {
            map.removeLayer(pastureIndex);
            pastureIndex = null;
        }
    } else if(layer_type_id == 197) { //belcheeriin hazailt
        if(is_visible) {
            changeLayerVisible(map, 'ModisAnomaly', true, geoserver_url, "pastureAnomalyLayer");
        } else {
            map.removeLayer(pastureAnomaly);
            pastureAnomaly = null;
        }
    } else if(layer_type_id == 198) { //belcheeriin biomass
        if(is_visible) {
            changeLayerVisible(map, 'ModisPastureBiomass', true, geoserver_url, "pastureBiomassLayer");
        } else {
            map.removeLayer(pastureBiomass);
            pastureBiomass = null;
        }
    } else if(layer_type_id == 199) { //belcheerin handlaga
        if(is_visible) {
            changeLayerVisible(map, 'ModisTrend', true, geoserver_url, "pastureTrendLayer");
        } else {
            map.removeLayer(pastureTrend);
            pastureTrend = null;
        }
    } else if(layer_type_id == 200) { //tsasan burhetsiin huvi
        if(is_visible) {
            changeLayerVisible(map, 'ModisSnowPercentage', true, geoserver_url, "snowPercentageLayer");
        } else {
            map.removeLayer(snowPercentage);
            snowPercentage = null;
        }
    } else if(layer_type_id == 201) { //gan index
        if(is_visible) {
            changeLayerVisible(map, 'ModisVHI', true, geoserver_url, "rgbCompositeLayer");
        } else {
            map.removeLayer(rgbComposite);
            rgbComposite = null;
        }
    } else if(layer_type_id == 202) { //ndwi
        if(is_visible) {
            changeLayerVisible(map, 'ModisIndices', true, geoserver_url, "ndwiLayer");
        } else {
            map.removeLayer(ndwi);
            ndwi = null;
        }
    } else if(layer_type_id == 203) { //vci
        if(is_visible) {
            changeLayerVisible(map, 'ModisVCI', true, geoserver_url, "vciLayer");
        } else {
            map.removeLayer(vci);
            vci = null;
        }
    } else if(layer_type_id == 204) { //urgamlin eruulin index
        if(is_visible) {
            changeLayerVisible(map, 'ModisVHI', true, geoserver_url, "daughtVegetationHealthLayer");
        } else {
            map.removeLayer(daughtVegetationHealth);
            daughtVegetationHealth = null;
        }
    } else if(layer_type_id == 205) { //gazriin gadargiin temperature
        if(is_visible) {
            changeLayerVisible(map, 'ModisLST', true, geoserver_url, "landTemperatureLayer");
        } else {
            map.removeLayer(landTemperature);
            landTemperature = null;
        }
    } else if(layer_type_id == 206) { //ndsi tsasnii index
        if(is_visible) {
            changeLayerVisible(map, 'ModisNDSI', true, geoserver_url, "ndsiLayer");
        } else {
            map.removeLayer(ndsi);
            ndsi = null;
        }
    }
}

function changeLayerVisible(
    map,
    layerName,
    visible,
    geo_url,
    addLayerMethodName = null,
    addLayerMethodParams = [],
    isDelete = false,
    isAddToInfo = false
) {
    var isFound = false;

    map.getLayers().forEach(function(layer) {
        if (layer instanceof ol.layer.Group) {
            layer.getLayers().forEach(function(childLayer) {
                if (childLayer instanceof ol.layer.Group) {
                    childLayer.getLayers().forEach(function(lstChildLayer) {
                        if (
                            typeof lstChildLayer !== "undefined" &&
                            (lstChildLayer.get("name") != undefined) &
                                (lstChildLayer.get("name") === layerName)
                        ) {
                            if (isDelete) {
                                childLayer.getLayers().remove(lstChildLayer);
                            } else {
                                lstChildLayer.setVisible(visible);
                                isFound = true;
                            }

                            if (!visible) {
                                delete infoMapServices[layerName];
                            }
                        }
                    });
                } else {
                    if (
                        typeof childLayer !== "undefined" &&
                        (childLayer.get("name") != undefined) &
                            (childLayer.get("name") === layerName)
                    ) {
                        if (isDelete) {
                            layer.getLayers().remove(childLayer);
                        } else {
                            childLayer.setVisible(visible);
                            isFound = true;
                        }

                        if (!visible) {
                            delete infoMapServices[layerName];
                        }
                    }
                }
            });
        } else {
            if (
                typeof layer !== "undefined" &&
                (layer.get("name") != undefined) &
                    (layer.get("name") === layerName)
            ) {
                if (isDelete) {
                    map.removeLayer(layer);
                } else {
                    layer.setVisible(visible);
                    isFound = true;
                }

                if (!visible) {
                    delete infoMapServices[layerName];
                }
            }
        }
    });

    if (!isFound) {
        if (addLayerMethodName != "" && addLayerMethodName != null) {
            var baseLayerMethod = window[addLayerMethodName];
            var methodParams = [map, layerName, geo_url];
            var methodParams = methodParams.concat(addLayerMethodParams);

            if (typeof baseLayerMethod === "function") {
                baseLayerMethod.apply(null, methodParams);

                if (!visible) {
                    changeLayerVisible(
                        map,
                        layerName,
                        visible,
                        geo_url,
                        addLayerMethodName,
                        addLayerMethodParams,
                        false,
                        isAddToInfo
                    );
                }
            }
        }
    }
}

function layerReload(layer_type_id, layerName, geoserver_full_url, q_type, date, date_interval_type, classify_id, attribute_id, is_visible)
{
    layerRemoveById(layer_type_id);

    params = "layer_id:" + layer_type_id + ";q_type:" + q_type;
    if(q_type == 1)
    {
        params = "layer_id:" + layer_type_id + ";q_type:" + q_type + ";date:" + date + ";date_interval_type:" + date_interval_type + ";classify_id:" + classify_id + ";attribute_id:" + attribute_id;
    }

    layer = new ol.layer.Tile({
        name: layerName,
        id: layer_type_id,
        title: layerName,
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:is_visible,
        url: geoserver_full_url,
        params: {'FORMAT': format,
                'VERSION': '1.1.1',
                tiled: true,
                "LAYERS": 'pasture:pasture_base_layer_attr',
                "exceptions": 'application/vnd.ogc.se_inimage',
                viewparams: params
        },
        crossOrigin: "anonymous"
        })
    });
    map.addLayer(layer);
}

function removeLayer(layerName, is_visible)
{
    map.getLayers().forEach(function(layer) {
        if (typeof layer !== "undefined" && (layer.get("name") != undefined) && (layer.get("name") === layerName))
        {
            layer.setVisible(is_visible);
        }
    });
}

function layerVisibleSwitch(layer_type_id, layer_group_id, layer_name, geoserver_full_url)
{
    if(layerVisible(layer_name))
    {
        removeLayer(layer_name, false);
    }else{
        addLayar(layer_type_id, layer_group_id, layer_name, geoserver_full_url, true);
    }
}


var rgb = null;
function rgbLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + "-" + splitDate[0] + "-" + splitDate[1];

    rgb = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                layers: layerName,
                styles: 'rgb',
                time: finalDate,
            },
            crossOrigin: "anonymous"
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(rgb);
    rgb.setZIndex(2);
}

var pastureIndex = null;
function pastureIndexLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + "-" + splitDate[0] + "-" + splitDate[1];

    pastureIndex = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                layers: layerName,
                styles: 'ndvi',
                type:'RGB',
                time: finalDate,
            },
            crossOrigin: "anonymous"
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(pastureIndex);
    pastureIndex.setZIndex(2);
}

var pastureAnomaly = null;
function pastureAnomalyLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    pastureAnomaly = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                layers: layerName,
                styles: 'anomaly',
                time: finalDate,
        }
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(pastureAnomaly);
    pastureAnomaly.setZIndex(1);
}

var pastureBiomass = null;
function pastureBiomassLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    pastureBiomass = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                layers: layerName,
                style: 'pasture_biomass',
                time: finalDate,
        }
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(pastureBiomass);
    pastureBiomass.setZIndex(2);
}

var pastureTrend = null;
function pastureTrendLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    pastureTrend = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                layers: layerName,
                style: 'trend',
                time: finalDate,
        }
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(pastureTrend);
    pastureTrend.setZIndex(2);
}

var snowPercentage = null;
function snowPercentageLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    snowPercentage = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                "LAYERS": layerName,
                styles: 'snow_percentage',
                type:'RGB',
                time: finalDate,
        }
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(snowPercentage);
    snowPercentage.setZIndex(2);
}

var rgbComposite = null;
function rgbCompositeLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    rgbComposite = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                "LAYERS": layerName,
                style: 'rgb',
                time: finalDate,
        }

        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(rgbComposite);
    rgbComposite.setZIndex(2);
}


var daughtVegetationHealth = null;
function daughtVegetationHealthLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    daughtVegetationHealth = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                layers: layerName,
                type: 'VHI',
                styles: 'vhi',
                style: 'vhi',
                time: finalDate,
        }
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(daughtVegetationHealth);
    daughtVegetationHealth.setZIndex(2);
}

var landTemperature = null;
function landTemperatureLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    landTemperature = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                layers: layerName,
                type: 'LST',
                styles: 'lst',
                style: 'lst',
                time: finalDate,
        }
        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(landTemperature);
    landTemperature.setZIndex(2);
}

var ndsi = null;
function ndsiLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    ndsi = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                "LAYERS": layerName,
                style: 'ndsi',
                time: finalDate,
        }

        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(ndsi);
    ndsi.setZIndex(2);
}

var vci = null;
function vciLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    vci = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                "LAYERS": layerName,
                style: 'vci',
                time: finalDate,
        }

        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(vci);
    vci.setZIndex(2);
}

var ndwi = null;
function ndwiLayer(map, layerName, geoserver_url, code = null) {
    var date = $("#layers-date").val();
    var customDate = date.replace('/', ' ').replace('/', ' ');
    var splitDate = customDate.split(" ", 3);
    var finalDate = splitDate[2] + '-' + splitDate[0] + '-' + splitDate[1];

    ndwi = new ol.layer.Tile({
        name: layerName,
        title: "RGB",
        noSwitcherDelete: true,
        source: new ol.source.TileWMS({
        visible:false,
        url: 'https://mongolia.sibelius-datacube.org:5000',
        params: {'FORMAT': format,
                'VERSION': '1.3.0',
                tiled: true,
                "LAYERS": layerName,
                style: 'ndwi',
                time: finalDate,
        }

        })
    });
    // addLayerToGroup(baseAdminLayers, bag);
    map.addLayer(ndwi);
    ndwi.setZIndex(2);
}
