<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{trans('display.general_edit')}}</h3>
<form action="#" onsubmit="event.preventDefault(); edit_water_land();" enctype="multipart/form-data" class="overflow-y-auto h-auto space-y-3 form px-6 bg-gray-50 py-2 rounded-b-lg" id="kt_modal_edit_water_land_form">
    <div class="flex flex-col gap-2">
        <div class="relative w-full">
            <label for="water_land_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.water_land_name')}}</label>
            <input type="text" name="water_land_name" id="water_land_name_before" autocomplete="off" requicyan="" required="" placeholder="{{trans('display.water_land_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$waterLand->name}}">
            <input id="water_id" name="id" value="{{$id}}" class="hidden">
            <div class="text-sm text-red-500" id="waterlandNameError" style="display: none;">{{ trans('display.general_required_message') }}</div>
        </div>
        <label for="geo_type" class="block text-sm mb-1 font-normal text-gray-600 mb-1">Төрөл засварлах</label>
        <select id="geo_type" name="geo_type" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="">
            <option value="" disabled selected hidden>Геометрийн төрлийг сонгоно уу</option>
            @foreach ($geo_types as $geo_type)
            <option value="{{ $geo_type->id }}" {{ $geo_type->id == @$waterLand->geometry_type ? 'selected' : '' }}>
                {{ $geo_type->name }}
            </option>
            @endforeach
        </select>
        <div hidden class="relative w-full">
            <label for="x_coordinate">X Coordinate:</label>
            <input geo_type="text" id="x_coordinate" />
        </div>

        <div hidden class="relative w-full">
            <label for="y_coordinate">Y Coordinate:</label>
            <input type="text" id="y_coordinate" />
        </div>

        <div id="coordinate_area" class="w-full hidden">
            <label for="coordinates" class="block text-sm mb-1 font-normal text-gray-600 mb-1">Координат</label>
            <textarea name="coordinates" id="coordinates" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-sky-500 focus:border-sky-500 block w-full p-2.5 " placeholder="Координатыг x1,y1;x2,y2;x3,y3... форматаар оруулна.">{{ $waterLand->geometry}}</textarea>
        </div>
        <div class="relative w-full">
            <label for="description" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.general_description')}}</label>
            <input type="text" name="description" id="description_before" autocomplete="off" requicyan="" required="" placeholder="{{trans('display.general_description')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$waterLand->description}}">
            <div class="text-sm text-red-500" id="waterlandDesError" style="display: none;">{{ trans('display.general_required_message') }}</div>
        </div>
    </div>
    <div class="flex items-center gap-2 w-full p-4 pt-0">
        <button type="reset" class="w-1/2 text-lime-500 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="reset-button" data-kt--type-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" onclick="edit_water_land()" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="kt_modal_add_layer_type_form">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    var csrfToken = "{{ csrf_token() }}";

</script>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script>
    document.getElementById('water_land_name_before').addEventListener('input', function() {
        validateInput('water_land_name_before', 'waterlandNameError');
    });

    document.getElementById('description_before').addEventListener('input', function() {
        validateInput('description_before', 'waterlandDesError');
    });
    document.getElementById('submit-button').addEventListener('click', function() {
        validateInput('water_land_name_before', 'waterlandNameError');
        validateInput('description_before', 'waterlandDesError');
    });

    function validateInput(inputId, errorId) {
        var inputValue = document.getElementById(inputId).value;
        var errorElement = document.getElementById(errorId);
        var inputElement = document.getElementById(inputId);

        if (inputValue.trim() === '') {
            errorElement.style.display = 'block';
            inputElement.style.outline = '1px solid red';
        } else {
            errorElement.style.display = 'none';
            inputElement.style.outline = '';
        }
    }

