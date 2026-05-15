<div class="cart-sidebar border border-gray-100 rounded-8 px-24 py-40">
    <h6 class="text-xl mb-32">Cart Totals</h6>
    <div class="bg-color-three rounded-8 p-24">
      @php
          // Get normalized checkout values, defaulting to cart subtotal if not set
          $checkout = Session::get('checkout', ['subtotal' => Cart::instance('cart')->subtotal(), 'delivery_fee' => '0.00', 'total' => Cart::instance('cart')->subtotal()]);
          $deliveryFee = $checkout['delivery_fee'];
          $finalTotal = $checkout['total'];
      @endphp
      @if(Session::has('discounts'))
            <div class="mb-32 flex-between gap-8">
                <span class="text-gray-900 font-heading-two text-xl fw-semibold">Discount: ({{Session::get('coupon')['code']}})</span>
                <span class="text-gray-900 font-heading-two text-md fw-bold">원{{Session::get('discounts')['discount']}}</span>
            </div>
            <div class="mb-32 flex-between gap-8">
                <span class="text-gray-900 font-heading-two text-xl fw-semibold">Subtotal</span>
                <span class="text-gray-900 font-heading-two text-md fw-bold">원{{Cart::instance('cart')->subTotal()}}</span>
            </div>
      @else
        <div class="mb-32 flex-between gap-8">
            <span class="text-gray-900 font-heading-two">Subtotal</span>
            <span class="text-gray-900 fw-semibold">원{{Cart::instance('cart')->subTotal()}}</span>
        </div>
      @endif
      {{-- DELIVERY FEE SECTION --}}
        <div class="mb-32 flex-between gap-8">
            <span class="text-gray-900 font-heading-two">Delivery Fee</span>
            <span class="text-gray-900 fw-semibold">
                @if(floatval($deliveryFee) > 0)
                    원{{ number_format(floatval($deliveryFee), 0) }}
                @else
                    Free
                @endif
            </span>
        </div>
    </div>  
    <div class="bg-color-three rounded-8 p-24 mt-24">
        <div class="flex-between gap-8">
            <span class="text-gray-900 text-xl fw-semibold">Total</span>
            <span class="text-gray-900 text-xl fw-semibold">원{{ number_format(floatval($finalTotal), 0) }}</span>
        </div>
    </div>
    <a href="{{route('cart.checkout')}}" class="btn btn-main mt-40 py-18 w-100 rounded-8 {{ $hasOutOfStock ? 'disabled opacity-50 cursor-not-allowed' : '' }}" @if($hasOutOfStock) onclick="return false;" @endif>Proceed to checkout</a>
    @if($hasOutOfStock)
        <p class="text-danger mt-2 text-center fw-semibold">
            Some items are out of stock. Please remove them to proceed.
        </p>
    @endif
</div>
