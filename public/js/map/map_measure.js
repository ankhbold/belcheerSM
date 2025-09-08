var typeSelect = document.getElementById("measure_type");
var measureLength = document.getElementById("measure_length");
var measureArea = document.getElementById("measure_area");
var measureTrash = document.getElementById("measure_trash");
var mapInfo = document.getElementById("info_tool");

var sketch;
var helpTooltipElement;
var helpTooltip;
var measureTooltipElement;
var measureTooltip;
var source_measure;
var vector_measure;

var continuePolygonMsg = "Click to continue drawing the polygon";
var continueLineMsg = "Click to continue drawing the line";

var draw; // global so we can remove it later

function createVectorLayer() {
    source_measure = new ol.source.Vector();

    vector_measure = new ol.layer.Vector({
        source: source_measure,
        style: {
            "fill-color": "rgba(255, 255, 255, 0.2)",
            "stroke-color": "#ffcc33",
            "stroke-width": 2,
            "circle-radius": 7,
            "circle-fill-color": "#ffcc33",
        },
    });
    map.addLayer(vector_measure);
}

createVectorLayer();

var pointerMoveHandler = function (evt) {
    hit = null;
    evt.map.getTargetElement().style.cursor = "help";
    if (evt.dragging) {
        return;
    }
    var helpMsg = "Click to start drawing";

    if (sketch) {
        var geom = sketch.getGeometry();
        if (geom instanceof ol.geom.Polygon) {
            helpMsg = continuePolygonMsg;
        } else if (geom instanceof ol.geom.LineString) {
            helpMsg = continueLineMsg;
        }
    }

    if (helpTooltipElement) {
        helpTooltipElement.innerHTML = helpMsg;
        helpTooltip.setPosition(evt.coordinate);

        helpTooltipElement.classList.remove("hidden");
    }
};

map.on("pointermove", pointerMoveHandler);

map.getViewport().addEventListener("mouseout", function () {
    if (helpTooltipElement) {
        helpTooltipElement.classList.add("hidden");
    }
});

var formatLength = function (line) {
    var length = ol.sphere.getLength(line);
    var output;
    if (length > 100) {
        output = Math.round((length / 1000) * 100) / 100 + " " + "km";
    } else {
        output = Math.round(length * 100) / 100 + " " + "m";
    }
    return output;
};

var formatArea = function (polygon) {
    var area = ol.sphere.getArea(polygon);
    var output;
    if (area > 10000) {
        output =
            Math.round((area / 1000000) * 100) / 100 + " " + "km<sup>2</sup>";
    } else {
        output = Math.round(area * 100) / 100 + " " + "m<sup>2</sup>";
    }
    return output;
};

var style = new ol.style.Style({
    fill: new ol.style.Fill({
        color: "rgba(255, 255, 255, 0.2)",
    }),
    stroke: new ol.style.Stroke({
        color: "rgba(0, 0, 0, 0.5)",
        lineDash: [10, 10],
        width: 2,
    }),
    image: new ol.style.Circle({
        radius: 5,
        stroke: new ol.style.Stroke({
            color: "rgba(0, 0, 0, 0.7)",
        }),
        fill: new ol.style.Fill({
            color: "rgba(255, 255, 255, 0.2)",
        }),
    }),
});

function addInteraction(measureType) {
    var type = measureType;
    // const type = typeSelect.value == 'area' ? 'Polygon' : 'LineString';
    draw = new ol.interaction.Draw({
        source: source_measure,
        type: type,
        style: function (feature) {
            var geometryType = feature.getGeometry().getType();
            if (geometryType === type || geometryType === "Point") {
                return style;
            }
        },
    });
    map.addInteraction(draw);

    createMeasureTooltip();
    createHelpTooltip();

    var listener;
    draw.on("drawstart", function (evt) {
        // set sketch
        sketch = evt.feature;

        var tooltipCoord = evt.coordinate;

        listener = sketch.getGeometry().on("change", function (evt) {
            var geom = evt.target;
            var output;
            if (geom instanceof ol.geom.Polygon) {
                output = formatArea(geom);
                tooltipCoord = geom.getInteriorPoint().getCoordinates();
            } else if (geom instanceof ol.geom.LineString) {
                output = formatLength(geom);
                tooltipCoord = geom.getLastCoordinate();
            }
            measureTooltipElement.innerHTML = output;
            measureTooltip.setPosition(tooltipCoord);
        });
    });

    draw.on("drawend", function () {
        measureTooltipElement.className = "ol-tooltip ol-tooltip-static";
        measureTooltip.setOffset([0, -7]);
        // unset sketch
        sketch = null;
        // unset tooltip so that a new one can be created
        measureTooltipElement = null;
        createMeasureTooltip();
        ol.Observable.unByKey(listener);
        vector_measure.changed();
    });
}