</script>
<script>
    var backdrop = $('.kt_modal_backdrop');

    $(document).on('click', '#reset-button', function() {
        toggleModal(false);
        backdrop.addClass('hidden');
    });
    var firstFormValues = {};

    function captureFirstFormValues() {
        firstFormValues.waterLandNameBefore = $('#water_land_name_before').val();
        firstFormValues.geoTypeBefore = $('#geo_type').val();
        firstFormValues.xCoordinateBefore = $('#x_coordinate').val();
        firstFormValues.yCoordinateBefore = $('#y_coordinate').val();
        firstFormValues.coordinatesBefore = $('#coordinates').val();
        firstFormValues.descriptionBefore = $('#description_before').val();
    }

    function populateSecondForm() {
        $('#water_land_name_before').val(firstFormValues.waterLandNameBefore);
        $('#geo_type').val(firstFormValues.geoTypeBefore);
        $('#x_coordinate').val(firstFormValues.xCoordinateBefore);
        $('#y_coordinate').val(firstFormValues.yCoordinateBefore);
        $('#coordinates').val(firstFormValues.coordinatesBefore);
        $('#coordinate_area').removeClass("hidden");
        $('#description_before').val(firstFormValues.descriptionBefore);
    }

    function finishDrawing() {

        captureFirstFormValues();

        populateSecondForm();

        showForm();
        toggleModal(true);
    }

    function updateFormBasedOnGeometryType() {
        var selectedType = $('#geo_type').val();
        console.log(selectedType);
        if (!selectedType) {
            showBeforeDrawForm();
        } else {
            hideForm();
            if (selectedType === '703') {
                $('#geo_type_after').val('LineString');
            } else if (selectedType === '701') {
                $('#geo_type_after').val('Polygon');
            } else if (selectedType === '702') {
                $('#geo_type_after').val('Point');
            }
        }
    }

    // Call updateFormBasedOnGeometryType when the geometry type is changed
    $('#geo_type').on('change', updateFormBasedOnGeometryType);

    var waterLand_geo_type = document.getElementById('geo_type');
    var form = document.getElementById('kt_modal_edit_water_land_form');
    var drawInProgress = false;
    var clickCount = 0;
    var draw = null;
    var vectorLayer = new ol.layer.Vector({
        source: new ol.source.Vector()
    });

    function showForm() {
        if (form) {
            form.style.display = 'block';
        } else {
            console.error('Form element is null or not found.');
        }
    }


    // Function to hide the form
    function hideForm() {
        $('#kt_modal_edit_water_land_form').hide();
        $('#close-button-waterLand').trigger('click'); // Trigger click on the close button
    }

    document.addEventListener('DOMContentLoaded', function() {
        var waterLand_geo_type = document.getElementById('geo_type');

        var feedbackDraw = null;
        var sourceFeedback = null;
        var draw = null;

        waterLand_geo_type.addEventListener('change', function(evt) {
            var selectedValue = waterLand_geo_type.value;
            console.log("otrkr");
            // Hide or show the form based on the selected option
            if (selectedValue == 702 || selectedValue == 703 || selectedValue == 701) {
                hideForm();
            } else {
                showForm();
            }

            // Trigger addInteraction based on the selected value
            addInteraction();
        });
    });

    var source = new ol.source.Vector();
    var clickCount = 0;
    var drawInProgress = false;
    var featureCoordinates = [];
    var lastClickTime = 0;
    var doubleClickThreshold = 300;

    map.on('click', function(evt) {
        var currentTime = new Date().getTime();
        var timeDifference = currentTime - lastClickTime;

        if (timeDifference <= doubleClickThreshold) {
            // Double click detected
            finishDrawing();
            showForm();
            // Reset click count, draw in progress, and feature coordinates
            clickCount = 0;
            drawInProgress = false;
            featureCoordinates = [];
        } else {
            // Not a double click, continue with the regular logic
            lastClickTime = currentTime;
            clickCount++;

            var selectedType = $('#geo_type').val();

            if (clickCount === 1 && selectedType === 'Point') {
                // Show the form for Point after the first click
                finishDrawing();
                showForm();
            } else if ((clickCount === 2 && selectedType === 'LineString') || (clickCount === 2 && selectedType === 'Polygon')) {
                // Set draw in progress to true after the second click for LineString or Polygon
                drawInProgress = true;
                // Record the first coordinate for LineString or Polygon
                featureCoordinates.push(evt.coordinate);
            } else if (drawInProgress && (selectedType === 'LineString' || selectedType === 'Polygon')) {
                // Record the coordinates for LineString or Polygon
                featureCoordinates.push(evt.coordinate);
            } else if (drawInProgress && clickCount >= 3) {
                // Check if the user completes drawing
                var firstCoordinate = featureCoordinates[0];
                var lastCoordinate = featureCoordinates[featureCoordinates.length - 1];

                if ((selectedType === 'LineString' && clickCount === 3) ||
                    (selectedType === 'Polygon' && clickCount >= 4 &&
                        Math.abs(lastCoordinate[0] - evt.coordinate[0]) < 1e-9 &&
                        Math.abs(lastCoordinate[1] - evt.coordinate[1]) < 1e-9)) {
                    // For LineString, consider it complete after the third click
                    // For Polygon, consider it complete after the fourth click when connecting the last point to the first point
                    finishDrawing();
                    showForm();
                    // Reset click count, draw in progress, and feature coordinates
                    clickCount = 0;
                    drawInProgress = false;
                    featureCoordinates = [];
                } else {
                    // Continue recording coordinates
                    featureCoordinates.push(evt.coordinate);
                }
            } else {
                // Reset click count for other cases
                clickCount = 0;
            }
        }
    });

    $('#cancelDrawing').on('click', function() {
        // Reset click count, draw in progress, and feature coordinates
        clickCount = 0;
        drawInProgress = false;
        featureCoordinates = [];

        // Clear drawn features from the map
        clearDrawnFeatures();
    });
    $('#reset-button').on('click', function() {
        // Clear drawn features from the map
        clearDrawnFeatures();

    });

    function clearDrawnFeatures() {
        // Assuming your map variable is named 'map'
        map.getLayers().forEach(function(layer) {
            if (layer instanceof ol.layer.Vector) {
                // Assuming the vector layer has a source
                layer.getSource().clear();
            }
        });
    }

    waterLand_geo_type.addEventListener('click', function(evt) {
        if (draw) {
            map.removeInteraction(draw);
            draw = null;
        }

        sourceFeedback = new ol.source.Vector();
        feedbackDraw = new ol.interaction.Draw({
            source: sourceFeedback
            , type: 'Point'
        });

        feedbackDraw.on('drawend', function(event) {
            var feature = event.feature;
            var geometry = feature.getGeometry();
            var coordinates = geometry.getCoordinates();
            var transformedCoordinates = ol.proj.transform(coordinates, 'EPSG:3857', 'EPSG:4326');
            var xCoordinate = transformedCoordinates[0].toFixed(6);
            var yCoordinate = transformedCoordinates[1].toFixed(6);

            document.getElementById('x_coordinate').value = xCoordinate;
            document.getElementById('y_coordinate').value = yCoordinate;

            showForm();
        });

        map.addInteraction(feedbackDraw);
    });

    var typeSelect1 = document.getElementById('geo_type');
    var vectorLayer = new ol.layer.Vector({
        source: source
    });

    var draw = null;

    function addInteraction() {
        const selectedType = typeSelect1.value;

        // Remove existing draw interaction if any
        if (draw) {
            map.removeInteraction(draw);
            draw = null;
        }

        // Remove the vector layer
        map.removeLayer(vectorLayer);

        // Create a new vector layer
        vectorLayer = new ol.layer.Vector({
            source: new ol.source.Vector()
        });

        switch (selectedType) {
            case '702':
                draw = new ol.interaction.Draw({
                    source: vectorLayer.getSource()
                    , type: 'Point'
                });
                break;
            case '703':
                draw = new ol.interaction.Draw({
                    source: vectorLayer.getSource()
                    , type: 'LineString'
                });
                break;
            case '701':
                draw = new ol.interaction.Draw({
                    source: vectorLayer.getSource()
                    , type: 'Polygon'
                });
                break;
            default:
                draw = null;
                break;
        }


        if (draw) {
            draw.on('drawend', function(evt) {
                var feature = evt.feature;
                var geometry = feature.getGeometry();
                var coordinates = [];

                if (geometry instanceof ol.geom.Point) {
                    coordinates = geometry.getCoordinates();
                    coordinates = ol.proj.transform(coordinates, 'EPSG:3857', 'EPSG:4326');
                } else if (geometry instanceof ol.geom.LineString || geometry instanceof ol.geom.Polygon) {
                    var wktFormat = new ol.format.WKT();
                    var wkt = wktFormat.writeGeometry(geometry);
                    coordinates = extractCoordinatesFromWKT(wkt);
                }

                var coordinateInput = document.getElementById('coordinates');
                if (coordinateInput) {
                    // Change this line to format as x1 y1, x2 y2, x3 y3...
                    var formattedCoordinates = coordinates.map(coord => {
                        if (Array.isArray(coord)) {
                            // For arrays (geometries with x, y), format as x y
                            return coord.map(c => c.toFixed(6)).join(' ');
                        } else if (typeof coord === 'number') {
                            // For single values (point geometries), format as x y
                            return coord.toFixed(6);
                        } else {
                            // Handle other cases if needed
                            return 'Invalid Coordinate';
                        }
                    }).join(', ');
                    coordinateInput.value = formattedCoordinates;
                }

                // Reset click count
                clickCount = 0;

                // Show the form
                showForm();
            });
            
            map.addInteraction(draw);

            // Show form immediately for Point or if LineString/Polygon is in progress
            if (selectedType === 'Point' || drawInProgress) {
                showForm();
            }
        }

        function extractCoordinatesFromWKT(wkt) {
            var coordinates = [];
            var matches = wkt.match(/-?\d+(\.\d+)? -?\d+(\.\d+)?/g);
            if (matches) {
                coordinates = matches.map(match => {
                    var coords = match.split(' ').map(parseFloat);
                    return ol.proj.transform(coords, 'EPSG:3857', 'EPSG:4326');
                });
            }
            return coordinates;
        }

        // Add the vector layer back to the map
        map.addLayer(vectorLayer);
    }

    // Event listener for 'geo_type' change
    waterLand_geo_type.addEventListener('change', function(evt) {
        var selectedValue = waterLand_geo_type.value;

        // Hide or show the form based on the selected option
        if (selectedValue === 'Point' || selectedValue === 'LineString' || selectedValue === 'Polygon') {
            hideForm();
        } else {
            showForm();
        }

        // Trigger addInteraction based on the selected value
        addInteraction();
    });

    // Event listener for 'geo_type' click
    waterLand_geo_type.addEventListener('click', function(evt) {
        // Trigger addInteraction on click
        drawInProgress = true;
        addInteraction();
    });

    typeSelect1.addEventListener('change', function(evt) {
        // Remove existing draw interaction and add new interaction
        map.removeInteraction(draw);
        drawInProgress = false;
        addInteraction();
    });

    // Initial setup
    addInteraction();

</script>
<script>
    function edit_water_land() {
        console.log('asass');
        var formData = new FormData(document.getElementById('kt_modal_edit_water_land_form'));
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
            , url: '/water/land/update'
            , type: 'POST'
            , data: formData
            , contentType: false
            , processData: false
            , beforeSend: function() {}
            , success: function(response) {
                $('#kt_modal_add_water_land_type').find("#close-button-waterLand").trigger('click');
                successSaveMessage();
                waterLandDatatable.draw();
            }
            , error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            }
            , complete: function() {}
            , async: false
        });
    }

</script>
