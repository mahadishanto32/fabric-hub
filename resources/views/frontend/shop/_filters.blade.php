{{--
  Shop listing filters (sidebar / mobile drawer).

  Expects $categories, $materials and the active ones. The form posts back to the
  current URL so it works on /shop, /category/{slug} and /material/{slug} alike.

  $activeCategory / $activeMaterial may be named differently per page, so the
  partial normalises them. It also needs to know whether the current page is
  already scoped to a category or material so it does not offer a link that
  would escape that scope.
--}}
@php
  $currentUrl = url()->current();
  $activeColor = trim((string) request('colour'));
  $activeGsm   = trim((string) request('gsm'));

  // Normalise the active entities across the three page types.
  $activeCategory ??= $category ?? null;
  $activeMaterial ??= $material ?? null;

  // On /category/{slug} the page itself is scoped to one category, so the
  // category list is offered as cross-links instead of in-page filters.
  $categoryIsScope  = isset($category) && $category->id === $activeCategory?->id;
  $materialIsScope  = isset($material) && $material->id === $activeMaterial?->id;

  $baseQuery = request()->except(['page', 'category', 'material']);
@endphp

<div class="filter-panel" id="filterPanel">
  <form method="GET" action="{{ $currentUrl }}" class="filter-form">

    {{-- Preserve filters that belong to other panels --}}
    @if($categoryIsScope && ! $materialIsScope)
      <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
    @endif
    @if($materialIsScope && ! $categoryIsScope)
      <input type="hidden" name="material" value="{{ $activeMaterial->slug }}">
    @endif

    {{-- ---------- Categories --}}
    @if(! $categoryIsScope)
      <div class="filter-block">
        <h3 class="filter-title">Fabric Category</h3>
        <ul class="filter-list">
          <li>
            <a href="{{ route('shop.index', $baseQuery) }}"
               class="filter-link {{ $activeCategory ? '' : 'active' }}">
              <span>All Categories</span>
            </a>
          </li>
          @foreach($categories as $cat)
            <li>
              <a href="{{ route('shop.index', array_merge($baseQuery, ['category' => $cat->slug])) }}"
                 class="filter-link {{ $activeCategory?->id === $cat->id ? 'active' : '' }}">
                <span>{{ $cat->name }}</span>
                @if(isset($cat->product_count))<span class="filter-count">{{ $cat->product_count }}</span>@endif
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- ---------- Materials --}}
    @if(! $materialIsScope)
      <div class="filter-block">
        <h3 class="filter-title">Material</h3>
        <ul class="filter-list">
          <li>
            <a href="{{ route('shop.index', $baseQuery) }}"
               class="filter-link {{ $activeMaterial ? '' : 'active' }}">
              <span>All Materials</span>
            </a>
          </li>
          @foreach($materials as $mat)
            <li>
              <a href="{{ route('shop.index', array_merge($baseQuery, ['material' => $mat->slug])) }}"
                 class="filter-link {{ $activeMaterial?->id === $mat->id ? 'active' : '' }}">
                <span>{{ $mat->name }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- ---------- Price range --}}
    <div class="filter-block">
      <h3 class="filter-title">Price Range (BDT / Kg)</h3>
      <div class="filter-price">
        <label class="visually-hidden" for="minPrice">Minimum price</label>
        <input type="number" id="minPrice" name="min" min="0" value="{{ request('min') }}" placeholder="Min">
        <span aria-hidden="true">&ndash;</span>
        <label class="visually-hidden" for="maxPrice">Maximum price</label>
        <input type="number" id="maxPrice" name="max" min="0" value="{{ request('max') }}" placeholder="Max">
      </div>
    </div>

    {{-- ---------- Attribute filters (Colour, GSM) --}}
    <div class="filter-block">
      <h3 class="filter-title">Colour</h3>
      <div class="filter-swatches">
        @foreach([
          'Red' => '#ff0000', 'Black' => '#000000', 'White' => '#ffffff', 'Blue' => '#0011ff',
        ] as $colourName => $hex)
          <a href="{{ request()->fullUrlWithQuery(['colour' => $activeColor === $colourName ? null : $colourName, 'page' => null]) }}"
             class="filter-swatch {{ $activeColor === $colourName ? 'active' : '' }}"
             style="--swatch:{{ $hex }}" title="{{ $colourName }}" aria-label="{{ $colourName }}">
            <span aria-hidden="true"></span>
          </a>
        @endforeach
      </div>
      @if($activeColor)
        <a href="{{ request()->fullUrlWithQuery(['colour' => null, 'page' => null]) }}" class="filter-clear">
          <i class="bi bi-x-circle"></i> Clear colour
        </a>
      @endif
    </div>

    <div class="filter-block">
      <h3 class="filter-title">GSM (Weight)</h3>
      <ul class="filter-list filter-list-inline">
        @foreach(['160', '170', '180'] as $gsm)
          <li>
            <a href="{{ request()->fullUrlWithQuery(['gsm' => $activeGsm === $gsm ? null : $gsm, 'page' => null]) }}"
               class="filter-chip {{ $activeGsm === $gsm ? 'active' : '' }}">{{ $gsm }}</a>
          </li>
        @endforeach
      </ul>
      @if($activeGsm)
        <a href="{{ request()->fullUrlWithQuery(['gsm' => null, 'page' => null]) }}" class="filter-clear">
          <i class="bi bi-x-circle"></i> Clear GSM
        </a>
      @endif
    </div>

    {{-- ---------- Availability --}}
    <div class="filter-block">
      <h3 class="filter-title">Availability</h3>
      <label class="filter-check">
        <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))>
        <span>In stock only</span>
      </label>
    </div>

    <button type="submit" class="btn-pc btn-block btn-sm">
      <i class="bi bi-funnel"></i> Apply Filters
    </button>

    <a href="{{ $currentUrl }}" class="btn-pc-outline btn-block btn-sm mt-2">Reset</a>
  </form>
</div>