/**
 * Creates a new help tooltip
 */
function createHelpTooltip() {
    if (helpTooltipElement && helpTooltipElement.parentNode) {
        helpTooltipElement.parentNode.removeChild(helpTooltipElement);
    }
    helpTooltipElement = document.createElement("div");
    helpTooltipElement.className = "ol-tooltip hidden";
    helpTooltip = new ol.Overlay({
        element: helpTooltipElement,
        offset: [15, 0],
        positioning: "center-left",
    });
    map.addOverlay(helpTooltip);
}

/**
 * Creates a new measure tooltip
 */
function createMeasureTooltip() {
    if (measureTooltipElement && measureTooltipElement.parentNode) {
        measureTooltipElement.parentNode.removeChild(measureTooltipElement);
    }
    measureTooltipElement = document.createElement("div");
    measureTooltipElement.className = "ol-tooltip ol-tooltip-measure";
    measureTooltip = new ol.Overlay({
        element: measureTooltipElement,
        offset: [0, -15],
        positioning: "bottom-center",
        stopEvent: false,
        insertFirst: false,
    });
    map.addOverlay(measureTooltip);
}

var measure_length_checked = false;
var measure_area_checked = false;
var info_tool_checked = false;
measureLength.addEventListener("click", function (event) {
    info_tool_checked = false;
    $(".info_tool").removeClass("border-red-500");
    map.removeInteraction(draw);
    addInteraction("LineString");
    if (measure_length_checked) {
        measure_length_checked = false;
        $(".measure_length").removeClass("border-red-500");
    } else {
        measure_length_checked = true;
        $(".measure_length").addClass("border-red-500");
        $(".measure_area").removeClass("border-red-500");
    }
});

measureArea.addEventListener("click", function (event) {
    info_tool_checked = false;
    $(".info_tool").removeClass("border-red-500");
    map.removeInteraction(draw);
    addInteraction("Polygon");
    if (measure_area_checked) {
        measure_area_checked = false;
        $(".measure_area").removeClass("border-red-500");
    } else {
        measure_area_checked = true;
        $(".measure_area").addClass("border-red-500");
        $(".measure_length").removeClass("border-red-500");
    }
});

measureTrash.addEventListener("click", function (event) {
    map.removeLayer(vector_measure);
    map.removeLayer(selectedParcelLayer);

    createVectorLayer();
    map.removeInteraction(draw);
    measure_length_checked = false;
    measure_area_checked = false;
    info_tool_checked = false;
    $(".measure_length").removeClass("border-red-500");
    $(".measure_area").removeClass("border-red-500");
    $(".info_tool").removeClass("border-red-500");

    var staticTooltip11 = document.getElementsByClassName(
        "ol-tooltip ol-tooltip-static",
    );
    for (var i = 0; i <= staticTooltip11.length; i++) {
        if (
            staticTooltip11[i] !== "undefined" &&
            staticTooltip11[i] != undefined
        ) {
            staticTooltip11[i].parentNode.removeChild(staticTooltip11[i]);
        }
    }

    var helpTooltip11 = document.getElementsByClassName("ol-tooltip hidden");
    for (var i = 0; i <= helpTooltip11.length; i++) {
        if (helpTooltip11[i] !== "undefined" && helpTooltip11[i] != undefined) {
            helpTooltip11[i].parentNode.removeChild(helpTooltip11[i]);
        }
    }

    if (
        typeof pointVectorSources !== "undefined" &&
        pointVectorSources !== null &&
        pointVectorSources.length > 0
    ) {
        pointVectorSources.forEach(function (source) {
            source.clear();
        });
        pointVectorSources = [];
    }
});

