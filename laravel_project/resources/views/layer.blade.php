@include('layouts.app')

<div class="home" id="home"></div>

<div id="data-table_processing" class="dataTables_processing panel panel-default" style="display: none;">
    {{ trans('lang.processing') }}
</div>

<style>
    /* Orange button styling for Set Location button */
    .btn-continue {
        background-color: #ff6b35 !important;
        background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%) !important;
        border: none !important;
        color: white !important;
        font-weight: 600 !important;
        padding: 12px 30px !important;
        border-radius: 8px !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3) !important;
    }

    .btn-continue:hover {
        background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4) !important;
    }

    .btn-continue:active {
        transform: translateY(0) !important;
    }

    /* Location group container - make input and button inline */
    .location-group,
    .input-group,
    .search-location-inner,
    div:has(> #user_locationnew) {
        display: flex !important;
        align-items: stretch !important;
        gap: 0px !important;
        flex-wrap: nowrap !important;
        width: 100% !important;
        max-width: 100% !important;
        flex-direction: row !important;
    }

    /* Make input take remaining space */
    .location-group input,
    .location-group #user_locationnew,
    #user_locationnew,
    input[placeholder*="location"],
    input[placeholder*="ubicación"] {
        flex: 1 !important;
        min-width: 0 !important;
        max-width: calc(100% - 110px) !important;
        height: 40px !important;
        padding: 8px 12px !important;
        padding-right: 12px !important;
        border: 1px solid #ddd !important;
        border-right: none !important;
        border-radius: 8px 0 0 8px !important;
        font-size: 14px !important;
        outline: none !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        position: relative !important;
        z-index: 0 !important;
    }

    .location-group input:focus,
    .location-group #user_locationnew:focus,
    #user_locationnew:focus {
        border-color: #ff6b35 !important;
        box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1) !important;
    }

    /* Location button styling */
    .location-group .locate-me,
    .locate-me,
    a.locate-me,
    button.locate-me,
    [onclick*="getCurrentLocation"] {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #ff6b35 !important;
        background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%) !important;
        border: 1px solid #ff6b35 !important;
        color: white !important;
        font-weight: 600 !important;
        padding: 8px 16px !important;
        border-radius: 0 8px 8px 0 !important;
        transition: all 0.3s ease !important;
        cursor: pointer !important;
        text-decoration: none !important;
        font-size: 14px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        flex-grow: 0 !important;
        margin: 0 !important;
        margin-left: 0 !important;
        height: 40px !important;
        min-width: 110px !important;
        max-width: 140px !important;
        width: auto !important;
        position: relative !important;
        z-index: 1 !important;
        left: 0 !important;
        right: auto !important;
        top: auto !important;
        bottom: auto !important;
        box-sizing: border-box !important;
    }

    .location-group .locate-me:hover,
    .locate-me:hover,
    a.locate-me:hover,
    button.locate-me:hover,
    [onclick*="getCurrentLocation"]:hover {
        background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%) !important;
        border-color: #ff8c42 !important;
    }

    .location-group .locate-me:active,
    .locate-me:active,
    a.locate-me:active,
    button.locate-me:active,
    [onclick*="getCurrentLocation"]:active {
        transform: scale(0.98) !important;
    }

    .location-group .locate-me i,
    .location-group .locate-me svg,
    .locate-me i,
    .locate-me svg {
        margin-right: 6px !important;
    }

    /* Ensure wrapper containers don't break the layout */
    .location-group>div,
    .location-group>span {
        display: contents !important;
    }

    /* Prevent button from being positioned absolutely or floating */
    .locate-me,
    a.locate-me,
    button.locate-me,
    [onclick*="getCurrentLocation"] {
        float: none !important;
        position: relative !important;
        transform: none !important;
    }

    /* Make sure parent form/div doesn't interfere */
    .search_location_form,
    .search-location-wrapper,
    form:has(.location-group) {
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Additional override to prevent any icon positioning issues */
    .pac-container {
        z-index: 9999 !important;
    }
</style>

@include('layouts.footer')

<script type="text/javascript">
    jQuery("#data-table_processing").show();

    var placeholderImageRef = database.collection('settings').doc('placeHolderImage');
    var placeholderImageSrc = '';
    placeholderImageRef.get().then(async function (placeholderImageSnapshots) {
        var placeHolderImageData = placeholderImageSnapshots.data();
        placeholderImageSrc = placeHolderImageData.image;
    });

    var globalSettingsRef = database.collection('settings').doc('globalSettings');
    var homepageTemplateRef = database.collection('settings').doc('homepageTemplate');

    homepageTemplateRef.get().then(async function (homepageTemplateSnapshots) {
        var homepageTemplateData = homepageTemplateSnapshots.data();
        $('#home').html(homepageTemplateData.homepageTemplate);

        // Translate Spanish text to English
        setTimeout(function () {
            // Change search box placeholder from "Escriba su ubicación" to "Enter your location"
            $('#user_locationnew').attr('placeholder', 'Enter your location');
            $('input[placeholder*="Escriba"]').attr('placeholder', 'Enter your location');

            // Change "Localización" to "Location" with icon
            $('.location-group .locate-me').each(function () {
                var text = $(this).text().trim();
                if (text === 'Localización' || text.includes('Localización')) {
                    $(this).html('<i class="feather-map-pin"></i> Location');
                }
            });

            // Translate Spanish/Portuguese text to English
            $('*').contents().filter(function () {
                return this.nodeType === 3;
            }).each(function () {
                var text = this.nodeValue.trim();
                if (text === 'Entregas Rápidas') {
                    this.nodeValue = this.nodeValue.replace('Entregas Rápidas', 'Fast Deliveries');
                } else if (text === 'Pide Online') {
                    this.nodeValue = this.nodeValue.replace('Pide Online', 'Order Online');
                } else if (text === 'Siga seu pedido') {
                    this.nodeValue = this.nodeValue.replace('Siga seu pedido', 'Track Your Order');
                }
            });

            // Also check for headings and paragraphs
            $('h1, h2, h3, h4, h5, h6, p, span, div').each(function () {
                var text = $(this).text().trim();
                if (text === 'Entregas Rápidas') {
                    $(this).text('Fast Deliveries');
                } else if (text === 'Pide Online') {
                    $(this).text('Order Online');
                } else if (text === 'Siga seu pedido') {
                    $(this).text('Track Your Order');
                }
            });

            // Ensure the parent container uses flexbox layout
            var $input = $('#user_locationnew');
            var $locateBtn = $('.locate-me').first();

            if ($input.length && $locateBtn.length) {
                // Find common parent and ensure it's flexbox
                var $parent = $input.parent();

                // Force absolute positioning removal from button
                $locateBtn.css({
                    'position': 'relative',
                    'float': 'none',
                    'left': '0',
                    'right': 'auto',
                    'top': 'auto',
                    'bottom': 'auto',
                    'transform': 'none'
                });

                // Ensure parent is flexbox
                $parent.css({
                    'display': 'flex',
                    'flex-direction': 'row',
                    'align-items': 'stretch',
                    'gap': '0',
                    'width': '100%',
                    'flex-wrap': 'nowrap'
                });

                // Ensure input doesn't have padding that would allow overlap
                $input.css({
                    'padding-right': '12px',
                    'box-sizing': 'border-box'
                });

                // Add a class to identify the container
                $parent.addClass('location-group');
            }

            // Change button text to "Continue"
            $('.btn-continue').text('Continue');
        }, 200);

        await globalSettingsRef.get().then(async function (globalSettingsSnapshots) {
            var globalSettingsData = globalSettingsSnapshots.data();
            var src_new = (globalSettingsData && globalSettingsData.appLogo)
                ? globalSettingsData.appLogo
                : '/img/default-logo.png';
            $('#logo_web').html('<img alt="#" class="logo_web img-fluid" src="' + src_new + '">');

            if (globalSettingsData && globalSettingsData.appLogo) {
                $("#logo_web").attr('src', globalSettingsData.appLogo);
                $("#footer_logo_web").attr('src', globalSettingsData.appLogo);
            } else {
                console.warn('globalSettingsData.appLogo is missing, using default logo.');
                $("#logo_web").attr('src', '/img/default-logo.png');
                $("#footer_logo_web").attr('src', '/img/default-logo.png');
            }

            // ✅ Use safe version of getCurrentLocation to prevent "google is not defined"
            $('.location-group .locate-me').attr("onclick", "safeGetCurrentLocation()");

            // Patch: website_color check
            if (globalSettingsData && globalSettingsData.website_color) {
                setCookie('section_color', globalSettingsData.website_color, 365);
            } else {
                console.warn('globalSettingsData or website_color is missing.');
            }

            if (globalSettingsData && globalSettingsData.applicationName) {
                setCookie('application_name', globalSettingsData.applicationName, 365);
            }

            if (globalSettingsData && globalSettingsData.meta_title) {
                setCookie('meta_title', globalSettingsData.meta_title, 365);
                document.title = globalSettingsData.meta_title;
            }

            if (globalSettingsData && globalSettingsData.favicon) {
                setCookie('favicon', globalSettingsData.favicon, 365);
            }
        });

        jQuery("#data-table_processing").hide();
    });

    $(document).ready(function () {
        $(document).on("click", ".btn-continue", function (e) {
            var element = $('.cat-slider .cat-item.section-selected');
            var section_id = element.attr('data-id');

            if ($('#user_locationnew').val() == '') {
                alert('Please select your address');
                return false;
            }

            window.location.href = "<?php echo url('/'); ?>";
        });
    });

    // ✅ Waits for Google Maps API to load before executing a callback
    function waitForGoogleMaps(callback) {
        if (window.google && window.google.maps) {
            console.log("✅ Google Maps API detected, starting initialization...");
            callback();
        } else {
            console.log("⏳ Waiting for Google Maps API...");
            setTimeout(() => waitForGoogleMaps(callback), 300);
        }
    }

    // ✅ Safe version for the locate-me button with confirmation dialog
    function safeGetCurrentLocation() {
        // Show confirmation dialog
        if (confirm("📍 Location Permission Required\n\nWe need your permission to access your current location. This will help us provide accurate delivery services to your area.\n\nDo you want to allow location access?")) {
            waitForGoogleMaps(() => {
                console.log("📍 Google Maps ready — running getCurrentLocation()");
                if (typeof getCurrentLocation === "function") {
                    getCurrentLocation();
                } else {
                    console.warn("⚠️ getCurrentLocation() is not defined. Creating fallback.");
                    fallbackGetLocation();
                }
            });
        } else {
            console.log("❌ User denied location permission");
            alert("Location access denied. You can manually enter your address in the search box.");
        }
    }

    // ✅ Main getCurrentLocation function with full error handling and reverse geocoding
    function getCurrentLocation() {
        // Check if geolocation is supported
        if (!navigator.geolocation) {
            alert("❌ Geolocation Error\n\nYour browser doesn't support location services. Please enter your address manually.");
            console.error("Geolocation is not supported by this browser.");
            return;
        }

        // Show loading state
        var $input = $('#user_locationnew');
        var originalPlaceholder = $input.attr('placeholder');
        $input.attr('placeholder', '🔄 Getting your location...').prop('disabled', true);

        // Geolocation options for better accuracy
        var options = {
            enableHighAccuracy: true,
            timeout: 10000, // 10 seconds
            maximumAge: 0 // Don't use cached position
        };

        // Get current position
        navigator.geolocation.getCurrentPosition(
            // Success callback
            function(position) {
                console.log("✅ Location obtained:", position.coords);
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;

                // Reverse geocode to get address
                if (window.google && window.google.maps) {
                    var geocoder = new google.maps.Geocoder();
                    var latlng = new google.maps.LatLng(lat, lng);

                    geocoder.geocode({ 'latLng': latlng }, function(results, status) {
                        if (status === google.maps.GeocoderStatus.OK) {
                            if (results && results[0]) {
                                var address = results[0].formatted_address;
                                console.log("✅ Address found:", address);

                                // Update the input field
                                $input.val(address).attr('placeholder', originalPlaceholder).prop('disabled', false);

                                // Save location data
                                saveLocationData(address, lat, lng, results[0]);

                                // Show success message
                                console.log("✅ Location set successfully!");
                            } else {
                                handleGeocodeError("No address found for your location.");
                            }
                        } else {
                            handleGeocodeError("Geocoding failed: " + status);
                        }
                    });
                } else {
                    // If Google Maps is not available, just save coordinates
                    var address = "Lat: " + lat.toFixed(6) + ", Lng: " + lng.toFixed(6);
                    $input.val(address).attr('placeholder', originalPlaceholder).prop('disabled', false);
                    saveLocationData(address, lat, lng, null);
                }
            },
            // Error callback
            function(error) {
                $input.attr('placeholder', originalPlaceholder).prop('disabled', false);
                
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        alert("❌ Location Permission Denied\n\nYou have blocked location access. To use this feature:\n\n1. Click the location icon in your browser's address bar\n2. Allow location access for this site\n3. Refresh the page and try again\n\nOr you can manually enter your address.");
                        console.error("User denied the request for Geolocation.");
                        break;
                    
                    case error.POSITION_UNAVAILABLE:
                        alert("⚠️ Location Unavailable\n\nWe couldn't determine your location. This might be because:\n\n• GPS signal is weak\n• Location services are disabled\n• Network connection issues\n\nPlease try again or enter your address manually.");
                        console.error("Location information is unavailable.");
                        break;
                    
                    case error.TIMEOUT:
                        alert("⏱️ Location Timeout\n\nThe request to get your location took too long. This might be due to:\n\n• Poor GPS signal\n• Slow network connection\n\nPlease try again or enter your address manually.");
                        console.error("The request to get user location timed out.");
                        break;
                    
                    default:
                        alert("❌ Location Error\n\nAn unknown error occurred while getting your location.\n\nPlease try again or enter your address manually.");
                        console.error("An unknown error occurred:", error);
                        break;
                }
            },
            options
        );
    }

    // ✅ Helper function to save location data to cookies
    function saveLocationData(address, lat, lng, placeDetails) {
        // Save basic location data
        setCookie('address_name', address, 365);
        setCookie('address_lat', lat, 365);
        setCookie('address_lng', lng, 365);

        // Parse additional details if available
        if (placeDetails && placeDetails.address_components) {
            var address_name1 = '';
            var address_name2 = '';
            var address_zip = '';
            var address_city = '';
            var address_state = '';
            var address_country = '';

            $.each(placeDetails.address_components, function(i, component) {
                var types = component.types;
                
                if (types.includes("street_number")) {
                    address_name1 = component.long_name;
                } else if (types.includes("route")) {
                    address_name2 = component.long_name;
                } else if (types.includes("postal_code")) {
                    address_zip = component.long_name;
                } else if (types.includes("locality")) {
                    address_city = component.long_name;
                } else if (types.includes("administrative_area_level_1")) {
                    address_state = component.long_name;
                } else if (types.includes("country")) {
                    address_country = component.long_name;
                }
            });

            // Save detailed address components
            setCookie('address_name1', address_name1, 365);
            setCookie('address_name2', address_name2, 365);
            setCookie('address_zip', address_zip, 365);
            setCookie('address_city', address_city, 365);
            setCookie('address_state', address_state, 365);
            setCookie('address_country', address_country, 365);

            console.log("✅ Location data saved:", {
                address: address,
                lat: lat,
                lng: lng,
                city: address_city,
                state: address_state,
                country: address_country
            });
        } else {
            console.log("✅ Basic location data saved:", { address, lat, lng });
        }
    }

    // ✅ Helper function to handle geocoding errors
    function handleGeocodeError(message) {
        var $input = $('#user_locationnew');
        $input.attr('placeholder', 'Enter your location').prop('disabled', false);
        alert("⚠️ Address Lookup Failed\n\n" + message + "\n\nPlease enter your address manually.");
        console.error("Geocoding error:", message);
    }

    // ✅ Fallback function for browsers or situations where getCurrentLocation fails
    function fallbackGetLocation() {
        alert("⚠️ Location Service Unavailable\n\nThe location service is temporarily unavailable. Please enter your address manually in the search box.");
        console.warn("Fallback: getCurrentLocation is not available.");
        
        // Focus on the input field
        $('#user_locationnew').focus();
    }

    // ✅ Automatically initialize the autocomplete when Maps is ready
    waitForGoogleMaps(() => {
        if (typeof initialize === "function") {
            initialize();
        } else {
            console.warn("⚠️ initialize() not found or not ready yet.");
        }
    });

    // ✅ Your original initialize() logic (unchanged)
    function initialize() {
        if (typeof address_name !== 'undefined' && address_name != '' && address_name != null) {
            var input = document.getElementById('user_locationnew');
            if (input) {
                input.value = address_name;
            } else {
                console.warn('Location input not found when trying to set value.');
            }
        }

        var input = document.getElementById('user_locationnew');
        if (input && input.tagName === 'INPUT') {
            console.log("🚀 Setting up Google Places Autocomplete...");
            autocomplete = new google.maps.places.Autocomplete(input);

            google.maps.event.addListener(autocomplete, 'place_changed', function () {
                var place = autocomplete.getPlace();
                address_name = place.name;
                address_lat = place.geometry.location.lat();
                address_lng = place.geometry.location.lng();

                $.each(place.address_components, function (i, address_component) {
                    address_name1 = '';
                    if (address_component.types[0] == "premise") {
                        if (address_name1 == '') {
                            address_name1 = address_component.long_name;
                        } else {
                            address_name2 = address_component.long_name;
                        }
                    } else if (address_component.types[0] == "postal_code") {
                        address_zip = address_component.long_name;
                    } else if (address_component.types[0] == "locality") {
                        address_city = address_component.long_name;
                    } else if (address_component.types[0] == "administrative_area_level_1") {
                        var address_state = address_component.long_name;
                    } else if (address_component.types[0] == "country") {
                        var address_country = address_component.long_name;
                    }
                });

                setCookie('address_name1', address_name1, 365);
                setCookie('address_name2', address_name2, 365);
                setCookie('address_name', address_name, 365);
                setCookie('address_lat', address_lat, 365);
                setCookie('address_lng', address_lng, 365);
                setCookie('address_zip', address_zip, 365);
                setCookie('address_city', address_city, 365);
                setCookie('address_state', address_state, 365);
                setCookie('address_country', address_country, 365);

                var overlay = document.getElementById('set-address-overlay');
                if (overlay) overlay.style.display = 'none';
            });
        } else {
            console.warn('Location input not found or not an input element.');
        }
    }

    // ✅ Load Google Maps dynamically
    (function loadGoogleMaps() {
        if (typeof window.google === "object" && typeof window.google.maps === "object") {
            console.log("✅ Google Maps script already loaded.");
            return;
        }

        console.log("🌍 Loading Google Maps script...");
        var script = document.createElement("script");
        script.src = "https://maps.googleapis.com/maps/api/js?key=AIzaSyBXNXXV60p-VYnIMD0mevMk8HeW9kSJnPs&libraries=places";
        script.async = true;
        script.defer = true;
        script.onload = function () {
            console.log("✅ Google Maps script loaded successfully!");
        };
        script.onerror = function () {
            console.error("❌ Failed to load Google Maps script.");
        };
        document.head.appendChild(script);
    })();
</script>