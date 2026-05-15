@php
    $product = $item->model;
    $OutOfStock = ($product->quantity <= 0 || $product->stock_status === 'outstock');
    $ratings = $item->model->reviews->pluck('rating')->toArray();
    $medianRating = 0;
    if (count($ratings) > 0) {
        sort($ratings);
        $count = count($ratings);
        $middle = floor(($count - 1) / 2);
        if ($count % 2) {
            $medianRating = $ratings[$middle];
        } else {
            $lowMiddle = $ratings[$middle];
            $highMiddle = $ratings[$middle + 1];
            $medianRating = ($lowMiddle + $highMiddle) / 2;
        }
    }
@endphp
<tr>
    <td>
      <form method="POST" action="{{route('cart.item.remove',['rowId'=>$item->rowId])}}" id="remove-item-{{$item->id}}">
      @csrf
      @method('DELETE')
        <button type="submit" class="remove-tr-btn flex-align gap-12 hover-text-danger-600">
            <i class="ph ph-x-circle text-2xl d-flex"></i>
            Remove
        </button>
      </form> 
    </td>
    <td>
        <div class="table-product d-flex align-items-center gap-24">
            <a href="{{ route('shop.product.details', ['product_slug' => $item->model->slug]) }}" class="table-product__thumb border border-gray-100 rounded-8 flex-center ">
                <img src="{{asset('uploads/products/thumbnails')}}/{{$item->model->image}}" alt="">
            </a>
            <div class="table-product__content text-start">
                <h6 class="title text-lg fw-semibold mb-8">
                    <a href="{{ route('shop.product.details', ['product_slug' => $item->model->slug]) }}" class="link text-line-2" tabindex="0">{{$item->name}}</a>
                </h6>
                <div class="flex-align gap-16 mb-16">
                    <div class="flex-align gap-6">
                        <span class="text-md fw-medium text-warning-600 d-flex"><i class="ph-fill ph-star"></i></span>
                        <span class="text-md fw-semibold text-gray-900">{{ $medianRating }}</span>
                    </div>
                    <span class="text-sm fw-medium text-gray-200">|</span>
                    <span class="text-neutral-600 text-sm">{{ $item->model->reviews->count() }} Reviews</span>
                </div>
                @if($OutOfStock)
                    <span class="badge bg-danger text-white px-2 py-1 rounded-4">Out of stock</span>
                @else
                    <span class="text-white bg-success text-sm px-2 py-1 rounded-4">In stock</span>
                @endif
            </div>
        </div>
    </td>
    <td>
        <span class="text-lg h6 mb-0 fw-semibold">원{{$item->price}}</span>
    </td>
    <td>
        <div class="d-flex rounded-4 overflow-hidden">
            <form method="POST" action="{{route('cart.qty.update',['rowId'=>$item->rowId])}}" class="qty-update-form d-flex " id="update-qty-{{$item->rowId}}">
            @csrf
            @method('PUT')
            <button type="button" class="qty-control__reduce quantity__minus border border-end border-gray-100 flex-shrink-0 h-48 w-48 text-neutral-600 flex-center hover-bg-main-600 hover-text-white" data-rowid="{{$item->rowId}}">
                <i class="ph ph-minus"></i>
            </button>
            <input type="number" name="qty_{{$item->rowId}}" id="qty-input-{{$item->rowId}}" class="quantity__input flex-grow-1 border border-gray-100 border-start-0 border-end-0 text-center w-32 px-4" value="{{$item->qty}}" min="1" max="{{$product->quantity}}" data-rowid="{{$item->rowId}}" data-maxqty="{{$product->quantity}}">
            <button type="button" class="qty-control__increase quantity__plus border border-end border-gray-100 flex-shrink-0 h-48 w-48 text-neutral-600 flex-center hover-bg-main-600 hover-text-white" data-rowid="{{$item->rowId}}">
                <i class="ph ph-plus"></i>
            </button>
            </form>
        </div>
    </td>
</tr>