mapInfo.addEventListener("click", function (event) {
    measure_length_checked = false;
    measure_area_checked = false;
    $(".measure_length").removeClass("border-red-500");
    $(".measure_area").removeClass("border-red-500");

    if (info_tool_checked) {
        info_tool_checked = false;
        $(".info_tool").removeClass("border-red-500");
        map.removeLayer(selectedParcelLayer);
    } else {
        info_tool_checked = true;
        $(".info_tool").addClass("border-red-500");
    }
});

var container_p = document.getElementById("popup_point");
var content_p = document.getElementById("popup-content");

var overlay_p = new ol.Overlay({
    element: container_p,
    autoPan: {
        animation: {
            duration: 250,
        },
    },
});
map.addOverlay(overlay_p);

map.on("click", mapClickEvent);

function mapClickEvent(evt) {
    if (info_tool_checked && selection_layer_id != null) {
        var coordinate = evt.coordinate;
        var coords = ol.proj.toLonLat(coordinate);
        var lat = coords[1];
        var lon = coords[0];
        console.log(lat);
        console.log(lon);
        console.log(selection_layer_id);
        $.ajax({
            url: "/geominfo",
            type: "GET",
            data: {
                latitude: lat,
                longitude: lon,
                layer_id: selection_layer_id,
            },
            success: function (response) {
                if (response) {
                    console.log(
                        response.data.headerInfo[0].layer_classify_name,
                    );
                    headerInfo = response.data.headerInfo[0];
                    attrInfo = response.data.attrInfo;
                    console.log(response);
                    console.log("headerinfo", headerInfo);
                    zoomToGeom(headerInfo);
                    infoHTML(headerInfo, attrInfo);
                }
            },
            error: function (xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
            async: false,
        });

        overlay_p.setPosition(evt.coordinate);
    }
}

var closer_p = document.getElementById("popup-closer");
if (closer_p) {
    closer_p.onclick = function () {
        console.log("close");
        overlay_p.setPosition(undefined);
        closer_p.blur();
        return false;
    };
}

function deleteAttribute(id, headerInfo, attrInfo) {
    console.log(attrInfo);

    $.ajax({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        url: "/layer_attribute_value/delete/" + id,
        type: "DELETE",
        beforeSend: function () {},
        success: function (response) {
            console.log(response);

            attrInfo.forEach(function (attr) {
                if (attr.id === id) {
                    attrInfo.pop(attr);
                }
            });
            infoHTML(headerInfo, attrInfo, true);
        },
        error: function (xhr, textStatus, error) {
            console.log(xhr.statusText);
            console.log(textStatus);
            console.log(error);
        },
        async: false,
    }).done(function (data) {});
}
function infoHTML(headerInfo, attrInfo, editAttrInfo = false) {
    console.log(attrInfo);
    console.log(headerInfo);
    var attach_no = 0;
    var htmlInfo =
        `
      <h1 class="px-4 py-2 text-sm text-gray-900 font-semibold border-b border-gray-300 text-center">Давхаргын дэлгэрэнгүй</h1>
      <div class="relative overflow-x-auto max-h-96 overflow-y-auto p-2">
        <table class="w-full text-xs text-left rtl:text-right text-gray-500 mb-2">
          <tbody>
            <tr class="">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">
                    Давхаргын төрөл
                </th>
                <td class="px-3 py-1">
                  ` +
        headerInfo.layer_group_name +
        `
                </td>
            </tr>
            <tr class="">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">
                    Дэд ангилал
                </th>
                <td class="px-3 py-1">
                ` +
        headerInfo.layer_classify_name +
        `
                </td>
            </tr>
            <tr class="">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">
                    Давхаргын нэр
                </th>
                <td class="px-3 py-1">
                ` +
        headerInfo.name +
        `
                </td>
            </tr>
            <tr class="">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">
                    Дугаар
                </th>
                <td class="px-3 py-1">
                ` +
        headerInfo.layer_classify_code +
        `
                </td>
        </tr> `;
    if (headerInfo.area_ha) {
        htmlInfo +=
            `
            <tr id="area">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">
                    Талбай
                </th>
                <td class="px-3 py-1 max-w-xs text-justify">
                ` +
            headerInfo.area_ha +
            `
                </td>
            </tr>`;
    }

    htmlInfo +=
        `
            <tr class="">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">
                    Тайлбар
                </th>
                <td class="px-3 py-1 max-w-xs text-justify">
                ` +
        headerInfo.description +
        `
                </td>
            </tr>`;
    let htmlAttr = "";

    attrInfo.forEach(function (attr) {
        var attrValue = attr.attr_value ? attr.attr_value : "";
        if (attr.data_type === 912) {
            htmlAttr +=
                `
            <tr class="">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">` +
                attr.name +
                `
                </th>
                <td class="px-3 py-1 max-w-xs text-justify">
                    <a href="../../` +
                attrValue +
                `">
                        ` +
                attrValue +
                `
                    </a>
                </td>
            </tr>
        `;
        } else {
            htmlAttr +=
                `
            <tr class="">
                <th scope="row" class="px-3 py-1 font-medium text-gray-900 whitespace-nowrap">` +
                attr.name +
                `
                </th>
                <td class="px-3 py-1 max-w-xs text-justify">
                ` +
                attrValue +
                `
                </td>
            </tr>
        `;
        }
    });

    const tableFooter = `
          </tbody>
        </table>`;

    const htmlFooter = `
      </div>
      `;

    var button;
    if (editAttrInfo) {
        button = `
            <button id="edit-hide-button" class="flex items-center gap-2 w-auto text-gray-700 bg-white shadow font-medium rounded-lg text-xs mx-3 mb-2 px-5 py-1.5 text-center whitespace-nowrap" type="button">
                <svg class="w-3 h-3 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                </svg>
                Буцах
            </button>
        `;
    } else {
        button = `
            <button id="edit-show-button" class="flex items-center gap-2 w-auto text-gray-700 bg-white shadow font-medium rounded-lg text-xs mx-3 mb-2 px-5 py-1.5 text-center whitespace-nowrap" type="button">
                <svg class="w-3 h-3 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 1v5h-5M2 19v-5h5m10-4a8 8 0 0 1-14.947 3.97M1 10a8 8 0 0 1 14.947-3.97"/>
                </svg>
                 Мэдээлэл шинэчлэх
            </button>
        `;
    }
    var editForm;

    editFormHeader = `
        <div class="space-y-2 form pb-3 px-3" id="dropdown_attr_edit_form">
    `;

    var editFormInputs = "";
    attrInfo.forEach(function (attr) {
        var attrValue = attr.attr_value ? attr.attr_value : "";
        if (attr.data_type) {
            switch (attr.data_type) {
                case 901: {
                    editFormInputs +=
                        `<div class="fv-row">
                            <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                            <input type="text" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `"   data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">
                        </div>
                    `;
                    break;
                }
                case 902: {
                    editFormInputs +=
                        `<div class="fv-row">
                            <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                            <input type="number" step="1" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `" data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">
                        </div>
                    `;
                    break;
                }
                case 903: {
                    editFormInputs +=
                        `<div class="fv-row">
                            <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                            <input type="number" step="0.01" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `" data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">
                        </div>
                    `;
                    break;
                }
                case 906: {
                    editFormInputs +=
                        `<div class="fv-row">
                            <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                            <input type="text" pattern="[0-9]+([.][0-9]+)?" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `" data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">
                        </div>
                    `;
                    break;
                }
                case 908: {
                    editFormInputs +=
                        `<div class="fv-row">
                            <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                            <input type="number" min="0" max="100" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `"   data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">
                        </div>
                    `;
                    break;
                }
                case 905: {
                    editFormInputs +=
                        `<div class="fv-row">
                            <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                            <input type="date" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `"   data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">
                        </div>
                    `;
                    break;
                }
                case 911: {
                    editFormInputs +=
                        `<div class="fv-row">
                            <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                             <input type="text" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `"   data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">
                        </div>
                    `;
                    break;
                }
                case 912: {
                    editFormInputs +=
                        `<div class="fv-row">

                            <label class="block mb-1 text-xs font-medium text-gray-900">` +
                        attr.name +
                        `</label>
                            <div class="flex gap-2">
                                <a href="../../` +
                        attrValue +
                        `" target="_blank" rel="noopener noreferrer" class="w-full text-justify text-s cursor-pointer">
                                    <input type="text" value="` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-0 block w-full px-3 py-1.5 cursor-pointer">
                                </a>
                                <label for="attr_id_` +
                        attr.attribute_id +
                        `" class="w-auto text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-xs px-5 py-1.5 text-center cursor-pointer">
                                    <span class="indicator-label whitespace-nowrap">Файл солих</span>
                                </label>
                                <button  onclick="deleteAttribute(` +
                        attr.id +
                        `,headerInfo,attrInfo)" class="w-auto text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-xs px-5 py-1.5 text-center cursor-pointer">
                                    <svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
                                    </svg>
                                </button>

                                <input type="file" name="attr_id_` +
                        attr.attribute_id +
                        `" id="attr_id_` +
                        attr.attribute_id +
                        `" data-name="` +
                        attr.name +
                        `" data-type="` +
                        attr.data_type +
                        `" data-attr-id="` +
                        attr.attribute_id +
                        `" data-layer-id="` +
                        attr.layer_id +
                        `"  data-id="` +
                        attr.id +
                        `" value="../../` +
                        attrValue +
                        `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block px-3 py-1.5 hidden">
                            </div>
                        </div>
                    `;
                    break;
                }
            }
        }
    });
    `<div class="fv-row">
                <label for="code" class="block mb-2 text-sm font-medium text-gray-900">Код</label>
                <input type="number" autocomplete="off" name="code" id="code" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full px-3 py-1.5" required="" value="01">
            </div>
    `;
    let editFormFooter = `

                <button id="add-attachment" class="flex items-center gap-2 w-auto text-gray-700 bg-white shadow font-medium rounded-lg text-xs mb-2 px-5 py-1.5 text-center whitespace-nowrap" type="button">
                     Хавсралт нэмэх
                </button>
                    <div id="attachment-section">

                    </div>
                <div class="flex gap-2 items-center justify-end">
                    <button type="reset" class="w-auto text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-xs px-5 py-1.5 text-center" onclick="infoHTML(headerInfo, attrInfo, false)" data-kt-permission-edit-modal-action="cancel">
                        <span class="indicator-label">Цуцлах</span>
                    </button>
                    <button type="submit" class="w-auto text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-xs px-5 py-1.5 text-center" id="attr-submit-button" data-attr-edit-action="submit">
                        <span class="indicator-label">Хадгалах</span>
                    </button>
                </div>
        </div>
    `;

    editForm = editFormHeader + editFormInputs + editFormFooter;
    editAttrInfo
        ? (content_p.innerHTML =
              htmlInfo +
              htmlAttr +
              tableFooter +
              button +
              editForm +
              htmlFooter)
        : (content_p.innerHTML =
              htmlInfo + htmlAttr + tableFooter + button + htmlFooter);

    $("#edit-show-button").on("click", function () {
        infoHTML(headerInfo, attrInfo, true);
    });
    $("#add-attachment").on("click", function () {
        var attach_html =
            `
            <div class="flex gap-2 items-center">
                <div class="fv-row">
                    <label for="attach_type_` +
            attach_no +
            `" class="block mb-1 text-xs font-medium text-gray-900">` +
            "Хавсралтын төрөл сонгох" +
            `</label>
                    <select name="attach_type_` +
            attach_no +
            `" id="attach_type_` +
            attach_no +
            `" data-attach-no="` +
            attach_no +
            `" class="bg-white border-0 shadow text-gray-700 text-xs rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full px-3 py-1.5">

                    </select>
                </div>
                <div class="fv-row">
                    <label for="new_attachment_` +
            attach_no +
            `" class="block mb-1 text-xs font-medium text-gray-900">` +
            "Хавсралт" +
            `</label>
                    <input type="file" name="new_attachment_` +
            attach_no +
            `" id="new_attachment_` +
            attach_no +
            `" value="" class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                </div>
            </div>
        `;
        $("#attachment-section").append(attach_html);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            url: "/settings/attribute/getByDataType/912",
            type: "GET",
            beforeSend: function () {},
            success: function (response) {
                console.log(response);
                response.forEach((element) => {
                    $(`#attach_type_${attach_no}`).append(
                        `
                        <option value="` +
                            element.id +
                            `">` +
                            element.name +
                            `</option>
                    `,
                    );
                });
            },
            error: function (xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
            async: false,
        }).done(function (data) {});
        attach_no++;
    });

    $("#edit-hide-button").on("click", function () {
        infoHTML(headerInfo, attrInfo, false);
    });

    $("#attr-submit-button").on("click", function () {
        var attr_datas = [];
        var attr_datas_for_success = [];

        $("input[data-attr-id][data-layer-id]").each(function () {
            var attrId = $(this).data("attr-id");
            var layerId = $(this).data("layer-id");
            var name = $(this).data("name");
            var type = $(this).data("type");
            var value = "" + $(this).val();
            if (type === 912) {
                var id = $(this).data("id");
                const files = $(this)[0].files;
                if (files.length > 0) {
                    var fd = new FormData();
                    fd.append("file", files[0]);
                    fd.append("attribute_id", attrId);
                    fd.append("layer_id", layerId);
                    $.ajax({
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                "content",
                            ),
                        },
                        url: "/settings/attribute/attachmentUpload",
                        type: "POST",
                        data: fd,
                        contentType: false,
                        processData: false,
                        dataType: "json",
                        success: function (response) {
                            if (response.success === 1) {
                                // Uploaded successfully
                                attr_datas.push({
                                    id: id,
                                    attribute_id: attrId,
                                    geom_id: layerId,
                                    attr_value: response.filepath,
                                    data_type: type,
                                });
                                attr_datas_for_success.push({
                                    id: id,
                                    attribute_id: attrId,
                                    layer_id: layerId,
                                    attr_value: response.filepath,
                                    name: name,
                                    data_type: type,
                                });
                            } else {
                            }
                        },
                        error: function (xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },
                        async: false,
                    }).done(function (data) {});
                }
            } else {
                attr_datas.push({
                    attribute_id: attrId,
                    geom_id: layerId,
                    attr_value: value,
                    data_type: type,
                });
                attr_datas_for_success.push({
                    attribute_id: attrId,
                    layer_id: layerId,
                    attr_value: value,
                    name: name,
                    data_type: type,
                });
            }
        });

        $("select[data-attach-no]").each(function () {
            const no = $(this).data("attach-no");
            const attrId = $(this).find(":selected").val();
            const layerId = headerInfo.id;
            const name = $(this).find(":selected").text();
            const type = 912;
            const files = $(`#new_attachment_${no}`)[0].files;
            var value = "";
            console.log(files);
            if (files.length > 0) {
                var fd = new FormData();
                fd.append("file", files[0]);
                fd.append("attribute_id", attrId);
                fd.append("layer_id", layerId);
                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content",
                        ),
                    },
                    url: "/settings/attribute/attachmentUpload",
                    type: "POST",
                    data: fd,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (response) {
                        if (response.success === 1) {
                            // Uploaded successfully
                            attr_datas.push({
                                attribute_id: attrId,
                                geom_id: layerId,
                                attr_value: response.filepath,
                                data_type: type,
                            });
                            attr_datas_for_success.push({
                                attribute_id: attrId,
                                layer_id: layerId,
                                attr_value: response.filepath,
                                name: name,
                                data_type: type,
                            });
                        } else {
                        }
                    },
                    error: function (xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    },
                    async: false,
                }).done(function (data) {});
            }
        });

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            url: "/layer_attribute_value/updateMulti",
            type: "POST",
            data: { data: attr_datas },
            beforeSend: function () {},
            success: function (response) {
                console.log(response);
                attrInfo = attr_datas_for_success;
                $("#edit-hide-button").trigger("click");
            },
            error: function (xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
            async: false,
        }).done(function (data) {});
    });
}

