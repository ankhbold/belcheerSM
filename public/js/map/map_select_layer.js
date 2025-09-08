const selectedLayersList = document.getElementById('selected-layers-list');
const selectedLayersLegendList = document.getElementById('selected-layers-legend-list');
var layer_ids = [];
$('.show-layer-data').off().on("change", function () {
    layer_id = ($(this).data('layertypeid'));
    layerName = ($(this).data('layername'));
    layerGroupId = ($(this).data('groupid'));
    layer_type_id = 'layer-type-' + layer_id;

    if(layerGroupId == layer_data_cube) {
        var dateInput = document.getElementById('layers-date').value;
        if (!dateInput) {
            Swal.fire({
                text: 'Огноо сонгоно уу.',
                icon: 'error',
                confirmButtonText: 'OK',
                width: '25em',
            });
            return;
        } 
        if ($("input[name=" + layer_type_id + "]").prop("checked")) {     
            showDatacubLayer(layer_id, true);
        } else {
            showDatacubLayer(layer_id, false);
        }
    }

    

    if ($("input[name=" + layer_type_id + "]").prop("checked")) {
        $('.check_lbl_layer_' + layer_id).removeClass('hover:bg-lime-500/10');
        $('.check_lbl_layer_' + layer_id).addClass('hover:bg-lime-500/50 bg-lime-500/30');

        var htmlContent_updated = $('.check_lbl_layer_' + layer_id).html();
        htmlContent_updated = $('<div>' + htmlContent_updated + '</div>');
        console.log("1: ", htmlContent_updated);

        var elementToChangeId = htmlContent_updated.find('#check_layer_'+layer_id);
        elementToChangeId.attr('id', 'selected_check_layer_'+layer_id);        

        htmlContent = htmlContent_updated.html();

        htmlConf = `<li id = "selected-layer-conf-` + layer_id + `" data-layername = "` + layerName + `" class="flex flex-row gap-2 items-center justify-between">
                        <div class="wrapper w-6 rotate-90">
                            <div class="slider-wrapper flex gap-1 items-center justify-center">
                                <input type="range" min="0" max="1" value="1" id="layer-opacity-`+ layer_id + `" name = "` + layerName + `" class = "layer-opacity-` + layer_id + `  accent-lime-500 text-gray-300 w-[70px] h-0.5 rotate-180" step="0.01">
                                <output for="layer-opacity-`+ layer_id + `" class = "text-xs test-oppp -rotate-90" id="slider-value">1</output>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2 items-center justify-center">
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="bg-white border outline-auto border-gray-700 rounded-full p-1 hover:border-red-500" onclick = "layerStyle(` + layer_id + `, '` + layerName + `')">
                                    <svg class="w-3 h-3 text-gray-700 hover:text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 21">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.418 17.861 1 20l2.139-6.418m4.279 4.279 10.7-10.7a3.027 3.027 0 0 0-2.14-5.165c-.802 0-1.571.319-2.139.886l-10.7 10.7m4.279 4.279-4.279-4.279m2.139 2.14 7.844-7.844m-1.426-2.853 4.279 4.279"/>
                                    </svg>
                                </button>
                                <div id = "layer_styles_`+layer_id+`" x-show="open" @click.away="open = false" class="absolute z-50 right-0 top-0 mr-6 mt-0 bg-white border rounded shadow-md text-xs w-[170px]">
                                </div>
                            </div>
                            <div id = "`+ layer_id + `" name = "layer-remove" data-layername = "` + layerName + `" data-layerid = "` + layer_id + `" class="bg-white border outline-auto border-gray-700 rounded-full p-1 hover:border-red-500">
                                <svg id = "`+ layer_id + `" name = "layer-remove" data-layername = "` + layerName + `" class="w-3 h-3 text-gray-700 hover:text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                                    <path id = "`+ layer_id + `" name = "layer-remove" data-layername = "` + layerName + `" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z" />
                                </svg>
                            </div>
                            <div id = "layer-visible-`+ layer_id + `" name = "layer-visible"  data-layername = "` + layerName + `" data-layerid = "` + layer_id + `" class="bg-white border outline-auto border-gray-700 rounded-full p-1 hover:border-red-500">
                                <svg id = "layer-visible-`+ layer_id + `" name = "layer-visible"  data-layername = "` + layerName + `" data-layerid = "` + layer_id + `" class="w-3 h-3 text-gray-700 hover:text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
                                    <g id = "layer-visible-`+ layer_id + `" name = "layer-visible"  data-layername = "` + layerName + `" data-layerid = "` + layer_id + `" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path id = "layer-visible-`+ layer_id + `" name = "layer-visible"  data-layername = "` + layerName + `" data-layerid = "` + layer_id + `" d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                        <path id = "layer-visible-`+ layer_id + `" name = "layer-visible"  data-layername = "` + layerName + `" data-layerid = "` + layer_id + `" d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z" />
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </li>`;

        htmlContent = htmlContent + htmlConf;
        var newElement = document.createElement('li');
        newElement.id = 'selected-layer-' + layer_id;
        newElement.innerHTML = htmlContent;        
        selectedLayersList.appendChild(newElement);

        $.ajax({
            url: '/get/layer_legend/' + layer_id,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    response.styles.forEach(function(style) {
                        console.log('fill_color:', style.fill_color); // Should show "#0565ff"
                        console.log('opacity:', style.opacity);     // Should show "0.5"
                        console.log('boundary_color:', style.boundary_color); 
                        var layerLegendContent = `
                            <li class="legend-style-${style.layer_type_id} flex items-center p-2 gap-4 border-b border-gray-200">
                                <div style="
                                        width: 20px;
                                        height: 20px;
                                        background-color: ${style.fill_color};
                                        border: 1px solid ${style.boundary_color} ;
                                        border-radius: 4px;">
                                    </div>    
                                <span class="text-xs text-gray-800 font-medium">${style.name}</span>
                            </li>`;

                        
                        $('#selected-layers-legend-list').append(layerLegendContent);
                    });
                } else {
                    console.error('No styles found:', response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching legend styles:', error);
            }
        });
        
        
        document.getElementById('selected-layer-' + layer_id).className += 'flex gap-1 bg-gray-50 rounded-lg p-2 border border-gray-100 selected-layer-' + layer_id;
        layer_ids.push(layer_id);
        myElement = document.getElementById('selected_check_layer_'+layer_id);
        
        myElement.removeAttribute('onclick');
        myElement.setAttribute('onclick', "newClickHandler("+ layer_id +")");
    } else {
        removeSelectedLayer(layer_id);
    }
    document.getElementById('selected-layer-count').innerHTML = layer_ids.length;
        
    
});

