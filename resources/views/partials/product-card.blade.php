<div class="col">
    <article class="product-card h-100">
        <a class="product-image-link" href="{{ route('product-services.show', ['slug' => $productService->slug]) }}"
            tabindex="-1" aria-hidden="true">
            <img class="product-image {{ $productService->slug === 'mybca' ? 'product-image--app' : '' }} {{ $productService->slug === 'tabunganku' ? 'product-image--tabunganku' : '' }}" src="{{ asset(str_starts_with($productService->image, 'images/') ? $productService->image : 'storage/' . $productService->image) }}" alt=""
                width="720" height="540" loading="lazy" decoding="async">
        </a>
        <div class="product-card-body">
            <p class="category-label">{{ $productService->category }}</p>
            <h3 class="h5 product-name"><a href="{{ route('product-services.show', ['slug' => $productService->slug]) }}">{{ $productService->name }}</a></h3>
            <p class="product-summary">{{ $productService->short_description }}</p>
            <a class="text-link mt-auto" href="{{ route('product-services.show', ['slug' => $productService->slug]) }}">
                Lihat detail <span class="visually-hidden">{{ $productService->name }}</span><span aria-hidden="true">→</span>
            </a>
        </div>
    </article>
</div>