var selectedParcelLayer = null;
var selectedFeature = null;

function zoomToGeom(headerInfo) {
    console.log(headerInfo.layer_type_id);
    var json_geometry = headerInfo.geom_json;
    if (selectedParcelLayer != null) {
        map.removeLayer(selectedParcelLayer);
        selectedParcelLayer = null;
    }

    var formatTmpParcel = new ol.format.GeoJSON();
    var tmpParcelfeatures = formatTmpParcel.readFeatures(json_geometry);
    var vectorSourcesTmpParcel = new ol.source.Vector();

    for (var i = 0; i < tmpParcelfeatures.length; i++) {
        tmpParcelfeatures[i].getGeometry().transform("EPSG:4326", "EPSG:3857");
        vectorSourcesTmpParcel.addFeature(tmpParcelfeatures[i]);
    }

    selectedParcelLayer = new ol.layer.Vector({
        source: vectorSourcesTmpParcel,
        visible: true,
        style: new ol.style.Style({
            stroke: new ol.style.Stroke({
                // width: 3, color: '#FFFFFF',
                width: 5,
                color: "white",
            }),
        }),
    });
    map.addLayer(selectedParcelLayer);

    if (selectedParcelLayer != null) {
        var extend = selectedParcelLayer.getSource().getExtent();
        var center = ol.extent.getCenter(extend);
        center_coords_4326 = ol.proj.transform(
            center,
            "EPSG:3857",
            "EPSG:4326",
        );

        var layerExtent = selectedParcelLayer.getSource().getExtent();
        console.log(tmpParcelfeatures);
        var geometryType = tmpParcelfeatures[0].getGeometry().getType();
        console.log(geometryType);

        selectedFeatureStyle(
            layerExtent,
            geometryType,
            vectorSourcesTmpParcel,
            headerInfo,
            center,
        );
    }
}

