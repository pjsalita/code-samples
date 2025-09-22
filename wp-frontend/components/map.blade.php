@php
$general_gmap_api_key = carbon_get_theme_option('general_gmap_api_key');
@endphp

<div id="map" {{ $attributes->merge(['class' => '']) }}>
</div>

@push('scripts')
    @if (!empty($latitude) && !empty($longitude))
        <script type='text/javascript' src='https://maps.googleapis.com/maps/api/js?key={{ $general_gmap_api_key }}'></script>
        <script>
            //google map
            function initializeMap() {
                var address = "{{ $address }}";
                var latitude = {{ $latitude }};
                var longitude = {{ $longitude }};

                var myCenter = new google.maps.LatLng(latitude, longitude);
                // Create an array of styles.
                var styles = [{
                        "featureType": "administrative",
                        "elementType": "labels.text.fill",
                        "stylers": [{
                            "color": "#444444"
                        }]
                    },
                    {
                        "featureType": "landscape",
                        "elementType": "all",
                        "stylers": [{
                            "color": "#f2f2f2"
                        }]
                    },
                    {
                        "featureType": "poi",
                        "elementType": "all",
                        "stylers": [{
                            "visibility": "off"
                        }]
                    },
                    {
                        "featureType": "poi",
                        "elementType": "labels.text",
                        "stylers": [{
                            "visibility": "off"
                        }]
                    },
                    {
                        "featureType": "road",
                        "elementType": "all",
                        "stylers": [{
                                "saturation": -100
                            },
                            {
                                "lightness": 45
                            }
                        ]
                    },
                    {
                        "featureType": "road.highway",
                        "elementType": "all",
                        "stylers": [{
                            "visibility": "simplified"
                        }]
                    },
                    {
                        "featureType": "road.arterial",
                        "elementType": "labels.icon",
                        "stylers": [{
                            "visibility": "off"
                        }]
                    },
                    {
                        "featureType": "transit",
                        "elementType": "all",
                        "stylers": [{
                            "visibility": "off"
                        }]
                    },
                    {
                        "featureType": "water",
                        "elementType": "all",
                        "stylers": [{
                                "color": "#dbdbdb"
                            },
                            {
                                "visibility": "on"
                            }
                        ]
                    }
                ];
                var styledMap = new google.maps.StyledMapType(styles, {
                    name: 'Styled Map'
                });
                var mapOptions = {
                    zoom: 13,
                    center: myCenter,
                    draggable: true,
                    scrollwheel: false,
                    disableDefaultUI: true,
                    mapTypeControlOptions: {
                        mapTypeIds: [google.maps.MapTypeId.ROADMAP, 'map_style']
                    }
                };
                //http://stackoverflow.com/questions/12093327/how-to-align-the-icon-of-a-marker-in-google-map
                // var markerImage = new google.maps.MarkerImage('@asset('images/pin.png')',
                //     new google.maps.Size(70, 69),
                //     new google.maps.Point(0, 0),
                //     new google.maps.Point(35, 35));
                var map = new google.maps.Map(document.getElementById('map'),
                    mapOptions);
                var marker = new google.maps.Marker({
                    position: myCenter,
                    map: map,
                    // icon: markerImage
                });
                map.mapTypes.set('map_style', styledMap);
                map.setMapTypeId('map_style');
                google.maps.event.addListener(marker, 'click', function() {
                    infowindow.open(map, marker);
                    // window.open(`https://www.google.com/maps/?q=${latitude},${longitude}`);
                });

                var contentString = `<div class="max-w-[170px]">
                    <a class="relative block pl-[15px]" href="https://www.google.com/maps/?q=${latitude},${longitude}" target="_blank">
                      <i class="fas fa-location-dot absolute left-0"></i> ${address}
                    </a>
                  </div>`;

                var infowindow = new google.maps.InfoWindow({
                    content: contentString
                });

                google.maps.event.addListenerOnce(map, 'tilesloaded', function() {
                    infowindow.open(map, marker);
                });
            }

            google.maps.event.addDomListener(window, 'load', initializeMap());
        </script>
    @endif
@endpush
