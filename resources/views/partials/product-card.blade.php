<div class="card product-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="position-relative">
        <a href="{{ route('catalog.show', $product->slug) }}">
            <img src="{{ $product->image_url }}"
                 class="card-img-top"
                 alt="{{ $product->name }}"
                 style="height: 200px; object-fit: cover;">
        </a>

        @if($product->has_discount)
            <span class="position-absolute top-0 start-0 m-2 px-2 py-1 rounded-pill bg-success text-white fw-bold" style="font-size:0.75rem;">
                -{{ $product->discount_percentage }}%
            </span>
        @endif

        @auth
            <button type="button"
                    onclick="toggleWishlist({{ $product->id }})"
                    class="btn btn-light btn-sm position-absolute top-0 end-0 m-2 rounded-circle shadow-sm wishlist-btn-{{ $product->id }}"
                    style="width:32px; height:32px; display:flex; align-items:center; justify-content:center;">
                <i class="bi {{ auth()->user()->hasInWishlist($product) ? 'bi-heart-fill text-danger' : 'bi-heart text-muted' }}"></i>
            </button>
        @endauth
    </div>

    <div class="card-body d-flex flex-column">
        <small class="text-muted mb-1">{{ $product->category->name }}</small>

        <h6 class="card-title mb-2">
            <a href="{{ route('catalog.show', $product->slug) }}"
               class="text-decoration-none text-dark stretched-link">
                {{ Str::limit($product->name, 40) }}
            </a>
        </h6>

        <div class="mt-auto d-flex align-items-baseline gap-2">
            @if($product->has_discount)
                <small class="text-muted text-decoration-line-through">
                    {{ $product->formatted_original_price }}
                </small>
            @endif
            <div class="fw-bold text-success fs-6">
                {{ $product->formatted_price }}
            </div>
        </div>

        @if($product->stock <= 5 && $product->stock > 0)
            <small class="text-warning mt-2 d-block">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Stok tinggal {{ $product->stock }}
            </small>
        @elseif($product->stock == 0)
            <small class="text-danger mt-2 d-block">
                <i class="bi bi-x-circle-fill"></i> Stok Habis
            </small>
        @endif
    </div>

    <div class="card-footer bg-white border-0 pt-2">
        <form action="{{ route('cart.add') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit"
                    class="btn w-100 text-white fw-bold"
                    style="background: linear-gradient(135deg, #16a34a, #0f766e);"
                    @if($product->stock == 0) disabled @endif>
                <i class="bi bi-cart-plus me-1"></i>
                @if($product->stock == 0)
                    Stok Habis
                @else
                    Tambah Keranjang
                @endif
            </button>
        </form>
    </div>
</div>