function selectedFeatureStyle(
    layerExtent,
    geomType,
    vectorSourcesTmpParcel,
    headerInfo,
    center,
) {
    console.log(headerInfo);
    if (selectedParcelLayer) {
        selectedParcelLayer.setStyle(undefined);

        if(headerInfo.layer_type_id == 145) {
            console.log("hello");
            var fill_color = "#ef4444";
            var fill_color_opacity = 0.3;
            var stroke_width = 4;
            var zoom_stroke_color = "#dc2626";
            var point_radius = 12;
            var point_zoom_level = 12;
        } else {
            var fill_color = headerInfo.zoom_fill_color
                ? headerInfo.zoom_fill_color
                : "#DE8F07";
            var fill_color_opacity = (headerInfo.zoom_opacity || 0.5) * 256 - 1;
            fill_color = fill_color + fill_color_opacity.toString(16);

            var stroke_width = headerInfo.stroke_width ? headerInfo.stroke_width : 8;
            var zoom_stroke_color = headerInfo.zoom_stroke_color ? headerInfo.zoom_stroke_color : "#000000";
            var point_radius = headerInfo.point_radius ? headerInfo.point_radius : 8;
            var point_zoom_level = headerInfo.point_zoom_level ? headerInfo.point_zoom_level : 12;
        }
        console.log(fill_color);
        if (geomType === "Point" || geomType === "MultiPoint") {
            selectedFeature = new ol.style.Style({
                image: new ol.style.Circle({
                    fill: new ol.style.Fill({
                        color: fill_color,
                    }),
                    stroke: new ol.style.Stroke({
                        // width: 3, color: '#FFFFFF',
                        width: stroke_width,
                        color: zoom_stroke_color,
                    }),
                    radius: point_radius,
                }),
            });

            map.getView().animate({
                center: center,
                duration: 2000,
                zoom: point_zoom_level,
            });
        } else {
            selectedFeature = new ol.style.Style({
                stroke: new ol.style.Stroke({
                    // width: 3, color: '#FFFFFF',
                    width: stroke_width,
                    color: zoom_stroke_color,
                }),
                fill: new ol.style.Fill({
                    color: fill_color,
                }),
            });

            map.getView().fit(layerExtent, map.getSize());
        }
        selectedParcelLayer.setStyle(selectedFeature);
    }
}
