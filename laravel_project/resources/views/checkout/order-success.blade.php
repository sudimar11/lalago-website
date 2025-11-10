@include('layouts.app')

@include('layouts.header')

<div class="siddhi-checkout">
    <div class="container position-relative">
        <div class="py-5 row">
            <div class="col-md-12 mb-3">
                <div class="py-5 linus-coming-soon d-flex justify-content-center align-items-center">
                    <div class="col-md-6">
                        <div class="text-center pb-3">
                            <h1 class="font-weight-bold">{{trans('lang.your_order_has_been_successful')}}</h1>
                            <p>Check your order status in <a href="{{route('my_order')}}" class="font-weight-bold text-decoration-none text-primary">My Orders</a> about next steps information.</p>
                        </div>

                        <div class="bg-white rounded text-center p-4 shadow-sm">
                            <h1 class="display-1 mb-4">🎉</h1>
                            <h6 class="font-weight-bold mb-2">{{trans('lang.preparing_your_order')}}</h6>
                            <p class="small text-muted">{{trans('lang.your_order_will_be_prepared_and_will_come_soon')}}</p>
                            
                            <a href="{{route('my_order')}}" class="btn rounded btn-primary btn-lg btn-block mb-2">{{trans('lang.view_order')}}</a>
                            <a href="{{url('/')}}" class="btn rounded btn-outline-secondary btn-lg btn-block">{{trans('lang.back_to_home')}}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

@include('layouts.nav')

<style>
.linus-coming-soon {
    min-height: 60vh;
}
.display-1 {
    font-size: 6rem;
    line-height: 1;
}
</style>

