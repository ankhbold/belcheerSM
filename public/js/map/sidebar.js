function base_layer_show(object) {    
    var layer_type_id = object.id;
    var layer_group_id = object.parent_id;
    var layer_name = object.geo_layer_name;
    var geoserver_full_url = geoserver_url+geoserver_sub_url;
        
    layerVisibleSwitch(layer_type_id, layer_group_id, layer_name, geoserver_full_url);
};

map.on("moveend", mapMoveEndEvent);

function mapMoveEndEvent(evt) {
    var newZoomLevel = map.getView().getZoom();
    if (newZoomLevel != currentZoomLevel) {
        currentZoomLevel = newZoomLevel;
    }
}

