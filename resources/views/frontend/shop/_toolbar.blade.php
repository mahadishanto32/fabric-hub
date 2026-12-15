{{-- Search + sort bar. Expects $products. Hidden inputs keep the other active filters. --}}
<form method="GET" class="shop-toolbar" action="{{ url()->current() }}">
  @foreach(($keep ?? []) as $k => $v)
    @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
  @endforeach
  <input type="search" name="q" value="{{ request('q') }}" placeholder="Search fabrics" aria-label="Search fabrics">
  <input type="number" name="min" min="0" value="{{ request('min') }}" placeholder="Min BDT" aria-label="Minimum price">
  <input type="number" name="max" min="0" value="{{ request('max') }}" placeholder="Max BDT" aria-label="Maximum price">
  <select name="sort" aria-label="Sort by" onchange="this.form.submit()">
    <option value="">Default order</option>
    <option value="latest"     @selected(request('sort') === 'latest')>Newest</option>
    <option value="price_asc"  @selected(request('sort') === 'price_asc')>Price: low to high</option>
    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
    <option value="name_asc"   @selected(request('sort') === 'name_asc')>Name: A to Z</option>
  </select>
  <label class="shop-check"><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) onchange="this.form.submit()"> In stock only</label>
  <button type="submit" class="btn-pc btn-pc-sm">Apply</button>
</form>
<p class="shop-count">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('fabric', $products->total()) }} found</p>