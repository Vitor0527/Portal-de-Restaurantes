<article class="card">
    @if($restaurant->image_url)
        <img class="card-image" src="{{ $restaurant->image_url }}" alt="{{ $restaurant->name }}" loading="lazy">
    @else
        <div class="image-placeholder" aria-label="Sem fotografia">À mesa</div>
    @endif
    <div class="card-body">
        <p class="eyebrow">{{ $restaurant->category->name }} · {{ $restaurant->city }}</p>
        <h2><a href="{{ route('restaurants.show', $restaurant) }}">{{ $restaurant->name }}</a></h2>
        <p>{{ Str::limit($restaurant->description, 110) }}</p>
        <p class="price-tag" aria-label="Nível de preço {{ $restaurant->price_range }} de 4">{{ str_repeat('€', $restaurant->price_range) }}</p>
    </div>
</article>
