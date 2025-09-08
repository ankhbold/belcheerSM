<div class="flex flex-col gap-4">
    <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">2,340</span>
                    <h3 class="text-base font-normal text-gray-500">Lorem ipsum</h3>
                </div>
                <div class="ml-5 w-0 flex items-center justify-end flex-1 text-green-500 text-base font-bold">
                    14.6%
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">5,355</span>
                    <h3 class="text-base font-normal text-gray-500">Lorem ipsum</h3>
                </div>
                <div class="ml-5 w-0 flex items-center justify-end flex-1 text-green-500 text-base font-bold">
                    32.9%
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">385</span>
                    <h3 class="text-base font-normal text-gray-500">Lorem ipsum</h3>
                </div>
                <div class="ml-5 w-0 flex items-center justify-end flex-1 text-red-500 text-base font-bold">
                    -2.7%
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M14.707 12.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 14.586V3a1 1 0 012 0v11.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row gap-4">
        <div class="bg-white rounded-lg p-2 w-full">
            <div id="chart4" class="w-[100%] h-[800px]"></div>
        </div>
        <div class="flex flex-col gap-4 w-full">
            <div class="bg-white rounded-lg p-2 w-full">
                <div id="chart6" class="w-[100%] h-[400px]"></div>
            </div>
            <div class="bg-white rounded-lg p-2 w-full">
                <div id="chart5" class="w-[100%] h-[400px]"></div>
            </div>
        </div>
    </div>
</div>
<!-- chart1 -->
<script>
    // ApexCharts options and config
    window.addEventListener("load", function() {
        const options = {
            colors: ["#1A56DB", "#FDBA8C"],
            series: [{
                    name: "Organic",
                    color: "#1A56DB",
                    data: [{
                            x: "Mon",
                            y: 231
                        },
                        {
                            x: "Tue",
                            y: 122
                        },
                        {
                            x: "Wed",
                            y: 63
                        },
                        {
                            x: "Thu",
                            y: 421
                        },
                        {
                            x: "Fri",
                            y: 122
                        },
                        {
                            x: "Sat",
                            y: 323
                        },
                        {
                            x: "Sun",
                            y: 111
                        },
                    ],
                },
                {
                    name: "Social media",
                    color: "#FDBA8C",
                    data: [{
                            x: "Mon",
                            y: 232
                        },
                        {
                            x: "Tue",
                            y: 113
                        },
                        {
                            x: "Wed",
                            y: 341
                        },
                        {
                            x: "Thu",
                            y: 224
                        },
                        {
                            x: "Fri",
                            y: 522
                        },
                        {
                            x: "Sat",
                            y: 411
                        },
                        {
                            x: "Sun",
                            y: 243
                        },
                    ],
                },
            ],
            chart: {
                type: "bar",
                height: "320px",
                fontFamily: "Inter, sans-serif",
                toolbar: {
                    show: false,
                },
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: "70%",
                    borderRadiusApplication: "end",
                    borderRadius: 8,
                },
            },
            tooltip: {
                shared: true,
                intersect: false,
                style: {
                    fontFamily: "Inter, sans-serif",
                },
            },
            states: {
                hover: {
                    filter: {
                        type: "darken",
                        value: 1,
                    },
                },
            },
            stroke: {
                show: true,
                width: 0,
                colors: ["transparent"],
            },
            grid: {
                show: false,
                strokeDashArray: 4,
                padding: {
                    left: 2,
                    right: 2,
                    top: -14
                },
            },
            dataLabels: {
                enabled: false,
            },
            legend: {
                show: false,
            },
            xaxis: {
                floating: false,
                labels: {
                    show: true,
                    style: {
                        fontFamily: "Inter, sans-serif",
                        cssClass: 'text-xs font-normal fill-gray-500'
                    }
                },
                axisBorder: {
                    show: false,
                },
                axisTicks: {
                    show: false,
                },
            },
            yaxis: {
                show: false,
            },
            fill: {
                opacity: 1,
            },
        }

        if (document.getElementById("column-chart") && typeof ApexCharts !== 'undefined') {
            const chart = new ApexCharts(document.getElementById("column-chart"), options);
            chart.render();
        }
    });
</script>