function newClickHandler(layer_id) {
    console.log(layer_id);
    
    var i = 0;
    while(i < layer_ids.length)
    {
        if(layer_ids[i] === layer_id)
        {
            selection_layer_id = layer_ids[i];
            $('.selected-layer-' + layer_ids[i]).removeClass('bg-gray-50');
            $('.selected-layer-' + layer_ids[i]).addClass('bg-lime-500/30');
        }else{
            $('.selected-layer-' + layer_ids[i]).removeClass('bg-lime-500/30');
            $('.selected-layer-' + layer_ids[i]).addClass('bg-gray-50');
        }
        i++;
    }
  }

function removeSelectedLayer(layer_id) {
    layer_id = parseInt(layer_id);
    $('.check_lbl_layer_' + layer_id).removeClass('hover:bg-lime-500/50 bg-lime-500/30');
    $('.check_lbl_layer_' + layer_id).addClass('hover:bg-lime-500/10');

    var childElement = document.getElementById('selected-layer-' + layer_id);
    var legendElements = document.getElementsByClassName('legend-style-' + layer_id);

    if (childElement && selectedLayersList) {
        // Remove the child element from the parent
        selectedLayersList.removeChild(childElement);

        if (legendElements && legendElements.length > 0) {
            // Iterate over the collection and remove each element
            Array.from(legendElements).forEach(function(legendElement) {
                legendElement.parentNode.removeChild(legendElement);
            });
        }

        layerRemoveById(layer_id);

        var i = 0;
        while (i < layer_ids.length) {
            if (layer_ids[i] === layer_id) {
                layer_ids.splice(i, 1);
            } else {
                ++i;
            }
        }
    } else {

    }

    document.getElementById('selected-layer-count').innerHTML = layer_ids.length;
    if (document.getElementById('check_layer_' + layer_id) != null) {
        document.getElementById('check_layer_' + layer_id).checked = false;
    }
}
 
