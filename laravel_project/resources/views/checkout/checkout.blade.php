@include('layouts.app')


@include('layouts.header')

@php
    $cityToCountry = file_get_contents(asset('tz-cities-to-countries.json'));
    $cityToCountry = json_decode($cityToCountry, true);
    $countriesJs = array();
    foreach ($cityToCountry as $key => $value) {
        $countriesJs[$key] = $value;
    }
@endphp


<div class="siddhi-checkout">

    <!-- <div class="d-none">

    <div class="bg-primary border-bottom p-3 d-flex align-items-center">

    <a class="toggle togglew toggle-2" href="#"><span></span></a>

    <h4 class="font-weight-bold m-0 text-white">{{trans('lang.checkout')}}</h4>

    </div>

    </div> -->


    <div class="container position-relative">

        <div class="py-5 row">

            <div class="col-md-8 mb-3 checkout-left">

                <div class="checkout-left-inner">

                    <?php if (session('takeawayOption') == "true") { ?>
                    <div class="siddhi-cart-item mb-4 rounded shadow-sm bg-white checkout-left-box border"
                        style="display:none;">
                        <?php } else { ?>
                        <div class="siddhi-cart-item mb-4 rounded shadow-sm bg-white checkout-left-box border">
                            <?php } ?>

                            <div class="siddhi-cart-item-profile p-3">

                                <div class="d-flex flex-column">

                                    <div class="chec-out-header d-flex mb-3">
                                        <div class="chec-out-title">
                                            <h6 class="mb-0 font-weight-bold pb-1">{{trans('lang.delivery_address')}}
                                            </h6>
                                            <span>{{trans(('lang.save_address_location'))}}</span>
                                        </div>
                                        <a href="{{route('delivery-address.index')}}"
                                            class="ml-auto font-weight-bold">{{trans('lang.change')}}</a>
                                    </div>
                                    <div class="row">

                                        <div class="custom-control col-lg-12 mb-3 position-relative" id="address_box"
                                            style="display: none;">

                                            <div class="addres-innerbox">

                                                <div class="p-3 w-100">

                                                    <div class="d-flex align-items-center mb-2">

                                                        <h6 class="mb-0 pb-1">{{trans('lang.address')}}</h6>

                                                        <!-- <p class="mb-0 badge badge-success ml-auto"><i class="icofont-check-circled"></i> Default</p> -->

                                                    </div>

                                                    <p class="text-dark m-0" id="line_1"></p>

                                                    <p class="text-dark m-0" id="line_2">{{trans('lang.rewood_city')}}
                                                    </p>
                                                    <input type="text" id="addressId" hidden>

                                                </div>


                                            </div>


                                        </div>

                                    </div>

                                    <a id="add_address" class="btn btn-primary" href="#" data-toggle="modal"
                                        data-target="#locationModalAddress" style="display: none;">
                                        {{trans('lang.add_new_address')}} </a>

                                </div>

                            </div>

                        </div>

                        <div class="accordion mb-3 rounded shadow-sm bg-white checkout-left-box border"
                            id="accordionExample">


                            <!-- Card -->

                            <!-- <div class="siddhi-card bg-white border-bottom overflow-hidden">

                        <div class="siddhi-card-header" id="headingOne">

                        <h2 class="mb-0">

                        <button class="d-flex p-3 align-items-center btn btn-link w-100" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">


                        <i class="feather-credit-card mr-3"></i> Credit/Debit Card

                        <i class="feather-chevron-down ml-auto"></i>

                        </button>

                        </h2>

                        </div>

                        <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">

                        <div class="siddhi-card-body border-top p-3">

                        <h6 class="m-0">Add new card</h6>

                        <p class="small">WE ACCEPT <span class="siddhi-card ml-2 font-weight-bold">( Master Card / Visa Card / Rupay )</span></p>

                        <form>

                        <div class="form-row">

                        <div class="col-md-12 form-group">

                        <label class="form-label font-weight-bold small">{{trans('lang.card_number')}}</label>

                        <div class="input-group">

                        <input placeholder="Card number" type="number" class="form-control">

                        <div class="input-group-append"><button type="button" class="btn btn-outline-secondary"><i class="feather-credit-card"></i></button></div>

                        </div>

                        </div>

                        <div class="col-md-8 form-group"><label class="form-label font-weight-bold small">Valid through(MM/YY)</label><input placeholder="Enter Valid through(MM/YY)" type="number" class="form-control"></div>

                         <div class="col-md-4 form-group"><label class="form-label font-weight-bold small">CVV</label><input placeholder="Enter CVV Number" type="number" class="form-control"></div>

                        <div class="col-md-12 form-group"><label class="form-label font-weight-bold small">Name on card</label><input placeholder="Enter Card number" type="text" class="form-control"></div>

                        <div class="col-md-12 form-group mb-0">

                        <div class="custom-control custom-checkbox"><input type="checkbox" id="custom-checkbox1" class="custom-control-input"><label title="" type="checkbox" for="custom-checkbox1" class="custom-control-label small pt-1">Securely save this card for a faster checkout next time.</label></div>

                        </div>

                        </div>

                        </form>

                        </div>

                        </div>

                        </div> -->

                            <!-- End Card -->


                            <!-- Net Banking -->

                            <div class="siddhi-card border-bottom overflow-hidden">

                                <div class="siddhi-card-header" id="headingTwo">

                                    <h2 class="mb-0">

                                        <button class="d-flex p-3 align-items-center btn btn-link w-100" type="button"
                                            data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">

                                            <i class="feather-globe mr-3"></i>{{trans('lang.net_banking')}}

                                            <i class="feather-chevron-down ml-auto"></i>

                                        </button>

                                    </h2>

                                </div>

                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                    data-parent="#accordionExample">

                                    <div class="siddhi-card-body border-top p-3">

                                        <form>

                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">

                                                <label class="btn btn-outline-secondary active">

                                                    <input type="radio" name="options" id="option1" checked>
                                                    {{trans('lang.hdfc')}}

                                                </label>

                                                <label class="btn btn-outline-secondary">

                                                    <input type="radio" name="options" id="option2">
                                                    {{trans('lang.icici')}}

                                                </label>

                                                <label class="btn btn-outline-secondary">

                                                    <input type="radio" name="options" id="option3">
                                                    {{trans('lang.axis')}}

                                                </label>

                                            </div>

                                            <hr>

                                            <div class="form-row">

                                                <div class="col-md-12 form-group mb-0">

                                                    <label
                                                        class="form-label small font-weight-bold">{{trans('lang.select_bank')}}</label><br>

                                                    <select class="custom-select form-control">

                                                        <option>{{trans('lang.bank')}}</option>

                                                        <option>{{trans('lang.kotak')}}</option>

                                                        <option>{{trans('lang.sbi')}}</option>

                                                        <option>{{trans('lang.uco')}}</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                            <!-- END Net Banking -->


                            <div class="siddhi-card overflow-hidden checkout-payment-options">


                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="cod_box">

                                    <input type="radio" name="payment_method" id="cod" value="cod"
                                        class="custom-control-input" checked>

                                    <label class="custom-control-label"
                                        for="cod">{{trans('lang.cash_on_delivery')}}</label>

                                </div>


                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="razorpay_box">

                                    <input type="radio" name="payment_method" id="razorpay" value="razorpay"
                                        class="custom-control-input">

                                    <label class="custom-control-label"
                                        for="razorpay">{{trans('lang.razorpay')}}</label>

                                    <input type="hidden" id="isEnabled">

                                    <input type="hidden" id="isSandboxEnabled">

                                    <input type="hidden" id="razorpayKey">

                                    <input type="hidden" id="razorpaySecret">

                                </div>


                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="stripe_box">

                                    <input type="radio" name="payment_method" id="stripe" value="stripe"
                                        class="custom-control-input">

                                    <label class="custom-control-label" for="stripe">{{trans('lang.stripe')}}</label>


                                    <input type="hidden" id="isStripeSandboxEnabled">

                                    <input type="hidden" id="stripeKey">

                                    <input type="hidden" id="stripeSecret">

                                </div>


                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="paypal_box">

                                    <input type="radio" name="payment_method" id="paypal" value="paypal"
                                        class="custom-control-input">

                                    <label class="custom-control-label" for="paypal">{{trans('lang.pay_pal')}}</label>


                                    <input type="hidden" id="ispaypalSandboxEnabled">

                                    <input type="hidden" id="paypalKey">

                                    <input type="hidden" id="paypalSecret">

                                </div>

                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="payfast_box">

                                    <input type="radio" name="payment_method" id="payfast" value="payfast"
                                        class="custom-control-input">

                                    <label class="custom-control-label" for="payfast">{{trans('lang.pay_fast')}}</label>

                                    <input type="hidden" id="payfast_isEnabled">

                                    <input type="hidden" id="payfast_isSandbox">

                                    <input type="hidden" id="payfast_merchant_key">

                                    <input type="hidden" id="payfast_merchant_id">

                                    <input type="hidden" id="payfast_notify_url">

                                    <input type="hidden" id="payfast_return_url">

                                    <input type="hidden" id="payfast_cancel_url">


                                </div>

                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="paystack_box">

                                    <input type="radio" name="payment_method" id="paystack" value="paystack"
                                        class="custom-control-input">

                                    <label class="custom-control-label"
                                        for="paystack">{{trans('lang.pay_stack')}}</label>

                                    <input type="hidden" id="paystack_isEnabled">

                                    <input type="hidden" id="paystack_isSandbox">

                                    <input type="hidden" id="paystack_public_key">

                                    <input type="hidden" id="paystack_secret_key">

                                </div>

                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="flutterWave_box">

                                    <input type="radio" name="payment_method" id="flutterwave" value="flutterwave"
                                        class="custom-control-input">

                                    <label class="custom-control-label"
                                        for="flutterwave">{{trans('lang.flutter_wave')}}</label>

                                    <input type="hidden" id="flutterWave_isEnabled">

                                    <input type="hidden" id="flutterWave_isSandbox">

                                    <input type="hidden" id="flutterWave_encryption_key">

                                    <input type="hidden" id="flutterWave_public_key">

                                    <input type="hidden" id="flutterWave_secret_key">

                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="mercadopago_box">

                                    <input type="radio" name="payment_method" id="mercadopago" value="mercadopago"
                                        class="custom-control-input">

                                    <label class="custom-control-label"
                                        for="mercadopago">{{trans('lang.mercadopago')}}</label>

                                    <input type="hidden" id="mercadopago_isEnabled">

                                    <input type="hidden" id="mercadopago_isSandbox">

                                    <input type="hidden" id="mercadopago_public_key">

                                    <input type="hidden" id="mercadopago_access_token">

                                    <input type="hidden" id="title">

                                    <input type="hidden" id="quantity">

                                    <input type="hidden" id="unit_price">
                                </div>

                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;"
                                    id="wallet_box">

                                    <input type="radio" name="payment_method" disabled id="wallet" value="wallet"
                                        class="custom-control-input">

                                    <label class="custom-control-label" for="wallet">Wallet ( You have <span
                                            id="wallet_amount"></span> )</label>

                                    <input type="hidden" id="user_wallet_amount">

                                </div>


                            </div>

                        </div>

                        <div class="add-note">
                            <h3>{{trans('lang.add_note')}}</h3>
                            <textarea name="add-note" id="add-note"
                                onchange="changeNote();"><?php echo @$cart['order-note']; ?></textarea>
                        </div>


                    </div>

                </div>

                <div class="col-md-4">

                    <div class="siddhi-cart-item rounded rounded shadow-sm overflow-hidden bg-white sticky_sidebar"
                        id="cart_list">

                        @include('restaurant.cart_item')


                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@include('layouts.footer')