<!-- chart2 -->
<script>
    // ApexCharts options and config
    window.addEventListener("load", function() {
        const getChartOptions = () => {
            return {
                series: [35.1, 23.5, 2.4, 5.4],
                colors: ["#1C64F2", "#16BDCA", "#FDBA8C", "#E74694"],
                chart: {
                    height: 320,
                    width: "100%",
                    type: "donut",
                },
                stroke: {
                    colors: ["transparent"],
                    lineCap: "",
                },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontFamily: "Inter, sans-serif",
                                    offsetY: 20,
                                },
                                total: {
                                    showAlways: true,
                                    show: true,
                                    label: "Unique visitors",
                                    fontFamily: "Inter, sans-serif",
                                    formatter: function(w) {
                                        const sum = w.globals.seriesTotals.reduce((a, b) => {
                                            return a + b
                                        }, 0)
                                        return `${sum}k`
                                    },
                                },
                                value: {
                                    show: true,
                                    fontFamily: "Inter, sans-serif",
                                    offsetY: -20,
                                    formatter: function(value) {
                                        return value + "k"
                                    },
                                },
                            },
                            size: "80%",
                        },
                    },
                },
                grid: {
                    padding: {
                        top: -2,
                    },
                },
                labels: ["Direct", "Sponsor", "Affiliate", "Email marketing"],
                dataLabels: {
                    enabled: false,
                },
                legend: {
                    position: "bottom",
                    fontFamily: "Inter, sans-serif",
                },
                yaxis: {
                    labels: {
                        formatter: function(value) {
                            return value + "k"
                        },
                    },
                },
                xaxis: {
                    labels: {
                        formatter: function(value) {
                            return value + "k"
                        },
                    },
                    axisTicks: {
                        show: false,
                    },
                    axisBorder: {
                        show: false,
                    },
                },
            }
        }

        if (document.getElementById("donut-chart") && typeof ApexCharts !== 'undefined') {
            var chart = new ApexCharts(document.getElementById("donut-chart"), getChartOptions());
            chart.render();

            // Get all the checkboxes by their class name
            var checkboxes = document.querySelectorAll('#devices input[type="checkbox"]');

            // Function to handle the checkbox change event
            function handleCheckboxChange(event, chart) {
                var checkbox = event.target;
                if (checkbox.checked) {
                    switch (checkbox.value) {
                        case 'desktop':
                            chart.updateSeries([15.1, 22.5, 4.4, 8.4]);
                            break;
                        case 'tablet':
                            chart.updateSeries([25.1, 26.5, 1.4, 3.4]);
                            break;
                        case 'mobile':
                            chart.updateSeries([45.1, 27.5, 8.4, 2.4]);
                            break;
                        default:
                            chart.updateSeries([55.1, 28.5, 1.4, 5.4]);
                    }

                } else {
                    chart.updateSeries([35.1, 23.5, 2.4, 5.4]);
                }
            }

            // Attach the event listener to each checkbox
            checkboxes.forEach((checkbox) => {
                checkbox.addEventListener('change', (event) => handleCheckboxChange(event, chart));
            });
        }
    });
</script>

<!-- chart3 -->
<script>
    // ApexCharts options and config
    window.addEventListener("load", function() {
        var options = {
            series: [{
                    name: "Income",
                    color: "#31C48D",
                    data: ["1420", "1620", "1820", "1420", "1650", "2120"],
                },
                {
                    name: "Expense",
                    data: ["788", "810", "866", "788", "1100", "1200"],
                    color: "#F05252",
                }
            ],
            chart: {
                sparkline: {
                    enabled: false,
                },
                type: "bar",
                width: "100%",
                height: 400,
                toolbar: {
                    show: false,
                }
            },
            fill: {
                opacity: 1,
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    columnWidth: "100%",
                    borderRadiusApplication: "end",
                    borderRadius: 6,
                    dataLabels: {
                        position: "top",
                    },
                },
            },
            legend: {
                show: true,
                position: "bottom",
            },
            dataLabels: {
                enabled: false,
            },
            tooltip: {
                shared: true,
                intersect: false,
                formatter: function(value) {
                    return "$" + value
                }
            },
            xaxis: {
                labels: {
                    show: true,
                    style: {
                        fontFamily: "Inter, sans-serif",
                        cssClass: 'text-xs font-normal fill-gray-500'
                    },
                    formatter: function(value) {
                        return "$" + value
                    }
                },
                categories: ["Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                axisTicks: {
                    show: false,
                },
                axisBorder: {
                    show: false,
                },
            },
            yaxis: {
                labels: {
                    show: true,
                    style: {
                        fontFamily: "Inter, sans-serif",
                        cssClass: 'text-xs font-normal fill-gray-500'
                    }
                }
            },
            grid: {
                show: true,
                strokeDashArray: 4,
                padding: {
                    left: 2,
                    right: 2,
                    top: -20
                },
            },
            fill: {
                opacity: 1,
            }
        }

        if (document.getElementById("bar-chart") && typeof ApexCharts !== 'undefined') {
            const chart = new ApexCharts(document.getElementById("bar-chart"), options);
            chart.render();
        }
    });
