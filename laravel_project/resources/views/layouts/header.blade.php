<meta name="csrf-token" content="{{ csrf_token() }}"/>
<header class="section-header">
    <?php
    if (Session::get('takeawayOption') == 'true' || Session::get('takeawayOption') == true) {
        $takeaway_options = true;
    } else {
        $takeaway_options = false;
    }
    ?>
    <script>
        <?php if($takeaway_options){ ?>
        var takeaway_options = true;
        <?php }else{ ?>
        var takeaway_options = false;
        <?php } ?>

        function takeAwayOnOff(takeAway) {
            var check_val;
            if (takeaway_options == true) {
                if (takeAway.checked == false) {

                    let isExecuted = confirm("If you select take away option then it will empty cart. are you sure want to do ?");
                    if (isExecuted) {
                    } else {
                        return false;
                    }
                } else {
                    let isExecuted = confirm("If you select take away option then it will empty cart. are you sure want to do ?");
                    if (isExecuted) {
                    } else {
                        return false;
                    }

                }
            }
            if (takeAway.checked == true) {
                check_val = true;
                takeaway_options = true;
            } else {
                check_val = false;
                takeaway_options = false;
            }

            $.ajax({
                type: 'POST',
                url: 'takeaway',
                data: {
                    takeawayOption: check_val,
                    "_token": "{{ csrf_token() }}",
                },
                success: function (result) {
                    result = $.parseJSON(result);
                    console.log(result.data);
                    location.reload();
                }
            });
        }

        // Function to update cart badge
        function updateCartBadge() {
            $.ajax({
                type: 'GET',
                url: '{{ route("get-cart-count") }}',
                success: function (response) {
                    var count = response.count || 0;
                    var badge = $('#cart-badge');
                    var badgeMobile = $('#cart-badge-mobile');
                    if (count > 0) {
                        badge.text(count);
                        badge.show();
                        badgeMobile.text(count);
                        badgeMobile.show();
                    } else {
                        badge.hide();
                        badgeMobile.hide();
                    }
                }
            });
        }

        // Update cart badge on page load
        $(document).ready(function() {
            updateCartBadge();
        });
    </script>
    <section class="header-main shadow-sm bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2">
                    <a href="{{url('/')}}" class="brand-wrap mb-0">
                        <img alt="#" class="img-fluid" src="{{asset('img/logo_web.png')}}" id="logo_web">
                    </a>
                </div>
                <div class="col-3 d-flex align-items-center m-none head-search">
                    <div class="dropdown ml-4">
                        <a class="text-dark dropdown-toggle d-flex align-items-center p-0" href="#" id="navbarDropdown"
                           role="button" aria-haspopup="true" aria-expanded="false">
                            <div class="head-loc" onclick="getCurrentLocation('reload')">
                                <i class="feather-map-pin mr-2 bg-light rounded-pill p-2 icofont-size"></i></div>
                            <div>
                                <input id="user_locationnew" type="text" size="50" class="pac-target-input">
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-7 header-right">
                    <div class="d-flex align-items-center justify-content-end pr-5">
                        <a href="{{url('search')}}" class="widget-header mr-4 text-dark">
                            <div class="icon d-flex align-items-center">
                                <i class="feather-search h6 mr-2 mb-0"></i> <span>{{trans('lang.search')}}</span>
                            </div>
                        </a>
                        @if(session('logged_in'))

                        @else

                        <a href="{{url('login')}}" class="widget-header mr-4 text-dark m-none">
                            <div class="icon d-flex align-items-center">
                                <i class="feather-user h6 mr-2 mb-0"></i> <span>{{trans('lang.signin')}}</span>
                            </div>
                        </a>
                        @endif
                        <div class="dropdown mr-4 m-none">
                            <a href="#" class="dropdown-toggle text-dark py-3 d-block" id="dropdownMenuButton"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                @if(session('logged_in'))

                                <a class="dropdown-item" href="{{url('profile')}}">{{trans('lang.my_account')}}</a>
                                <a class="dropdown-item"
                                   href="{{url('restaurants')}}">{{trans('lang.all_restaurants')}}</a>
                                <a class="dropdown-item" href="{{url('contact-us')}}">{{trans('lang.contact_us')}}</a>
                                <a class="dropdown-item" href="{{ route('terms') }}">{{trans('lang.terms_use')}}</a>
                                <a class="dropdown-item"
                                   href="{{ route('privacy') }}">{{trans('lang.privacy_policy')}}</a>
                                <!-- <a class="dropdown-item user-logout-btn" href="#" onclick="event.preventDefault(); ;">Logout</a> -->
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
									document.getElementById('logout-form').submit();">{{trans('lang.logout')}}</a>

                                @else
                                <a class="dropdown-item"
                                   href="{{url('restaurants')}}">{{trans('lang.all_restaurants')}}</a>
                                <a class="dropdown-item" href="{{url('contact-us')}}">{{trans('lang.contact_us')}}</a>
                                <a class="dropdown-item" href="{{ route('terms') }}">{{trans('lang.terms_use')}}</a>
                                <a class="dropdown-item"
                                   href="{{ route('privacy') }}">{{trans('lang.privacy_policy')}}</a>

                                @endif


                            </div>
                        </div>
                        <a href="{{url('/checkout')}}" class="widget-header mr-4 text-dark position-relative">
                            <div class="icon d-flex align-items-center">
                                <i class="feather-shopping-cart h6 mr-2 mb-0"></i> <span>{{trans('lang.cart')}}</span>
                                <span id="cart-badge" class="cart-badge" style="display: none;">0</span>
                            </div>
                        </a>
                        {{-- TAKEAWAY AND DELIVERY OPTION DISABLED --}}
                        <?php /*if (Session::get('takeawayOption') == "true") { ?>
                            <div class="icon d-flex align-items-center text-dark takeaway-div">
											<span class="takeaway-btn">
												<i class="fa fa-car h6 mr-1 mb-0"></i> <span> {{trans('lang.take_away')}} </span>
												<input type="checkbox" onclick="takeAwayOnOff(this)"
                                                       <?php if (Session::get('takeawayOption') == "true") { ?> checked <?php } ?>> <span
                                                        class="slider round"></span>
												</span>
                            </div>
                        <?php } else { ?>

                            <div class="icon d-flex align-items-center text-dark takeaway-div">
										<span class="takeaway-btn">
											<i class="fa fa-car h6 mr-1 mb-0"></i> <span> {{trans('lang.delivery')}} </span>
											<input type="checkbox" onclick="takeAwayOnOff(this)"> <span
                                                    class="slider round"></span>
											</span>
                            </div>
                        <?php }*/ ?>
                        <div style="visibility: hidden;"
                             class="language-list icon d-flex align-items-center text-dark ml-2"
                             id="language_dropdown_box">
                            <div class="language-select">
                                <i class="feather-globe"></i>
                            </div>
                            <div class="language-options">
                                <select class="form-control changeLang text-dark" id="language_dropdown">
                                </select>
                            </div>
                        </div>
                        <a class="toggle" href="#">
                            <span></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</header>
<div class="d-none">
    <div class="bg-primary d-flex align-items-center" style="padding: 12px 8px; flex-wrap: nowrap;">
        <a href="{{url('/')}}" class="mobile-logo brand-wrap mb-0" style="flex-shrink: 0; margin-right: 15px;">
            <img alt="#" class="img-fluid" src="{{asset('img/logo_web.png')}}" style="max-height: 35px;">
        </a>
        <div class="d-flex align-items-center" style="flex-shrink: 0; gap: 20px; flex: 1;">
            <a href="{{url('search')}}" class="text-white">
                <i class="feather-search" style="font-size: 18px;"></i>
            </a>
            <a href="{{url('/checkout')}}" class="text-white position-relative">
                <i class="feather-shopping-cart" style="font-size: 18px;"></i>
                <span id="cart-badge-mobile" class="cart-badge" style="display: none;">0</span>
            </a>
        </div>
        <a class="toggle togglew toggle-2" href="#" style="flex-shrink: 0; margin-left: 15px;"><span></span></a>
    </div>
</div>