@include('layouts.nav')


<div class="modal fade" id="exampleModalAddress" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">{{trans('lang.delivery_address')}}</h5>

                <button type="button" id="close_button" class="close" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <div class="modal-body">

                <form class="">

                    <div class="form-row">

                        <div class="col-md-12 form-group">

                            <label class="form-label">{{trans('lang.street_1')}}</label>

                            <div class="input-group">

                                <input placeholder="Delivery Area" type="text" id="address_line1" class="form-control">

                                <div class="input-group-append">
                                    <button onclick="getCurrentLocationAddress1()" type="button"
                                        class="btn btn-outline-secondary"><i class="feather-map-pin"></i>
                                    </button>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-12 form-group"><label
                                class="form-label">{{trans('lang.landmark')}}</label><input
                                placeholder="Complete Address e.g. house number, street name, landmark" value=""
                                id="address_line2" type="text" class="form-control"></div>

                        <div class="col-md-12 form-group"><label
                                class="form-label">{{trans('lang.zip_code')}}</label><input placeholder="Zip Code"
                                id="address_zipcode" type="text" class="form-control">
                        </div>

                        <div class="col-md-12 form-group"><label class="form-label">{{trans('lang.city')}}</label><input
                                placeholder="City" id="address_city" type="text" class="form-control"></div>

                        <div class="col-md-12 form-group"><label
                                class="form-label">{{trans('lang.country')}}</label><input placeholder="Country"
                                id="address_country" type="text" class="form-control">
                        </div>
                        <input type="hidden" name="address_lat" id="address_lat">
                        <input type="hidden" name="address_lng" id="address_lng">

                </form>

            </div>

            <div class="modal-footer p-0 border-0">

                <div class="col-6 m-0 p-0">

                    <button type="button" class="btn border-top btn-lg btn-block"
                        data-dismiss="modal">{{trans('lang.close')}}</button>

                </div>

                <div class="col-6 m-0 p-0">

                    <button type="button" class="btn btn-primary btn-lg btn-block"
                        onclick="saveShippingAddress()">{{trans('lang.save_changes')}}</button>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="siddhi-menu-fotter fixed-bottom bg-white px-3 py-2 text-center d-none">

    <div class="row">

        <div class="col selected">

            <a href="home.html" class="text-danger small font-weight-bold text-decoration-none">

                <p class="h4 m-0"><i class="feather-home text-danger"></i></p>

                {{trans('lang.home')}}

            </a>

        </div>

        <div class="col">

            <a href="most_popular.html" class="text-dark small font-weight-bold text-decoration-none">

                <p class="h4 m-0"><i class="feather-map-pin"></i></p>

                {{trans('lang.trending')}}

            </a>

        </div>

        <div class="col bg-white rounded-circle mt-n4 px-3 py-2">

            <div class="bg-danger rounded-circle mt-n0 shadow">

                <a href="checkout.html" class="text-white small font-weight-bold text-decoration-none">

                    <i class="feather-shopping-cart"></i>

                </a>

            </div>

        </div>

        <div class="col">

            <a href="favorites.html" class="text-dark small font-weight-bold text-decoration-none">

                <p class="h4 m-0"><i class="feather-heart"></i></p>

                {{trans('lang.favorites')}}

            </a>

        </div>

        <div class="col">

            <a href="profile.html" class="text-dark small font-weight-bold text-decoration-none">

                <p class="h4 m-0"><i class="feather-user"></i></p>

                {{trans('lang.profile')}}

            </a>

        </div>

    </div>

</div>


<script src="https://unpkg.com/geofirestore/dist/geofirestore.js"></script>