</script>

<!-- chart4 -->
<script>
    am5.ready(function() {

        // Create root element
        // https://www.amcharts.com/docs/v5/getting-started/#Root_element
        var root = am5.Root.new("chart4");


        // Set themes
        // https://www.amcharts.com/docs/v5/concepts/themes/
        root.setThemes([
            am5themes_Animated.new(root)
        ]);


        // Create chart
        // https://www.amcharts.com/docs/v5/charts/xy-chart/
        var chart = root.container.children.push(am5xy.XYChart.new(root, {
            panX: false,
            panY: false,
            wheelX: "none",
            wheelY: "none",
            layout: root.horizontalLayout
        }));


        // Add legend
        // https://www.amcharts.com/docs/v5/charts/xy-chart/legend-xy-series/
        var legendData = [];
        var legend = chart.children.push(
            am5.Legend.new(root, {
                nameField: "name",
                fillField: "color",
                strokeField: "color",
                //centerY: am5.p50,
                marginLeft: 20,
                y: 20,
                layout: root.verticalLayout,
                clickTarget: "none"
            })
        );

        var data = [{
            region: "Central",
            state: "North Dakota",
            sales: 920
        }, {
            region: "Central",
            state: "South Dakota",
            sales: 1317
        }, {
            region: "Central",
            state: "Kansas",
            sales: 2916
        }, {
            region: "Central",
            state: "Iowa",
            sales: 4577
        }, {
            region: "Central",
            state: "Nebraska",
            sales: 7464
        }, {
            region: "Central",
            state: "Oklahoma",
            sales: 19686
        }, {
            region: "Central",
            state: "Missouri",
            sales: 22207
        }, {
            region: "Central",
            state: "Minnesota",
            sales: 29865
        }, {
            region: "Central",
            state: "Wisconsin",
            sales: 32125
        }, {
            region: "Central",
            state: "Indiana",
            sales: 53549
        }, {
            region: "Central",
            state: "Michigan",
            sales: 76281
        }, {
            region: "Central",
            state: "Illinois",
            sales: 80162
        }, {
            region: "Central",
            state: "Texas",
            sales: 170187
        }, {
            region: "East",
            state: "West Virginia",
            sales: 1209
        }, {
            region: "East",
            state: "Maine",
            sales: 1270
        }, {
            region: "East",
            state: "District of Columbia",
            sales: 2866
        }, {
            region: "East",
            state: "New Hampshire",
            sales: 7294
        }, {
            region: "East",
            state: "Vermont",
            sales: 8929
        }, {
            region: "East",
            state: "Connecticut",
            sales: 13386
        }, {
            region: "East",
            state: "Rhode Island",
            sales: 22629
        }, {
            region: "East",
            state: "Maryland",
            sales: 23707
        }, {
            region: "East",
            state: "Delaware",
            sales: 27453
        }, {
            region: "East",
            state: "Massachusetts",
            sales: 28639
        }, {
            region: "East",
            state: "New Jersey",
            sales: 35763
        }, {
            region: "East",
            state: "Ohio",
            sales: 78253
        }, {
            region: "East",
            state: "Pennsylvania",
            sales: 116522
        }, {
            region: "East",
            state: "New York",
            sales: 310914
        }, {
            region: "South",
            state: "South Carolina",
            sales: 8483
        }, {
            region: "South",
            state: "Louisiana",
            sales: 9219
        }, {
            region: "South",
            state: "Mississippi",
            sales: 10772
        }, {
            region: "South",
            state: "Arkansas",
            sales: 11678
        }, {
            region: "South",
            state: "Alabama",
            sales: 19511
        }, {
            region: "South",
            state: "Tennessee",
            sales: 30662
        }, {
            region: "South",
            state: "Kentucky",
            sales: 36598
        }, {
            region: "South",
            state: "Georgia",
            sales: 49103
        }, {
            region: "South",
            state: "North Carolina",
            sales: 55604
        }, {
            region: "South",
            state: "Virginia",
            sales: 70641
        }, {
            region: "South",
            state: "Florida",
            sales: 89479
        }, {
            region: "West",
            state: "Wyoming",
            sales: 1603
        }, {
            region: "West",
            state: "Idaho",
            sales: 4380
        }, {
            region: "West",
            state: "New Mexico",
            sales: 4779
        }, {
            region: "West",
            state: "Montana",
            sales: 5589
        }, {
            region: "West",
            state: "Utah",
            sales: 11223
        }, {
            region: "West",
            state: "Nevada",
            sales: 16729
        }, {
            region: "West",
            state: "Oregon",
            sales: 17431
        }, {
            region: "West",
            state: "Colorado",
            sales: 32110
        }, {
            region: "West",
            state: "Arizona",
            sales: 35283
        }, {
            region: "West",
            state: "Washington",
            sales: 138656
        }, {
            region: "West",
            state: "California",
            sales: 457731
        }];


        // Create axes
        // https://www.amcharts.com/docs/v5/charts/xy-chart/axes/
        var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
            categoryField: "state",
            renderer: am5xy.AxisRendererY.new(root, {
                minGridDistance: 10
            }),
            tooltip: am5.Tooltip.new(root, {})
        }));

        yAxis.get("renderer").labels.template.setAll({
            fontSize: 12,
            location: 0.5
        })

        yAxis.data.setAll(data);

        var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
            renderer: am5xy.AxisRendererX.new(root, {}),
            tooltip: am5.Tooltip.new(root, {})
        }));


        // Add series
        // https://www.amcharts.com/docs/v5/charts/xy-chart/series/
        var series = chart.series.push(am5xy.ColumnSeries.new(root, {
            xAxis: xAxis,
            yAxis: yAxis,
            valueXField: "sales",
            categoryYField: "state",
            tooltip: am5.Tooltip.new(root, {
                pointerOrientation: "horizontal"
            })
        }));

        series.columns.template.setAll({
            tooltipText: "{categoryY}: [bold]{valueX}[/]",
            width: am5.percent(90),
            strokeOpacity: 0
        });

        series.columns.template.adapters.add("fill", function(fill, target) {
            if (target.dataItem) {
                switch (target.dataItem.dataContext.region) {
                    case "Central":
                        return chart.get("colors").getIndex(0);
                        break;
                    case "East":
                        return chart.get("colors").getIndex(1);
                        break;
                    case "South":
                        return chart.get("colors").getIndex(2);
                        break;
                    case "West":
                        return chart.get("colors").getIndex(3);
                        break;
                }
            }
            return fill;
        })

        series.data.setAll(data);

        function createRange(label, category, color) {
            var rangeDataItem = yAxis.makeDataItem({
                category: category
            });

            var range = yAxis.createAxisRange(rangeDataItem);

            rangeDataItem.get("label").setAll({
                fill: color,
                text: label,
                location: 1,
                fontWeight: "bold",
                dx: -130
            });

            rangeDataItem.get("grid").setAll({
                stroke: color,
                strokeOpacity: 1,
                location: 1
            });

            rangeDataItem.get("tick").setAll({
                stroke: color,
                strokeOpacity: 1,
                location: 1,
                visible: true,
                length: 130
            });

            legendData.push({
                name: label,
                color: color
            });

        }

        createRange("Central", "Texas", chart.get("colors").getIndex(0));
        createRange("East", "New York", chart.get("colors").getIndex(1));
        createRange("South", "Florida", chart.get("colors").getIndex(2));
        createRange("West", "California", chart.get("colors").getIndex(3));

        legend.data.setAll(legendData);

        // Add cursor
        // https://www.amcharts.com/docs/v5/charts/xy-chart/cursor/
        var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {
            xAxis: xAxis,
            yAxis: yAxis
        }));


        // Make stuff animate on load
        // https://www.amcharts.com/docs/v5/concepts/animations/
        series.appear();
        chart.appear(1000, 100);

    }); // end am5.ready()
