@include('layouts.app')

<div class="home" id="home"></div>

<div id="data-table_processing" class="dataTables_processing panel panel-default" style="display: none;">
    {{ trans('lang.processing') }}
</div>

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

        await globalSettingsRef.get().then(async function (globalSettingsSnapshots) {
            var globalSettingsData = globalSettingsSnapshots.data();
            var src_new = (globalSettingsData && globalSettingsData.appLogo)
                ? globalSettingsData.appLogo
                : '/img/default-logo.png';
            $('#logo_web').html('<img alt="#" class="logo_web img-fluid" src="' + src_new + '">' );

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

    // ✅ Safe version for the locate-me button
    function safeGetCurrentLocation() {
        waitForGoogleMaps(() => {
            console.log("📍 Google Maps ready — running getCurrentLocation()");
            if (typeof getCurrentLocation === "function") {
                getCurrentLocation();
            } else {
                console.warn("⚠️ getCurrentLocation() is not defined.");
            }
        });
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