<script type="text/javascript">
    // Cache buster: v2024-11-03-fix-firebase-timestamp

    cityToCountry = '<?php echo json_encode($countriesJs);?>';

    var currentCurrency = '';
    var currencyAtRight = false;

    var decimal_degits = 0;
    var refCurrency = database.collection('currencies').where('isActive', '==', true);

    refCurrency.get().then(async function (snapshots) {
        if (snapshots.empty) return;
        var currencyData = snapshots.docs[0].data();
        currentCurrency = currencyData.symbol;
        currencyAtRight = currencyData.symbolAtRight;
        if (currencyData.decimal_degits) {
            decimal_degits = currencyData.decimal_degits;
        }
    });

    cityToCountry = JSON.parse(cityToCountry);
    var userTimeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    userCity = userTimeZone.split('/')[1];
    userCountry = cityToCountry[userCity];

    var wallet_amount = 0;
    var fcmToken = '';
    var id_order = "<?php echo uniqid();?>";

    var userId = "<?php echo $id; ?>";

    // Set user_email from Laravel session
    var user_email = "{{ session('email') }}";

    var userDetailsRef = database.collection('users').where('email', '==', user_email);

    var uservendorDetailsRef = database.collection('users');

    var vendorDetailsRef = database.collection('vendors');

    var AdminCommission = database.collection('settings').doc('AdminCommission');

    var razorpaySettings = database.collection('settings').doc('razorpaySettings');

    var codSettings = database.collection('settings').doc('CODSettings');

    var stripeSettings = database.collection('settings').doc('stripeSettings');

    var paypalSettings = database.collection('settings').doc('paypalSettings');

    var walletSettings = database.collection('settings').doc('walletSettings');
    taxSetting = [];
    //var reftaxSetting = database.collection('settings').doc("taxSetting");

    var reftaxSetting = database.collection('tax').where('country', '==', userCountry).where('enable', '==', true);
    reftaxSetting.get().then(async function (snapshots) {
        if (snapshots.empty) return;
        snapshots.docs.forEach((val) => {
            val = val.data();
            var obj = '';
            obj = {
                'country': val.country,
                'enable': val.enable,
                'id': val.id,
                'tax': val.tax,
                'title': val.title,
                'type': val.type,
            }
            taxSetting.push(obj);

        })
    });
    var payFastSettings = database.collection('settings').doc('payFastSettings');

    var payStackSettings = database.collection('settings').doc('payStack');

    var flutterWaveSettings = database.collection('settings').doc('flutterWave');

    var MercadoPagoSettings = database.collection('settings').doc('MercadoPago');

    //shippingAddress

    /*var vendorId =  "";



    var vendorDetailsRef= database.collection('vendors').where('id',"==",vendorId);

    var vendorProductsRef = database.collection('vendor_products').where('vendorID',"==",vendorId);

    var vendorRatings = database.collection('foods_review').where('VendorId',"==",vendorId);*/

    //var geoFirestore = new GeoFirestore(firestore);


    var currentCurrency = '';
    var currencyAtRight = false;
    var refCurrency = database.collection('currencies').where('isActive', '==', true);
    var currencyData = '';
    refCurrency.get().then(async function (snapshots) {
        if (snapshots.empty) return;
        currencyData = snapshots.docs[0].data();
        currentCurrency = currencyData.symbol;
        currencyAtRight = currencyData.symbolAtRight;
        loadcurrencynew();
    });

    function loadcurrencynew() {
        if (currencyAtRight) {
            jQuery('.currency-symbol-left').hide();
            jQuery('.currency-symbol-right').show();
            jQuery('.currency-symbol-right').text(currentCurrency);
        } else {
            jQuery('.currency-symbol-left').show();
            jQuery('.currency-symbol-right').hide();
            jQuery('.currency-symbol-left').text(currentCurrency);
        }
    }

    var orderPlacedSubject = '';
    var orderPlacedMsg = '';
    var scheduleOrderPlacedSubject = '';
    var scheduleOrderPlacedMsg = '';

    // Fetch dynamic notifications asynchronously (non-blocking)
    console.log('Fetching dynamic notifications...');
    if (typeof database !== 'undefined' && database) {
        database.collection('dynamic_notification').get().then(async function (snapshot) {
            console.log('Dynamic notification snapshot received:', snapshot);
            if (!snapshot.empty) {
                console.log('Processing dynamic notifications...');
                snapshot.docs.forEach(async (listval) => {
                    console.log('Processing notification document:', listval);
                    try {
                        var val = listval.data();
                        console.log('Notification data:', val);
                        if (val && val.type == "order_placed") {
                            orderPlacedSubject = val.subject || '';
                            orderPlacedMsg = val.message || '';
                            console.log('Order placed notification set:', { subject: orderPlacedSubject, message: orderPlacedMsg });

                        } else if (val && val.type == "schedule_order") {
                            scheduleOrderPlacedSubject = val.subject || '';
                            scheduleOrderPlacedMsg = val.message || '';
                            console.log('Schedule order notification set:', { subject: scheduleOrderPlacedSubject, message: scheduleOrderPlacedMsg });
                        }
                    } catch (err) {
                        console.error('Error processing notification document:', err);
                    }

                })
            } else {
                console.log('No dynamic notifications found');
            }
        }).catch(function (error) {
            console.error('Error fetching dynamic notifications:', error);
        });
    } else {
        console.warn('Database not yet initialized, skipping notification fetch');
    }
    $(document).ready(function () {

        var today = new Date().toISOString().slice(0, 16);

        if (document.getElementsByName("scheduleTime").length > 0) {
            document.getElementsByName("scheduleTime")[0].min = today;
        }


        getUserDetails();


        $(document).on("click", '.remove_item', function (event) {

            var id = $(this).attr('data-id');

            var restaurant_id = $(this).attr('data-vendor-id');

            $.ajax({

                type: 'POST',

                url: "<?php echo route('remove-from-cart'); ?>",

                data: { _token: '<?php echo csrf_token() ?>', restaurant_id: restaurant_id, id: id, is_checkout: 1 },

                success: function (data) {

                    data = JSON.parse(data);

                    $('#cart_list').html(data.html);
                    loadcurrencynew();
                    // Update cart badge
                    if (typeof updateCartBadge === 'function') {
                        updateCartBadge();
                    }

                }

            });


        });


        $(document).on("click", '.count-number-input-cart', function (event) {

            var id = $(this).attr('data-id');

            var restaurant_id = $(this).attr('data-vendor-id');
            var quantity = $('.count_number_' + id).val();
            var stock_quantity = $(this).attr('data-vqty');
            if (stock_quantity != "" && stock_quantity != undefined && stock_quantity != -1) {
                if (parseInt(quantity) > parseInt(stock_quantity)) {
                    alert('{{trans("lang.invalid_stock_qty")}}');
                    $('.count_number_' + id).val(quantity - 1);
                    return false;
                }
            } else {

                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('change-quantity-cart'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        restaurant_id: restaurant_id,
                        id: id,
                        quantity: quantity,
                        is_checkout: 1
                    },

                    success: function (data) {

                        data = JSON.parse(data);

                        $('#cart_list').html(data.html);
                        loadcurrencynew();
                        // Update cart badge
                        if (typeof updateCartBadge === 'function') {
                            updateCartBadge();
                        }

                    }

                });
            }

        });


        $(document).on("click", '#apply-coupon-code', function (event) {

            var coupon_code = $("#coupon_code").val();


            var restaurant_id = $(this).attr('data-vendor-id');

            var couponCodeRef = database.collection('coupons').where('code', "==", coupon_code).where('isEnabled', '==', true).where('expiresAt', '>=', new Date());

            couponCodeRef.get().then(async function (couponSnapshots) {
                if (couponSnapshots.empty) {
                    alert("Coupon code is not valid.");
                    $("#coupon_code").val('');
                    return;
                }

                var coupondata = couponSnapshots.docs[0].data();

                if (coupondata.resturant_id != undefined && coupondata.resturant_id != '') {

                    if (coupondata.resturant_id == restaurant_id) {

                        discount = coupondata.discount;

                        discountType = coupondata.discountType;

                        $.ajax({

                            type: 'POST',

                            url: "<?php echo route('apply-coupon'); ?>",

                            data: {
                                _token: '<?php echo csrf_token() ?>',
                                coupon_code: coupon_code,
                                discount: discount,
                                discountType: discountType,
                                is_checkout: 1,
                                coupon_id: coupondata.id
                            },

                            success: function (data) {

                                data = JSON.parse(data);

                                $('#cart_list').html(data.html);
                                loadcurrencynew();

                            }

                        });


                    } else {

                        alert("Coupon code is not valid.");

                        $("#coupon_code").val('');

                    }

                } else {

                    alert("Coupon code is not valid.");

                    $("#coupon_code").val('');

                }
            });


        });


    });


    async function getUserDetails() {


        AdminCommission.get().then(async function (AdminCommissionSnapshots) {
            if (!AdminCommissionSnapshots.exists) return;
            AdminCommissionRes = AdminCommissionSnapshots.data();

            if (AdminCommissionRes.isEnabled) {
                AdminCommission = AdminCommissionRes.fix_commission;
                commissionType = AdminCommissionRes.commissionType;
                $("#adminCommission").val(AdminCommission);
                $("#adminCommissionType").val(commissionType);

            } else {

                $("#adminCommission").val(0);
                $("#adminCommissionType").val('Fix Price');

            }

        });


        codSettings.get().then(async function (codSettingsSnapshots) {
            if (!codSettingsSnapshots.exists) return;
            codSettings = codSettingsSnapshots.data();
            if (codSettings.isEnabled) {
                $("#cod_box").show();
            } else {
                $("#cod_box").remove();
            }

        });


        razorpaySettings.get().then(async function (razorpaySettingsSnapshots) {
            if (!razorpaySettingsSnapshots.exists) return;
            var razorpaySetting = razorpaySettingsSnapshots.data();
            if (!razorpaySetting) {
                // Hide Razorpay option if settings are missing
                $("#razorpay_box").hide();
                // Do not show error or log
                return;
            }
            if (razorpaySetting.isEnabled) {

                var isEnabled = razorpaySetting.isEnabled;

                $("#isEnabled").val(isEnabled);

                var isSandboxEnabled = razorpaySetting.isSandboxEnabled;

                $("#isSandboxEnabled").val(isSandboxEnabled);

                var razorpayKey = razorpaySetting.razorpayKey;

                $("#razorpayKey").val(razorpayKey);

                var razorpaySecret = razorpaySetting.razorpaySecret;

                $("#razorpaySecret").val(razorpaySecret);

                $("#razorpay_box").show();


            }

        });


        stripeSettings.get().then(async function (stripeSettingsSnapshots) {
            if (!stripeSettingsSnapshots.exists) return;
            var stripeSetting = stripeSettingsSnapshots.data();
            if (!stripeSetting) {
                console.warn('Stripe settings missing or invalid:', stripeSettingsSnapshots);
                showCheckoutLog('Stripe payment settings are missing. Please contact support.');
                return;
            }
            if (stripeSetting.isEnabled) {

                var isEnabled = stripeSetting.isEnabled;

                var isSandboxEnabled = stripeSetting.isSandboxEnabled;

                $("#isStripeSandboxEnabled").val(isSandboxEnabled);

                var stripeKey = stripeSetting.stripeKey;

                $("#stripeKey").val(stripeKey);

                var stripeSecret = stripeSetting.stripeSecret;

                $("#stripeSecret").val(stripeSecret);

                $("#stripe_box").show();


            }

        });


        // PayPal settings
        paypalSettings.get().then(async function (paypalSettingsSnapshots) {
            if (!paypalSettingsSnapshots.exists) return;
            var paypalSetting = paypalSettingsSnapshots.data();
            if (!paypalSetting) {
                // Hide PayPal option if settings are missing
                $("#paypal_box").hide();
                // Do not show error or log
                return;
            }
            if (paypalSetting.isEnabled) {

                var isEnabled = paypalSetting.isEnabled;

                var isLive = paypalSetting.isLive;

                if (isLive) {

                    $("#ispaypalSandboxEnabled").val(false);

                } else {

                    $("#ispaypalSandboxEnabled").val(true);

                }

                var paypalAppId = paypalSetting.paypalAppId;

                $("#paypalKey").val(paypalAppId);

                var paypalSecret = paypalSetting.paypalSecret;

                $("#paypalSecret").val(paypalSecret);

                $("#paypal_box").show();


            }

        });


        walletSettings.get().then(async function (walletSettingsSnapshots) {
            if (!walletSettingsSnapshots.exists) return;
            var walletSetting = walletSettingsSnapshots.data();
            if (!walletSetting) {
                console.warn('Wallet settings missing or invalid:', walletSettingsSnapshots);
                showCheckoutLog('Wallet payment settings are missing. Please contact support.');
                return;
            }
            if (walletSetting.isEnabled) {

                var isEnabled = walletSetting.isEnabled;

                if (isEnabled) {
                    $("#walletenabled").val(true);
                } else {
                    $("#walletenabled").val(false);
                }
                $("#wallet_box").show();

            }

        });


        payFastSettings.get().then(async function (payfastSettingsSnapshots) {
            if (!payfastSettingsSnapshots.exists) return;
            var payFastSetting = payfastSettingsSnapshots.data();
            if (!payFastSetting) {
                // Hide PayFast option if settings are missing
                $("#payfast_box").hide();
                // Do not show error or log
                return;
            }
            if (payFastSetting.isEnable) {

                var isEnable = payFastSetting.isEnable;

                $("#payfast_isEnabled").val(isEnable);

                var isSandboxEnabled = payFastSetting.isSandbox;

                $("#payfast_isSandbox").val(isSandboxEnabled);

                var merchant_id = payFastSetting.merchant_id;

                $("#payfast_merchant_id").val(merchant_id);

                var merchant_key = payFastSetting.merchant_key;

                $("#payfast_merchant_key").val(merchant_key);

                var return_url = payFastSetting.return_url;

                $("#payfast_return_url").val(return_url);

                var cancel_url = payFastSetting.cancel_url;

                $("#payfast_cancel_url").val(cancel_url);

                var notify_url = payFastSetting.notify_url;

                $("#payfast_notify_url").val(notify_url);

                $("#payfast_box").show();

            }

        });

        // PayStack settings
        payStackSettings.get().then(async function (payStackSettingsSnapshots) {
            if (!payStackSettingsSnapshots.exists) return;
            var payStackSetting = payStackSettingsSnapshots.data();
            if (!payStackSetting) {
                // Hide PayStack option if settings are missing
                $("#paystack_box").hide();
                // Do not show error or log
                return;
            }
            if (payStackSetting.isEnabled) {

                var isEnable = payStackSetting.isEnabled;

                $("#paystack_isEnabled").val(isEnable);

                var isSandboxEnabled = payStackSetting.isSandbox;

                $("#paystack_isSandbox").val(isSandboxEnabled);

                var publicKey = payStackSetting.publicKey;

                $("#paystack_public_key").val(publicKey);

                var secretKey = payStackSetting.secretKey;

                $("#paystack_secret_key").val(secretKey);

                $("#paystack_box").show();

            }

        });

        flutterWaveSettings.get().then(async function (flutterWaveSettingsSnapshots) {
            if (!flutterWaveSettingsSnapshots.exists) return;
            var flutterWaveSetting = flutterWaveSettingsSnapshots.data();
            if (!flutterWaveSetting) {
                // Hide FlutterWave option if settings are missing
                $("#flutterWave_box").hide();
                // Do not show error or log
                return;
            }
            if (flutterWaveSetting.isEnable) {

                var isEnable = flutterWaveSetting.isEnable;

                $("#flutterWave_isEnabled").val(isEnable);

                var isSandboxEnabled = flutterWaveSetting.isSandbox;

                $("#flutterWave_isSandbox").val(isSandboxEnabled);

                var encryptionKey = flutterWaveSetting.encryptionKey;

                $("#flutterWave_encryption_key").val(encryptionKey);

                var secretKey = flutterWaveSetting.secretKey;

                $("#flutterWave_secret_key").val(secretKey);

                var publicKey = flutterWaveSetting.publicKey;

                $("#flutterWave_public_key").val(publicKey);

                $("#flutterWave_box").show();

            }

        });

        // MercadoPago settings
        MercadoPagoSettings.get().then(async function (MercadoPagoSettingsSnapshots) {
            if (!MercadoPagoSettingsSnapshots.exists) return;
            var MercadoPagoSetting = MercadoPagoSettingsSnapshots.data();
            if (!MercadoPagoSetting) {
                // Hide MercadoPago option if settings are missing
                $("#mercadopago_box").hide();
                // Do not show error or log
                return;
            }
            if (MercadoPagoSetting.isEnabled) {

                var isEnable = MercadoPagoSetting.isEnabled;

                $("#mercadopago_isEnabled").val(isEnable);

                var isSandboxEnabled = MercadoPagoSetting.isSandboxEnabled;

                $("#mercadopago_isSandbox").val(isSandboxEnabled);

                var PublicKey = MercadoPagoSetting.PublicKey;

                $("#mercadopago_public_key").val(PublicKey);

                var AccessToken = MercadoPagoSetting.AccessToken;

                $("#mercadopago_access_token").val(AccessToken);

                var AccessToken = MercadoPagoSetting.AccessToken;


                $("#mercadopago_box").show();

            }

        });

        console.log('Fetching user details for getUserDetails...');
        userDetailsRef.get().then(async function (userSnapshots) {
            console.log('User snapshots received in getUserDetails:', userSnapshots);
            if (userSnapshots.empty) {
                console.warn('userSnapshots is empty:', userSnapshots);
                showCheckoutLog('User data could not be loaded. Please refresh the page or contact support.');
                return;
            }
            console.log('User document found in getUserDetails, accessing data...');
            var userDetails = userSnapshots.docs[0].data();
            console.log('User details loaded in getUserDetails:', userDetails);
            var sessionAdrsId = sessionStorage.getItem('addressId');
            var full_address = '';

            var takeaway_options = <?php echo json_encode(session('takeawayOption')); ?>;

            if (userDetails.hasOwnProperty('shippingAddress') && Array.isArray(userDetails.shippingAddress)) {
                shippingAddress = userDetails.shippingAddress;
                var isShipping = false;
                shippingAddress.forEach((listval) => {
                    if (sessionAdrsId != '' && sessionAdrsId != null) {
                        if (listval.id == sessionAdrsId) {
                            $("#line_1").html(listval.address);
                            $('#line_2').html(listval.locality + " " + listval.landmark);
                            $('#addressId').val(listval.id);
                            $("#address_box").show();
                            isShipping = true;
                        }
                    } else {
                        if (listval.isDefault == true) {

                            $("#line_1").html(listval.address);
                            $('#line_2').html(listval.locality + " " + listval.landmark);
                            $('#addressId').val(listval.id);
                            $("#address_box").show();
                            isShipping = true;
                        }
                    }
                });

                if (isShipping == false) {
                    if (takeaway_options == "false" || takeaway_options == false) {

                        window.location.href = "{{route('delivery-address.index')}}";
                    }
                }
            } else {
                if (takeaway_options == "false" || takeaway_options == false) {

                    window.location.href = "{{route('delivery-address.index')}}";
                }
            }

            if (userDetails.wallet_amount != undefined && userDetails.wallet_amount != '' && !isNaN(userDetails.wallet_amount)) {

                wallet_amount = parseFloat(userDetails.wallet_amount);
                $("#wallet").attr('disabled', false);
                $("#user_wallet_amount").val(wallet_amount);

            }

            var wallet_balance = 0;

            if (currencyAtRight) {
                wallet_balance = parseFloat(wallet_amount).toFixed(decimal_degits) + "" + currentCurrency;
            } else {
                wallet_balance = currentCurrency + "" + parseFloat(wallet_amount).toFixed(decimal_degits);
            }

            $("#wallet_amount").html(wallet_balance);


        });

        main_restaurant_id = $("#main_vendor_id").val();
        if (main_restaurant_id) {
            uservendorDetailsRef.where('vendorID', "==", main_restaurant_id).get().then(async function (uservendorSnapshots) {
                if (uservendorSnapshots.empty) {
                    console.warn('uservendorSnapshots is empty:', uservendorSnapshots);
                    showCheckoutLog('Vendor user data could not be loaded.');
                    return;
                }
                var userVendorDetails = uservendorSnapshots.docs[0].data();
                if (userVendorDetails && userVendorDetails.fcmToken) {
                    fcmToken = userVendorDetails.fcmToken;
                }
            });
        }

    }


    async function manageInventory(products) {

        for (let i = 0; i < products.length; i++) {

            var item = products[i];

            var product_id = item.id;
            var quantity = item.quantity;
            var variant_info = item.variant_info;

            var productDoc = await database.collection('vendor_products').doc(product_id).get();
            if (!productDoc.exists) {
                console.warn('Product document does not exist:', product_id);
                continue;
            }
            var productInfo = productDoc.data();

            if (variant_info) {
                var new_varients = [];
                $.each(productInfo.item_attribute.variants, function (key, value) {
                    if (value.variant_sku == variant_info.variant_sku && value.variant_quantity != undefined && value.variant_quantity != '-1') {
                        value.variant_quantity = value.variant_quantity - quantity;
                        value.variant_quantity = (value.variant_quantity <= 0) ? 0 : value.variant_quantity;
                        value.variant_quantity = value.variant_quantity.toString();
                        new_varients.push(value);
                    } else {
                        new_varients.push(value);
                    }
                });
                database.collection('vendor_products').doc(product_id).update({ 'item_attribute.variants': new_varients });
            } else {
                if (productInfo.quantity != undefined && productInfo.quantity != '-1') {
                    var new_quantity = productInfo.quantity - quantity;
                    new_quantity = (new_quantity <= 0) ? 0 : new_quantity;
                    database.collection('vendor_products').doc(product_id).update({ 'quantity': new_quantity });
                }
            }
        }
    }

    async function getVendorUser(vendorUserId) {

        var vendorUSerData = '';

        await database.collection('users').where('id', "==", vendorUserId).get().then(async function (uservendorSnapshots) {
            if (uservendorSnapshots.empty) {
                console.warn('uservendorSnapshots is empty:', uservendorSnapshots);
                showCheckoutLog('Vendor user data could not be loaded.');
                return;
            }
            vendorUSerData = uservendorSnapshots.docs[0].data();
        });

        return vendorUSerData;

    }


    function buildProductsFromCart() {
        console.log('Building products array from cart DOM elements...');
        var products = [];

        // Find all cart item rows
        var cartItems = $('.cart-item, [data-id]');
        console.log('Found cart items:', cartItems.length);

        cartItems.each(function (index) {
            var $item = $(this);
            var itemId = $item.attr('data-id') || $item.find('[data-id]').attr('data-id');

            if (!itemId) {
                console.warn('Cart item missing data-id:', $item);
                return;
            }

            // Get quantity from input
            var quantityInput = $item.find('.count_number_' + itemId);
            var quantity = quantityInput.length > 0 ? parseInt(quantityInput.val()) : 1;

            // Get price from hidden input
            var priceInput = $item.find('#price_' + itemId);
            var price = priceInput.length > 0 ? parseFloat(priceInput.val()) : 0;

            // Get discount price from hidden input
            var disPriceInput = $item.find('#dis_price_' + itemId);
            var disPrice = disPriceInput.length > 0 ? parseFloat(disPriceInput.val()) : 0;

            // Get item price from hidden input
            var itemPriceInput = $item.find('#item_price_' + itemId);
            var itemPrice = itemPriceInput.length > 0 ? parseFloat(itemPriceInput.val()) : 0;

            // Get photo from hidden input
            var photoInput = $item.find('#photo_' + itemId);
            var photo = photoInput.length > 0 ? photoInput.val() : '';

            // Get name from hidden input
            var nameInput = $item.find('#name_' + itemId);
            var name = nameInput.length > 0 ? nameInput.val() : '';

            // Get variant info from hidden input
            var variantInfoInput = $item.find('#variant_info_' + itemId);
            var variantInfo = null;
            if (variantInfoInput.length > 0 && variantInfoInput.val()) {
                try {
                    variantInfo = JSON.parse(atob(variantInfoInput.val()));
                } catch (e) {
                    console.warn('Failed to parse variant info for item', itemId, e);
                }
            }

            // Get category ID from hidden input
            var categoryIdInput = $item.find('#category_id_' + itemId);
            var categoryId = categoryIdInput.length > 0 ? categoryIdInput.val() : '';

            // Get size from data attribute or default
            var size = $item.attr('data-size') || '';

            // Skip items with invalid data (quantity 0 or no name/price)
            if (!name || name === '' || name === '0' || quantity <= 0 || (price <= 0 && itemPrice <= 0)) {
                console.log('Skipping invalid item:', itemId, { name, quantity, price, itemPrice });
                return; // Skip this item
            }

            var product = {
                id: itemId,
                name: name,
                price: price ? price.toString() : "0",
                dis_price: disPrice ? disPrice.toString() : "0",
                item_price: itemPrice ? itemPrice.toString() : "0",
                quantity: quantity,
                image: photo,
                photo: photo,
                size: size,
                variant_info: variantInfo,
                category_id: categoryId
            };

            products.push(product);
            console.log('Added product:', product);
        });

        console.log('Products array built from DOM:', products);
        return products;
    }

    function showPaymentSuccess() {
        console.log('showPaymentSuccess() called');

        // Clear the timeout since wesucceeded
        if (window.paymentTimeoutId) {
            clearTimeout(window.paymentTimeoutId);
            console.log('Payment timeout cleared');
        }

        console.log('Overlay element exists:', $('#payment-processing-overlay').length > 0);
        console.log('Spinner element exists:', $('.payment-spinner').length > 0);

        // Change spinner to success message
        $('.payment-spinner').hide();
        $('.payment-processing-text').html('<div class="payment-success-icon">✓</div><div class="payment-success-text">Order Successful!</div>');

        console.log('Success message displayed, redirecting in 2 seconds...');

        // Redirect to order complete page after 2 seconds
        setTimeout(function () {
            console.log('Redirecting to order complete page...');
            window.location.href = "<?php echo route('order-success'); ?>";
        }, 2000);
    }

    async function finalCheckout() {
        // Show payment processing overlay
        $('#payment-processing-overlay').fadeIn(300);
        console.log('Payment overlay shown');

        // Safety timeout - if nothing happens in 30 seconds, show error
        var timeoutId = setTimeout(function () {
            console.error('⚠️ Payment timeout after 30 seconds');
            alert('Payment is taking too long. Please check your internet connection and try again, or contact support.');
            $('#payment-processing-overlay').fadeOut(300);
        }, 30000);

        // Store timeout ID globally so we can clear it on success
        window.paymentTimeoutId = timeoutId;

        console.log('=== FINAL CHECKOUT STARTED ===');
        console.log('Payment method:', $('input[name="payment_method"]:checked').val());
        console.log('Total payable amount:', $('#total_pay').val());

        // Build products array from cart DOM at the start
        var products = buildProductsFromCart();

        // Safety check for products array
        if (!products || products.length === 0) {
            console.error('No products found in cart');
            showCheckoutLog('Your cart is empty. Please add items before checkout.');
            $('#payment-processing-overlay').fadeOut(300);
            return false;
        }

        // Check Firebase availability
        console.log('🔍 Checking Firebase availability at start of finalCheckout...');
        console.log('  - window.firebase exists:', !!window.firebase);
        console.log('  - firebase exists:', typeof firebase !== 'undefined');
        console.log('  - window.database exists:', !!window.database);
        console.log('  - database exists:', typeof database !== 'undefined');

        if (typeof firebase === 'undefined') {
            console.error('❌ Firebase is not loaded!');
            if (typeof window.firebase !== 'undefined') {
                console.log('✅ Using window.firebase instead');
                firebase = window.firebase;
            } else {
                console.error('❌ Firebase is not available at all!');
                showCheckoutLog('System error: Firebase not loaded. Please refresh the page.');
                $('#payment-processing-overlay').fadeOut(300);
                return false;
            }
        }

        if (typeof database === 'undefined') {
            console.error('❌ Database is not loaded!');
            if (typeof window.database !== 'undefined') {
                console.log('✅ Using window.database instead');
                database = window.database;
            } else if (firebase && firebase.firestore) {
                console.log('✅ Creating database from firebase.firestore()');
                database = firebase.firestore();
            } else {
                console.error('❌ Database is not available at all!');
                showCheckoutLog('System error: Database not loaded. Please refresh the page.');
                $('#payment-processing-overlay').fadeOut(300);
                return false;
            }
        }

        console.log('✅ Firebase and database checks passed');

        console.log('Products array validated:', products.length, 'items found');

        payableAmount = $('#total_pay').val();
        if (payableAmount == 0 || payableAmount == '' || payableAmount == "0") {
            console.log('Checkout cancelled: Invalid payable amount');
            $('#payment-processing-overlay').fadeOut(300);
            return false;
        }
        var id = $('.count-number-input-cart').attr('data-id');
        var quantity = $('.count_number_' + id).val();
        var stock_quantity = $('.count-number-input-cart').attr('data-vqty');
        // if (stock_quantity != undefined && stock_quantity != -1 && parseInt(quantity) > parseInt(stock_quantity)){

        //       alert('{{trans("lang.invalid_stock_qty")}}');
        //       return false;
        //     }

        try {
            console.log('Fetching user details for finalCheckout...');
            const userSnapshots = await userDetailsRef.get();
            console.log('User snapshots received in finalCheckout:', userSnapshots);
            if (userSnapshots.empty) {
                console.warn('userSnapshots is empty:', userSnapshots);
                showCheckoutLog('User data could not be loaded. Please refresh the page or contact support.');
                $('#payment-processing-overlay').fadeOut(300);
                return false;
            }
            console.log('User document found in finalCheckout, accessing data...');
            var userDetails = userSnapshots.docs[0].data();
            console.log('User details loaded in finalCheckout:', userDetails);

            // Fetch vendor details before creating the order
            var vendorID = $("#main_vendor_id").val();
            console.log('Vendor ID from form:', vendorID);
            var vendorDetails = null;
            if (vendorID) {
                console.log('Fetching vendor details for ID:', vendorID);
                const vendorSnapshots = await vendorDetailsRef.where('id', "==", vendorID).get();
                console.log('Vendor snapshots received:', vendorSnapshots);
                if (!vendorSnapshots.empty) {
                    console.log('Vendor document found, accessing data...');
                    vendorDetails = vendorSnapshots.docs[0].data();
                    console.log('Vendor details loaded:', vendorDetails);
                } else {
                    console.warn('No vendor document found for ID:', vendorID);
                }
            } else {
                console.warn('No vendor ID found in form');
            }
            if (!vendorDetails) {
                showCheckoutLog('Vendor details could not be loaded. Please refresh the page or contact support.');
                console.warn('vendorDetails is not defined or could not be loaded.');
                return false;
            }

            // Safety check to ensure vendorDetails has required properties
            if (!vendorDetails.id) {
                showCheckoutLog('Vendor details are incomplete. Please refresh the page or contact support.');
                console.warn('vendorDetails.id is missing:', vendorDetails);
                return false;
            }

            console.log('=== VENDOR DETAILS VALIDATION PASSED ===');
            console.log('Vendor ID:', vendorDetails.id);
            console.log('Vendor Name:', vendorDetails.name);

            // Products array is already built from DOM at the start of finalCheckout()
            console.log('Products array available:', products);

            // Build address object
            console.log('Building address object...');
            var address = "";
            var addressId = $('#addressId').val();
            console.log('Address ID from form:', addressId);

            if (addressId && addressId !== '') {
                // Use selected address from form
                address = {
                    'address': $("#line_1").text(),
                    'addressAs': 'Home', // Default value
                    'id': addressId,
                    'isDefault': true,
                    'landmark': $("#line_2").text(),
                    'locality': $("#line_2").text(),
                    'location': {
                        'latitude': parseFloat(getCookie('address_lat') || 0),
                        'longitude': parseFloat(getCookie('address_lng') || 0)
                    }
                };
            } else {
                // Use cookie-based address
                var location = {
                    'latitude': parseFloat(getCookie('address_lat') || 0),
                    'longitude': parseFloat(getCookie('address_lng') || 0)
                };
                address = {
                    'address': null,
                    'addressAs': null,
                    'id': null,
                    'isDefault': null,
                    'landmark': null,
                    'locality': getCookie('address_name') || '',
                    'location': location
                };
            }
            console.log('Address object built:', address);

            var author = userDetails;

            var authorID = userId;

            var authorName = userDetails.firstName;
            var authorEmail = userDetails.email;

            var couponCode = $("#coupon_code_main").val();

            var couponId = $("#coupon_id").val();

            console.log('🔍 Checking Firebase availability before serverTimestamp...');
            console.log('  - typeof firebase:', typeof firebase);
            console.log('  - firebase:', firebase);
            console.log('  - firebase.firestore:', firebase ? firebase.firestore : 'N/A');
            console.log('  - firebase.firestore.FieldValue:', firebase && firebase.firestore ? firebase.firestore.FieldValue : 'N/A');

            var createdAt;
            try {
                if (typeof firebase !== 'undefined' && firebase.firestore && firebase.firestore.FieldValue && firebase.firestore.FieldValue.serverTimestamp) {
                    console.log('✅ Using firebase.firestore.FieldValue.serverTimestamp()');
                    createdAt = firebase.firestore.FieldValue.serverTimestamp();
                } else {
                    console.log('⚠️ Firebase FieldValue.serverTimestamp not available, using new Date()');
                    console.log('  - Firebase available:', typeof firebase !== 'undefined');
                    console.log('  - Firestore available:', firebase && !!firebase.firestore);
                    console.log('  - FieldValue available:', firebase && firebase.firestore && !!firebase.firestore.FieldValue);
                    console.log('  - serverTimestamp available:', firebase && firebase.firestore && firebase.firestore.FieldValue && !!firebase.firestore.FieldValue.serverTimestamp);
                    createdAt = new Date();
                }
            } catch (error) {
                console.error('❌ Error setting createdAt:', error);
                createdAt = new Date();
            }
            console.log('✅ createdAt set to:', createdAt);

            var discount = $("#discount_amount").val();

            var driver = [];

            var vendor = vendorDetails;

            var status = 'Order Placed';

            var deliveryCharge = $("#deliveryCharge").val();

            var tip_amount = $("#tip_amount").val();

            var adminCommission = $("#adminCommission").val();

            var adminCommissionType = $("#adminCommissionType").val();

            var tax_label = $("#tax_label").val();

            var tax = $("#tax").val();

            var payment_method = $('input[name="payment_method"]:checked').val();
            console.log('Selected payment method:', payment_method);

            var delivery_option = $('input[name="delivery_option"]').val();
            console.log('Delivery option:', delivery_option);


            var take_away = false;

            if (delivery_option == "takeaway") {

                take_away = true;

            }

            var notes = $("#add-note").val();

            var specialOfferDiscountAmount = $('#specialOfferDiscountAmount').val();
            var specialOfferType = $('#specialOfferType').val();

            var specialOfferDiscountVal = $('#specialOfferDiscountVal').val();

            var specialDiscount = [];

            var specialDiscount = {
                'special_discount': specialOfferDiscountAmount ? specialOfferDiscountAmount.toString() : "0",
                'specialType': specialOfferType,
                'special_discount_label': specialOfferDiscountVal,

            }
            var subject = orderPlacedSubject;
            var message = orderPlacedMsg;
            var scheduleTime = $('#scheduleTime').val();

            var scheduleTime = "";
            if ($('#scheduleTime').val() && $('#scheduleTime').val() != undefined) {
                scheduleTime = new Date($('#scheduleTime').val());
                subject = scheduleOrderPlacedSubject;
                message = scheduleOrderPlacedMsg;
            }

            var now = new Date();

            if (scheduleTime != '' && now.getTime() > scheduleTime.getTime()) {
                alert("can not select schedule time less then current time!");
                return false;
            } else if (scheduleTime != '' && scheduleTime < new Date()) {

                alert("can not select schedule date less then today date!");
                return false;

            }

            //specialDiscount = object;
            console.log('=== PROCESSING PAYMENT METHOD: ' + payment_method + ' ===');

            if (payment_method == "razorpay") {
                console.log('Processing Razorpay payment...');
                var razorpayKey = $("#razorpayKey").val();

                var razorpaySecret = $("#razorpaySecret").val();

                console.log('Creating order JSON for Razorpay...');
                var order_json = {
                    authorID: authorID,
                    couponCode: couponCode,
                    couponId: couponId,
                    discount: discount,
                    id: id_order,
                    products: products,
                    status: status,
                    vendorID: vendorDetails.id,
                    deliveryCharge: deliveryCharge,
                    tip_amount: tip_amount,
                    adminCommissionType: adminCommissionType,
                    adminCommission: adminCommission,
                    take_away: take_away,
                    tax_label: tax_label,
                    tax: tax,
                    specialDiscount: specialDiscount,
                    scheduleTime: scheduleTime,
                    subject: subject,
                    message: message,
                    address: address
                };
                console.log('Order JSON created:', order_json);


                console.log('Sending AJAX request to order processing...');
                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('order-proccessing'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        order_json: order_json,
                        razorpaySecret: razorpaySecret,
                        razorpayKey: razorpayKey,
                        payment_method: payment_method,
                        authorName: authorName,
                        total_pay: total_pay
                    },

                    success: function (data) {
                        console.log('AJAX success response received:', data);

                        data = JSON.parse(data);
                        console.log('Parsed response data:', data);

                        $('#cart_list').html(data.html);
                        loadcurrencynew();

                        console.log('Redirecting to payment page...');
                        window.location.href = "<?php echo route('pay'); ?>";

                    },

                    error: function (xhr, status, error) {
                        console.error('AJAX error:', { xhr: xhr, status: status, error: error });
                        alert('Payment processing failed. Please try again.');
                        $('#payment-processing-overlay').fadeOut(300);
                    }

                });


            } else if (payment_method == "mercadopago") {

                var mercadopago_public_key = $("#mercadopago_public_key").val();
                var mercadopago_access_token = $("#mercadopago_access_token").val();
                var mercadopago_isSandbox = $("#mercadopago_isSandbox").val();
                var mercadopago_isEnabled = $("#mercadopago_isEnabled").val();
                var order_json = {
                    authorID: authorID,
                    couponCode: couponCode,
                    couponId: couponId,
                    discount: discount,
                    id: id_order,
                    products: products,
                    quantity: quantity,
                    status: status,
                    vendorID: vendorDetails.id,
                    deliveryCharge: deliveryCharge,
                    tip_amount: tip_amount,
                    adminCommission: adminCommission,
                    adminCommissionType: adminCommissionType,
                    take_away: take_away,
                    tax_label: tax_label,
                    tax: tax,
                    specialDiscount: specialDiscount,
                    scheduleTime: scheduleTime,
                    subject: subject,
                    message: message,
                    address: address

                };

                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('order-proccessing'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        order_json: order_json,
                        mercadopago_public_key: mercadopago_public_key,
                        mercadopago_access_token: mercadopago_access_token,
                        payment_method: payment_method,
                        authorName: authorName,
                        id: id_order,
                        quantity: quantity,
                        total_pay: total_pay,
                        mercadopago_isSandbox: mercadopago_isSandbox,
                        mercadopago_isEnabled: mercadopago_isEnabled,
                        address_line1: $("#address_line1").val(),
                        address_line2: $("#address_line2").val(),
                        address_zipcode: $("#address_zipcode").val(),
                        address_city: $("#address_city").val(),
                        address_country: $("#address_country").val()
                    },

                    success: function (data) {

                        data = JSON.parse(data);
                        if (data && data.html) {
                            $('#cart_list').html(data.html);
                            loadcurrencynew();
                            window.location.href = "<?php echo route('pay'); ?>";
                        } else {
                            console.warn('Payment response missing data.html:', data);
                            alert('Payment failed or response is invalid. Please try again.');
                            $('#payment-processing-overlay').fadeOut(300);
                        }


                    }

                });
            } else if (payment_method == "stripe") {

                var stripeKey = $("#stripeKey").val();

                var stripeSecret = $("#stripeSecret").val();

                var isStripeSandboxEnabled = $("#isStripeSandboxEnabled").val();

                var order_json = {
                    authorID: authorID,
                    couponCode: couponCode,
                    couponId: couponId,
                    discount: discount,
                    id: id_order,
                    products: products,
                    status: status,
                    vendorID: vendorDetails.id,
                    deliveryCharge: deliveryCharge,
                    tip_amount: tip_amount,
                    adminCommission: adminCommission,
                    adminCommissionType: adminCommissionType,
                    take_away: take_away,
                    tax_label: tax_label,
                    tax: tax,
                    specialDiscount: specialDiscount,
                    scheduleTime: scheduleTime,
                    subject: subject,
                    message: message,
                    address: address


                };

                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('order-proccessing'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        order_json: order_json,
                        stripeKey: stripeKey,
                        stripeSecret: stripeSecret,
                        payment_method: payment_method,
                        authorName: authorName,
                        total_pay: total_pay,
                        isStripeSandboxEnabled: isStripeSandboxEnabled,
                        address_line1: $("#address_line1").val(),
                        address_line2: $("#address_line2").val(),
                        address_zipcode: $("#address_zipcode").val(),
                        address_city: $("#address_city").val(),
                        address_country: $("#address_country").val()
                    },

                    success: function (data) {

                        data = JSON.parse(data);
                        if (data && data.html) {
                            $('#cart_list').html(data.html);
                            loadcurrencynew();
                            window.location.href = "<?php echo route('pay'); ?>";
                        } else {
                            console.warn('Payment response missing data.html:', data);
                            alert('Payment failed or response is invalid. Please try again.');
                            $('#payment-processing-overlay').fadeOut(300);
                        }


                    }

                });


            } else if (payment_method == "paypal") {


                var paypalKey = $("#paypalKey").val();

                var paypalSecret = $("#paypalSecret").val();

                var ispaypalSandboxEnabled = $("#ispaypalSandboxEnabled").val();

                var order_json = {
                    authorID: authorID,
                    couponCode: couponCode,
                    couponId: couponId,
                    discount: discount,
                    id: id_order,
                    products: products,
                    status: status,
                    vendorID: vendorDetails.id,
                    deliveryCharge: deliveryCharge,
                    tip_amount: tip_amount,
                    adminCommission: adminCommission,
                    adminCommissionType: adminCommissionType,
                    take_away: take_away,
                    tax_label: tax_label,
                    tax: tax,
                    specialDiscount: specialDiscount,
                    scheduleTime: scheduleTime,
                    subject: subject,
                    message: message,
                    address: address


                };

                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('order-proccessing'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        order_json: order_json,
                        paypalKey: paypalKey,
                        paypalSecret: paypalSecret,
                        payment_method: payment_method,
                        authorName: authorName,
                        total_pay: total_pay,
                        ispaypalSandboxEnabled: ispaypalSandboxEnabled,
                        address_line1: $("#address_line1").val(),
                        address_line2: $("#address_line2").val(),
                        address_zipcode: $("#address_zipcode").val(),
                        address_city: $("#address_city").val(),
                        address_country: $("#address_country").val()
                    },

                    success: function (data) {

                        data = JSON.parse(data);
                        if (data && data.html) {
                            $('#cart_list').html(data.html);
                            loadcurrencynew();
                            window.location.href = "<?php echo route('pay'); ?>";
                        } else {
                            console.warn('Payment response missing data.html:', data);
                            alert('Payment failed or response is invalid. Please try again.');
                            $('#payment-processing-overlay').fadeOut(300);
                        }


                    }

                });


            } else if (payment_method == "payfast") {

                var payfast_merchant_key = $("#payfast_merchant_key").val();
                var payfast_merchant_id = $("#payfast_merchant_id").val();
                var payfast_return_url = $("#payfast_return_url").val();
                var payfast_notify_url = $("#payfast_notify_url").val();
                var payfast_cancel_url = $("#payfast_cancel_url").val();
                var payfast_isSandbox = $("#payfast_isSandbox").val();

                var order_json = {
                    authorID: authorID,
                    couponCode: couponCode,
                    couponId: couponId,
                    discount: discount,
                    id: id_order,
                    products: products,
                    status: status,
                    vendorID: vendorDetails.id,
                    deliveryCharge: deliveryCharge,
                    tip_amount: tip_amount,
                    adminCommission: adminCommission,
                    adminCommissionType: adminCommissionType,
                    take_away: take_away,
                    tax_label: tax_label,
                    tax: tax,
                    specialDiscount: specialDiscount,
                    scheduleTime: scheduleTime,
                    subject: subject,
                    message: message,
                    address: address


                };

                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('order-proccessing'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        order_json: order_json,
                        payfast_merchant_key: payfast_merchant_key,
                        payfast_merchant_id: payfast_merchant_id,
                        payment_method: payment_method,
                        authorName: authorName,
                        total_pay: total_pay,
                        payfast_isSandbox: payfast_isSandbox,
                        payfast_return_url: payfast_return_url,
                        payfast_notify_url: payfast_notify_url,
                        payfast_cancel_url: payfast_cancel_url,
                        address_line1: $("#address_line1").val(),
                        address_line2: $("#address_line2").val(),
                        address_zipcode: $("#address_zipcode").val(),
                        address_city: $("#address_city").val(),
                        address_country: $("#address_country").val()
                    },

                    success: function (data) {

                        data = JSON.parse(data);
                        if (data && data.html) {
                            $('#cart_list').html(data.html);
                            loadcurrencynew();
                            window.location.href = "<?php echo route('pay'); ?>";
                        } else {
                            console.warn('Payment response missing data.html:', data);
                            alert('Payment failed or response is invalid. Please try again.');
                            $('#payment-processing-overlay').fadeOut(300);
                        }


                    }

                });

            } else if (payment_method == "paystack") {

                var paystack_public_key = $("#paystack_public_key").val();
                var paystack_secret_key = $("#paystack_secret_key").val();
                var paystack_isSandbox = $("#paystack_isSandbox").val();

                var order_json = {
                    authorID: authorID,
                    couponCode: couponCode,
                    couponId: couponId,
                    discount: discount,
                    id: id_order,
                    products: products,
                    status: status,
                    vendorID: vendorDetails.id,
                    deliveryCharge: deliveryCharge,
                    tip_amount: tip_amount,
                    adminCommission: adminCommission,
                    adminCommissionType: adminCommissionType,
                    take_away: take_away,
                    tax_label: tax_label,
                    tax: tax,
                    specialDiscount: specialDiscount,
                    scheduleTime: scheduleTime,
                    subject: subject,
                    message: message,
                    address: address


                };

                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('order-proccessing'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        order_json: order_json,
                        payment_method: payment_method,
                        authorName: authorName,
                        total_pay: total_pay,
                        paystack_isSandbox: paystack_isSandbox,
                        paystack_public_key: paystack_public_key,
                        paystack_secret_key: paystack_secret_key,
                        address_line1: $("#address_line1").val(),
                        address_line2: $("#address_line2").val(),
                        address_zipcode: $("#address_zipcode").val(),
                        address_city: $("#address_city").val(),
                        address_country: $("#address_country").val()
                    },

                    success: function (data) {

                        data = JSON.parse(data);
                        if (data && data.html) {
                            $('#cart_list').html(data.html);
                            loadcurrencynew();
                            window.location.href = "<?php echo route('pay'); ?>";
                        } else {
                            console.warn('Payment response missing data.html:', data);
                            alert('Payment failed or response is invalid. Please try again.');
                            $('#payment-processing-overlay').fadeOut(300);
                        }


                    }

                });


            } else if (payment_method == "flutterwave") {

                var flutterwave_isenabled = $("#flutterWave_isEnabled").val();
                var flutterWave_encryption_key = $("#flutterWave_encryption_key").val();
                var flutterWave_public_key = $("#flutterWave_public_key").val();
                var flutterWave_secret_key = $("#flutterWave_secret_key").val();
                var flutterWave_isSandbox = $("#flutterWave_isSandbox").val();

                var order_json = {
                    authorID: authorID,
                    couponCode: couponCode,
                    couponId: couponId,
                    discount: discount,
                    id: id_order,
                    products: products,
                    status: status,
                    vendorID: vendorDetails.id,
                    deliveryCharge: deliveryCharge,
                    tip_amount: tip_amount,
                    adminCommission: adminCommission,
                    adminCommissionType: adminCommissionType,
                    take_away: take_away,
                    tax_label: tax_label,
                    tax: tax,
                    specialDiscount: specialDiscount,
                    scheduleTime: scheduleTime,
                    subject: subject,
                    message: message,
                    address: address


                };

                $.ajax({

                    type: 'POST',

                    url: "<?php echo route('order-proccessing'); ?>",

                    data: {
                        _token: '<?php echo csrf_token() ?>',
                        order_json: order_json,
                        payment_method: payment_method,
                        authorName: authorName,
                        total_pay: total_pay,
                        flutterWave_isSandbox: flutterWave_isSandbox,
                        flutterWave_public_key: flutterWave_public_key,
                        flutterWave_secret_key: flutterWave_secret_key,
                        flutterwave_isenabled: flutterwave_isenabled,
                        flutterWave_encryption_key: flutterWave_encryption_key,
                        address_line1: $("#address_line1").val(),
                        address_line2: $("#address_line2").val(),
                        address_zipcode: $("#address_zipcode").val(),
                        address_city: $("#address_city").val(),
                        address_country: $("#address_country").val(),
                        currencyData: currencyData
                    },

                    success: function (data) {

                        data = JSON.parse(data);
                        if (data && data.html) {
                            $('#cart_list').html(data.html);
                            loadcurrencynew();
                            window.location.href = "<?php echo route('pay'); ?>";
                        } else {
                            console.warn('Payment response missing data.html:', data);
                            alert('Payment failed or response is invalid. Please try again.');
                            $('#payment-processing-overlay').fadeOut(300);
                        }


                    }

                });

            } else {

                if (payment_method == "wallet") {
                    payment_method = "wallet";
                    if (wallet_amount < total_pay) {
                        alert("you don't have sufficient balance to place this order!");
                        $('#payment-processing-overlay').fadeOut(300);
                        return false;
                    }
                } else {
                    payment_method = "cod";
                }

                if (take_away == 'true') {
                    take_away = true;
                }
                if (take_away == 'false') {
                    take_away = false;
                }
                // Process products array (already validated at start of function)
                for (var n = 0; n < products.length; n++) {
                    if (products[n].photo == null) {
                        products[n].photo = "";
                    }
                    if (products[n].size == null) {
                        products[n].size = "";
                    }
                    products[n].quantity = parseInt(products[n].quantity);
                }

                if (scheduleTime == "") {
                    scheduleTime = null;
                }

                if (address == "") {

                    var location = {
                        'latitude': parseFloat(getCookie('address_lat')),
                        'longitude': parseFloat(getCookie('address_lng'))

                    };

                    var address = {
                        'address': null,
                        'addressAs': null,
                        'id': null,
                        'isDefault': null,
                        'landmark': null,
                        'locality': getCookie('address_name'),
                        'location': location
                    };
                }
                //var reftaxSettingData = await reftaxSetting.get();
                //var taxSetting = reftaxSettingData.data();
                console.log('=== CREATING ORDER IN FIREBASE ===');
                console.log('Order ID:', id_order);
                console.log('Payment Method:', payment_method);
                console.log('Products count:', products.length);

                database.collection('restaurant_orders').doc(id_order).set({
                    'address': address,
                    'author': author,
                    'authorID': authorID,
                    'couponCode': couponCode,
                    'couponId': couponId,
                    'couponId': couponId,
                    'discount': discount ? parseFloat(discount).toString() : "0",
                    "createdAt": createdAt,
                    'id': id_order,
                    'products': products,
                    'status': status,
                    'vendor': vendorDetails,
                    'vendorID': vendorDetails.id,
                    'deliveryCharge': deliveryCharge ? deliveryCharge.toString() : "0",
                    'tip_amount': tip_amount ? tip_amount.toString() : "0",
                    'adminCommission': adminCommission ? adminCommission.toString() : "0",
                    adminCommissionType: adminCommissionType,
                    'payment_method': payment_method,
                    'takeAway': take_away,
                    "taxSetting": taxSetting,
                    "tax_label": tax_label,
                    "tax": tax ? tax.toString() : "0",
                    "notes": notes,
                    "specialDiscount": specialDiscount,
                    scheduleTime: scheduleTime,

                }).then(function (result) {
                    console.log('✓ Firebase order created successfully');

                    var sendnotification = "<?php echo url('/');?>";
                    console.log('Sending order complete notification...');
                    $.ajax({

                        type: 'POST',

                        url: "<?php echo route('order-complete'); ?>",

                        data: {
                            _token: '<?php echo csrf_token() ?>',
                            'fcm': fcmToken,
                            'authorName': authorName,
                            'subject': subject,
                            'message': message
                        },

                        success: async function (data) {
                            console.log('✓ Order complete notification sent');


                            data = JSON.parse(data);
                            if (payment_method == "wallet") {
                                console.log('Processing wallet payment...');
                                wallet_amount = wallet_amount - total_pay;
                                database.collection('users').doc(userId).update({ 'wallet_amount': wallet_amount.toString() }).then(async function (result) {
                                    console.log('Wallet updated successfully');
                                    $('#cart_list').html(data.html);
                                    loadcurrencynew();

                                    try {
                                        var emailUserData = await sendMailData(authorEmail, authorName, id_order, address, payment_method, products, couponCode, discount, specialDiscount, taxSetting, deliveryCharge, tip_amount);
                                        if (vendorUser && vendorUser != undefined) {
                                            var emailVendorData = await sendMailData(vendorUser.email, vendorUser.firstName + ' ' + vendorUser.lastName, id_order, address, payment_method, products, couponCode, discount, specialDiscount, taxSetting, deliveryCharge, tip_amount);
                                        }
                                    } catch (emailError) {
                                        console.warn('⚠️ Email sending failed (non-critical):', emailError);
                                    }

                                    console.log('=== SHOWING PAYMENT SUCCESS ===');
                                    showPaymentSuccess();

                                });
                            } else {
                                console.log('Processing COD payment...');
                                $('#cart_list').html(data.html);

                                try {
                                    var emailUserData = await sendMailData(authorEmail, authorName, id_order, address, payment_method, products, couponCode, discount, specialDiscount, taxSetting, deliveryCharge, tip_amount);
                                    if (vendorUser && vendorUser != undefined) {
                                        var emailVendorData = await sendMailData(vendorUser.email, vendorUser.firstName + ' ' + vendorUser.lastName, id_order, address, payment_method, products, couponCode, discount, specialDiscount, taxSetting, deliveryCharge, tip_amount);
                                    }
                                } catch (emailError) {
                                    console.warn('⚠️ Email sending failed (non-critical):', emailError);
                                }

                                console.log('=== SHOWING PAYMENT SUCCESS ===');
                                showPaymentSuccess();

                            }


                        },

                        error: function (xhr, status, error) {
                            console.error('❌ Order complete notification failed:', error);
                            console.error('Status:', status);
                            console.error('XHR:', xhr);
                            // Still show success since order was created in Firebase
                            alert('Order created but notification failed. Please check My Orders.');
                            showPaymentSuccess();
                        }

                    });

                }).catch(function (error) {
                    console.error('❌ Firebase order creation failed:', error);
                    console.error('Error details:', error.message, error.code);
                    alert('Failed to create order. Error: ' + error.message);
                    $('#payment-processing-overlay').fadeOut(300);
                });


            }


        } catch (error) {
            console.error('Error in finalCheckout:', error);
            showCheckoutLog('An error occurred during checkout. Please try again.');
            $('#payment-processing-overlay').fadeOut(300);
            return false;
        }

    }

    //tip_amount

    const syncTipUI = () => {
        const presetTip = $(".this_tip:checked").val();
        if (presetTip) {
            $("#tip_amount").val(presetTip);
            $("#add_tip_box").hide();
        } else if ($("#Other_tip").is(":checked")) {
            $("#add_tip_box").show();
        } else {
            $("#add_tip_box").hide();
            $("#tip_amount").val('');
        }
    };

    syncTipUI();

    $(document).on("click", '#Other_tip', function () {
        $(".this_tip").removeClass('tip_checked').prop('checked', false);
        $("#tip_amount").val('');
        $("#add_tip_box").show();
    });

    $(document).on("click", '.this_tip', function (event) {

        var this_tip = $(this).val();

        $(".this_tip").removeClass('tip_checked').prop('checked', false);
        $("#Other_tip").prop('checked', false);

        $(this).addClass('tip_checked').prop('checked', true);

        $("#tip_amount").val(this_tip);

        $("#add_tip_box").hide();

        tipAmountChange(true);

    });

    $(document).on("change", '#tip_amount', function (event) {

        tipAmountChange(true);

    });

    $(document).on("change", '#scheduleTime', function (event) {

        var scheduleTime = $(this).val();

        $.ajax({

            type: 'POST',

            url: "<?php echo route('order-schedule-time-add'); ?>",

            data: { _token: '<?php echo csrf_token() ?>', is_checkout: 1, scheduleTime: scheduleTime },

            success: function (data) {

                data = JSON.parse(data);

                $('#cart_list').html(data.html);
                loadcurrencynew();
                var today = new Date().toISOString().slice(0, 16);

                if (document.getElementsByName("scheduleTime").length > 0) {
                    document.getElementsByName("scheduleTime")[0].min = today;
                }
            }

        });
    });

    function tipAmountChange(shouldReload = false) {


        var this_tip = $("#tip_amount").val();

        $.ajax({

            type: 'POST',

            url: "<?php echo route('order-tip-add'); ?>",

            data: { _token: '<?php echo csrf_token() ?>', is_checkout: 1, tip: this_tip },

            success: function (data) {

                data = JSON.parse(data);

                $('#cart_list').html(data.html);
                loadcurrencynew();
                syncTipUI();
                if (shouldReload) {
                    setTimeout(function () {
                        window.location.reload();
                    }, 100);
                }

            }

        });


    }

    // async function getCurrentLocationAddress1() {

    //     var geocoder = new google.maps.Geocoder();
    //     navigator.geolocation.getCurrentPosition(async function (position) {
    //         var address_city = "";
    //         var address_country = "";
    //         var address_state = "";
    //         var address_street = "";
    //         var address_street2 = "";
    //         var address_street3 = "";
    //         var pos = {
    //             lat: position.coords.latitude,
    //             lng: position.coords.longitude
    //         };

    //         var geolocation = new google.maps.LatLng(position.coords.latitude, position.coords.longitude);
    //         var circle = new google.maps.Circle({
    //             center: geolocation,
    //             radius: position.coords.accuracy
    //         });


    //         var location = new google.maps.LatLng(pos['lat'], pos['lng']);     // turn coordinates into an object

    //         geocoder.geocode({'latLng': location}, async function (results, status) {
    //             if (status == google.maps.GeocoderStatus.OK) {

    //                 if (results.length > 0) {
    //                     document.getElementById('user_locationnew').value = results[0].formatted_address;
    //                     address_name1 = '';
    //                     $.each(results[0].address_components, async function (i, address_component) {
    //                         address_name1 = '';
    //                         if (address_component.types[0] == "premise") {
    //                             if (address_name1 == '') {
    //                                 address_name1 = address_component.long_name;
    //                             } else {
    //                                 address_name2 = address_component.long_name;
    //                             }
    //                         } else if (address_component.types[0] == "postal_code") {
    //                             address_zip = address_component.long_name;
    //                         } else if (address_component.types[0] == "locality") {
    //                             address_city = address_component.long_name;
    //                         } else if (address_component.types[0] == "administrative_area_level_1") {
    //                             address_state = address_component.long_name;
    //                         } else if (address_component.types[0] == "country") {
    //                             address_country = address_component.long_name;
    //                         } else if (address_component.types[0] == "street_number") {
    //                             address_street = address_component.long_name;
    //                         } else if (address_component.types[0] == "route") {
    //                             address_street2 = address_component.long_name;
    //                         } else if (address_component.types[0] == "political") {
    //                             address_street3 = address_component.long_name;
    //                         }
    //                     });

    //                     address_lat=results[0].geometry.location.lat();
    //                     address_lng=results[0].geometry.location.lng();

    //                     /*setCookie('address_name1',address_name1,365);
    //                     setCookie('address_name2',address_name2,365);
    //                     setCookie('address_name',address_name,365);
    //                     setCookie('address_lat',address_lat,365);
    //                     setCookie('address_lng',address_lng,365);
    //                     setCookie('address_zip',address_zip,365);
    //                     setCookie('address_city',address_city,365);
    //                     setCookie('address_state',address_state,365);
    //                     setCookie('address_country',address_country,365);*/

    //                     $("#address_lat").val(address_lat);
    //                     $("#address_lng").val(address_lng);

    //                     if(results[0].formatted_address){
    //                         $("#address_line1").val(results[0].formatted_address);
    //                     }else{
    //                         $("#address_line1").val(address_street + ", " + address_street2);
    //                     }
    //                     $("#address_line2").val(address_street3);
    //                     $("#address_city").val(address_city);
    //                     $("#address_country").val(address_country);
    //                     $("#address_zipcode").val(address_zip);
    //                 }

    //             }

    //         });
    //         try {
    //         } catch (err) {

    //         }

    //     }, function () {

    //     });


    // }

    function changeNote() {
        var addnote = $("#add-note").val();
        $.ajax({

            type: 'POST',

            url: "<?php echo route('add-cart-note'); ?>",

            data: { _token: '<?php echo csrf_token() ?>', addnote: addnote },

            success: function (data) {

            }

        });

    }

    if (!document.getElementById('checkout-log')) {
        var logDiv = document.createElement('div');
        logDiv.id = 'checkout-log';
        logDiv.style = 'background:#fffbe6;color:#b36b00;padding:10px;margin:10px 0;display:none;font-size:16px;border:1px solid #ffe58f;border-radius:4px;';
        var container = document.querySelector('.siddhi-checkout') || document.body;
        container.insertBefore(logDiv, container.firstChild);
    }
    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    function showCheckoutLog(msg) {
        var logDiv = document.getElementById('checkout-log');
        if (logDiv) {
            logDiv.style.display = 'block';
            logDiv.innerHTML = msg;
        }
    }

</script>