</script>

<!-- chart5 -->
<script>
    am5.ready(function() {

        // Create root element
        // https://www.amcharts.com/docs/v5/getting-started/#Root_element 
        var root = am5.Root.new("chart5");


        // Set themes
        // https://www.amcharts.com/docs/v5/concepts/themes/ 
        root.setThemes([
            am5themes_Animated.new(root)
        ]);


        // Create chart
        // https://www.amcharts.com/docs/v5/charts/xy-chart/
        var chart = root.container.children.push(am5xy.XYChart.new(root, {
            panX: true,
            panY: true,
            wheelX: "panX",
            wheelY: "zoomX",
            maxTooltipDistance: 0,
            pinchZoomX: true
        }));


        var date = new Date();
        date.setHours(0, 0, 0, 0);
        var value = 100;

        function generateData() {
            value = Math.round((Math.random() * 10 - 4.2) + value);
            am5.time.add(date, "day", 1);
            return {
                date: date.getTime(),
                value: value
            };
        }

        function generateDatas(count) {
            var data = [];
            for (var i = 0; i < count; ++i) {
                data.push(generateData());
            }
            return data;
        }


        // Create axes
        // https://www.amcharts.com/docs/v5/charts/xy-chart/axes/
        var xAxis = chart.xAxes.push(am5xy.DateAxis.new(root, {
            maxDeviation: 0.2,
            baseInterval: {
                timeUnit: "day",
                count: 1
            },
            renderer: am5xy.AxisRendererX.new(root, {}),
            tooltip: am5.Tooltip.new(root, {})
        }));

        var yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
            renderer: am5xy.AxisRendererY.new(root, {})
        }));


        // Add series
        // https://www.amcharts.com/docs/v5/charts/xy-chart/series/
        for (var i = 0; i < 10; i++) {
            var series = chart.series.push(am5xy.LineSeries.new(root, {
                name: "Series " + i,
                xAxis: xAxis,
                yAxis: yAxis,
                valueYField: "value",
                valueXField: "date",
                legendValueText: "{valueY}",
                tooltip: am5.Tooltip.new(root, {
                    pointerOrientation: "horizontal",
                    labelText: "{valueY}"
                })
            }));

            date = new Date();
            date.setHours(0, 0, 0, 0);
            value = 0;

            var data = generateDatas(100);
            series.data.setAll(data);

            // Make stuff animate on load
            // https://www.amcharts.com/docs/v5/concepts/animations/
            series.appear();
        }


        // Add cursor
        // https://www.amcharts.com/docs/v5/charts/xy-chart/cursor/
        var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {
            behavior: "none"
        }));
        cursor.lineY.set("visible", false);


        // Add scrollbar
        // https://www.amcharts.com/docs/v5/charts/xy-chart/scrollbars/
        chart.set("scrollbarX", am5.Scrollbar.new(root, {
            orientation: "horizontal"
        }));

        chart.set("scrollbarY", am5.Scrollbar.new(root, {
            orientation: "vertical"
        }));


        // Add legend
        // https://www.amcharts.com/docs/v5/charts/xy-chart/legend-xy-series/
        var legend = chart.rightAxesContainer.children.push(am5.Legend.new(root, {
            width: 200,
            paddingLeft: 15,
            height: am5.percent(100)
        }));

        // When legend item container is hovered, dim all the series except the hovered one
        legend.itemContainers.template.events.on("pointerover", function(e) {
            var itemContainer = e.target;

            // As series list is data of a legend, dataContext is series
            var series = itemContainer.dataItem.dataContext;

            chart.series.each(function(chartSeries) {
                if (chartSeries != series) {
                    chartSeries.strokes.template.setAll({
                        strokeOpacity: 0.15,
                        stroke: am5.color(0x000000)
                    });
                } else {
                    chartSeries.strokes.template.setAll({
                        strokeWidth: 3
                    });
                }
            })
        })

        // When legend item container is unhovered, make all series as they are
        legend.itemContainers.template.events.on("pointerout", function(e) {
            var itemContainer = e.target;
            var series = itemContainer.dataItem.dataContext;

            chart.series.each(function(chartSeries) {
                chartSeries.strokes.template.setAll({
                    strokeOpacity: 1,
                    strokeWidth: 1,
                    stroke: chartSeries.get("fill")
                });
            });
        })

        legend.itemContainers.template.set("width", am5.p100);
        legend.valueLabels.template.setAll({
            width: am5.p100,
            textAlign: "right"
        });

        // It's is important to set legend data after all the events are set on template, otherwise events won't be copied
        legend.data.setAll(chart.series.values);


        // Make stuff animate on load
        // https://www.amcharts.com/docs/v5/concepts/animations/
        chart.appear(1000, 100);

    }); // end am5.ready()