selectedLayersList.addEventListener('click', function (event) {
    var target = event.target;
    var attrId = target.id;    
    if(document.getElementById(attrId))
    {
        layer_visible_type = document.getElementById(attrId).getAttribute('name');
        layer_id = document.getElementById(attrId).getAttribute('data-layerid');
        layer_name = document.getElementById(attrId).getAttribute('data-layername');        
        if(document.getElementById(attrId) != null)
        {
            layer_visible_type = document.getElementById(attrId).getAttribute('name');
            layer_id = document.getElementById(attrId).getAttribute('data-layerid');
            layer_group_id = document.getElementById(attrId).getAttribute('data-groupid');
            layer_name = document.getElementById(attrId).getAttribute('data-layername');        
            if(layer_visible_type === 'layer-remove')
            {
                removeSelectedLayer(layer_id); 
            }

            if(layer_visible_type === 'layer-visible')
            {
                layerVisibleSwitch(layer_id, layer_group_id, layer_name, geoserver_url+geoserver_sub_url);
            }
        }
    }
});

selectedLayersList.addEventListener('change', function (event) {
    var target = event.target;
    var attrId = target.id;
    var attrName = target.name;  
    
    console.log("target: ", target, attrId, attrName);
    if (target.classList.contains(attrId)) {
        var updatedValue = target.value;
        var outputElement = target.nextElementSibling;
        outputElement.textContent = updatedValue;
        map.getLayers().forEach(function (layer) {
            if (typeof layer !== "undefined" && (layer.get("name") != undefined) & (layer.get("name") === attrName)) {
                layer.setOpacity(parseFloat(updatedValue));
            }
        });
    }
});

function moveLayerUp(layerId) {
    const layerElement = document.getElementById('selected-layer-' + layerId);
    const previousLayerElement = layerElement.previousElementSibling;
    if (previousLayerElement) {
        selectedLayersList.insertBefore(layerElement, previousLayerElement);
    }
}

function moveLayerDown(layerId) {
    const layerElement = document.getElementById('selected-layer-' + layerId);
    const nextLayerElement = layerElement.nextElementSibling;
    if (nextLayerElement) {
        selectedLayersList.insertBefore(nextLayerElement, layerElement);
    }
}

selectedLayersList.addEventListener('click', function (event) {
    const target = event.target;
    const attrName = target.getAttribute('name');
    if (attrName === 'layer-move-up') {
        const layerId = target.getAttribute('data-layerid');
        moveLayerUp(layerId);
    } else if (attrName === 'layer-move-down') {
        const layerId = target.getAttribute('data-layerid');
        moveLayerDown(layerId);
    }
});

function layerStyle(layer_id, layerName)
{
    layer_styles = document.getElementById('layer_styles_'+layer_id);
    layer_styles.innerHTML = '';
    $.ajax({
        url: "/map/layerstyle/bylayerid",
        type: "GET",
        data: {            
            layer_id: layer_id,
        },
        success: function (response) {
            if (response) {                
                var result = response.data.layer_styles;
                styleHtml = '';
                console.log(result);
                for(i = 0; i < result.length; i++) {
                    styleHtml += `<div class="flex items-center p-2 rounded hover:bg-gray-100">
                                            <input id="radio_`+result[i].id+`" type="radio" value="" name="radio_`+layer_id+`" class="w-4 h-4 text-lime-600 bg-gray-100 border-gray-300" onchange="selectStyle(`+result[i].id+`, `+result[i].attribute_id+`, `+layer_id+`, '`+ layerName +`', `+result[i].date_interval_code+`)">
                                            <label for="radio_`+result[i].id+`" class="w-full ms-2 font-normal text-gray-900 rounded">`+result[i].name+`</label>
                                        </div>`;
                }
                                            
                layer_styles.innerHTML += styleHtml;
            }
        },
        error: function (xhr, textStatus, error) {
            console.log(xhr.statusText);
            console.log(textStatus);
            console.log(error);
        },
        async: false,
    });
}

function selectStyle(classify_id, attribute_id, layer_id, layerName, date_interval_code)
{
    console.log(date_interval_code);
    var q_type = 1;
    var date = 2022;
    if(attribute_id == null)
    {
        q_type = 2;
    }

    layerReload(layer_id, layerName, geoserver_url+geoserver_sub_url, q_type, date, date_interval_code, classify_id, attribute_id, true);
}