</script>

<!-- chart6 -->
<script>
    am5.ready(function() {

        // Create root element
        // https://www.amcharts.com/docs/v5/getting-started/#Root_element
        var root = am5.Root.new("chart6");


        // Set themes
        // https://www.amcharts.com/docs/v5/concepts/themes/
        root.setThemes([
            am5themes_Animated.new(root)
        ]);


        // Create chart
        // https://www.amcharts.com/docs/v5/charts/xy-chart/
        var chart = root.container.children.push(am5xy.XYChart.new(root, {
            panX: true,
            panY: true,
            wheelX: "panX",
            wheelY: "zoomX",
            scrollbarX: am5.Scrollbar.new(root, {
                orientation: "horizontal"
            }),
            scrollbarY: am5.Scrollbar.new(root, {
                orientation: "vertical"
            }),
            pinchZoomX: true
        }));


        // Add cursor
        // https://www.amcharts.com/docs/v5/charts/xy-chart/cursor/
        var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {}));
        cursor.lineY.set("visible", false);


        // Create axes
        // https://www.amcharts.com/docs/v5/charts/xy-chart/axes/
        var xRenderer = am5xy.AxisRendererX.new(root, {
            minGridDistance: 15
        });

        xRenderer.labels.template.setAll({
            rotation: -90,
            centerY: am5.p50,
            centerX: 0
        });

        xRenderer.grid.template.setAll({
            visible: false
        });

        var xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
            maxDeviation: 0.3,
            categoryField: "category",
            renderer: xRenderer,
            tooltip: am5.Tooltip.new(root, {})
        }));

        var yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
            maxDeviation: 0.3,
            renderer: am5xy.AxisRendererY.new(root, {})
        }));


        // Create series
        // https://www.amcharts.com/docs/v5/charts/xy-chart/series/
        var series = chart.series.push(am5xy.ColumnSeries.new(root, {
            xAxis: xAxis,
            yAxis: yAxis,
            valueYField: "value",
            categoryXField: "category",
            adjustBulletPosition: false,
            tooltip: am5.Tooltip.new(root, {
                labelText: "{valueY}"
            })
        }));
        series.columns.template.setAll({
            width: 0.5
        });

        series.bullets.push(function() {
            return am5.Bullet.new(root, {
                locationY: 1,
                sprite: am5.Circle.new(root, {
                    radius: 5,
                    fill: series.get("fill")
                })
            })
        })


        // Set data
        var data = [];
        var value = 120;

        var names = ["Raina",
            "Demarcus",
            "Carlo",
            "Jacinda",
            "Richie",
            "Antony",
            "Amada",
            "Idalia",
            "Janella",
            "Marla",
            "Curtis",
            "Shellie",
            "Meggan",
            "Nathanael",
            "Jannette",
            "Tyrell",
            "Sheena",
            "Maranda",
            "Briana",
            "Rosa",
            "Rosanne",
            "Herman",
            "Wayne",
            "Shamika",
            "Suk",
            "Clair",
            "Olivia",
            "Hans"
        ];

        for (var i = 0; i < names.length; i++) {
            value += Math.round((Math.random() < 0.5 ? 1 : -1) * Math.random() * 5);
            data.push({
                category: names[i],
                value: value
            });
        }

        xAxis.data.setAll(data);
        series.data.setAll(data);


        // Make stuff animate on load
        // https://www.amcharts.com/docs/v5/concepts/animations/
        series.appear(1000);
        chart.appear(1000, 100);

    }); // end am5.ready()
</script>