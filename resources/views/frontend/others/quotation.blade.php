@extends('frontend.layouts.app')

@section('title', 'Request a Fabric Quote | PC Fabric Hub')
@section('meta_description', 'Request wholesale pricing for plain polyester, mesh and jacquard fabrics. Get per-Kg quotation within one business day.')

@push('styles')
<style>
  .quote-page{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:var(--pc-s-6);align-items:start}
  .quote-form-card{background:var(--pc-surface);border:1px solid var(--pc-line-soft);border-radius:var(--pc-r-lg);padding:var(--pc-s-6)}
  .quote-form-card h2{font-size:var(--pc-fs-lg);margin-bottom:.3rem}
  .quote-form-card>p{color:var(--pc-muted);font-size:var(--pc-fs-sm);margin-bottom:var(--pc-s-5)}
  .quote-row{display:grid;grid-template-columns:1fr 1fr;gap:var(--pc-s-3)}
  .quote-row-3{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:var(--pc-s-3)}
  .quote-side{display:grid;gap:var(--pc-s-4)}
  .quote-note{background:var(--pc-surface-alt);border-radius:var(--pc-r-lg);padding:var(--pc-s-5)}
  .quote-note h3{font-size:var(--pc-fs-base);margin-bottom:var(--pc-s-3);display:flex;align-items:center;gap:.5rem}
  .quote-note h3 i{color:var(--pc-accent-600)}
  .quote-note ul{display:grid;gap:.6rem}
  .quote-note li{display:flex;gap:.55rem;align-items:flex-start;font-size:var(--pc-fs-sm);color:var(--pc-body)}
  .quote-note li i{color:var(--pc-success);margin-top:.15rem;flex:0 0 auto}
  .quote-process{list-style:none;counter-reset:step;display:grid;gap:var(--pc-s-3);margin:0;padding:0}
  .quote-process li{counter-increment:step;display:flex;gap:.75rem;align-items:flex-start;font-size:var(--pc-fs-sm);color:var(--pc-body)}
  .quote-process li::before{
    content:counter(step);flex:0 0 auto;width:26px;height:26px;border-radius:50%;
    background:var(--pc-brand);color:#fff;display:grid;place-items:center;font-size:var(--pc-fs-xs);font-weight:700;
  }
  .quote-process strong{display:block;color:var(--pc-ink)}
  @media (max-width:991.98px){.quote-page{grid-template-columns:1fr}}
  @media (max-width:575.98px){.quote-row,.quote-row-3{grid-template-columns:1fr}.quote-form-card{padding:var(--pc-s-4)}}
</style>
@endpush

@section('content')

<section class="page-hero">
  <div class="container-xxl">
    <nav class="breadcrumb-pc" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <i class="bi bi-chevron-right"></i>
      <span class="current">Request Quote</span>
    </nav>
    <h1>Request a fabric quotation</h1>
    <p>Tell us what you need. We reply with per-Kg pricing, availability and a delivery estimate within one business day.</p>
  </div>
</section>

<div class="container-xxl page-body">
  <div class="quote-page">

    {{-- ============ SIDEBAR ============ --}}
    <aside class="quote-side">
      <div class="quote-note">
        <h3><i class="bi bi-info-circle-fill"></i> What happens next</h3>
        <ol class="quote-process">
          <li><span><strong>You send the request</strong>Fabric, quantity and deadline.</span></li>
          <li><span><strong>We price it</strong>Per-Kg rate with volume tiers.</span></li>
          <li><span><strong>You confirm</strong>By phone, bKash or Nagad.</span></li>
          <li><span><strong>We deliver</strong>Dhaka next day, nationwide in 2&ndash;4 days.</span></li>
        </ol>
      </div>

      <div class="quote-note">
        <h3><i class="bi bi-check2-circle"></i> What we include</h3>
        <ul>
          <li><i class="bi bi-check2"></i><span>Price per kilogram, VAT shown separately</span></li>
          <li><i class="bi bi-check2"></i><span>Current stock and lot availability</span></li>
          <li><i class="bi bi-check2"></i><span>GSM and colour options in stock</span></li>
          <li><i class="bi bi-check2"></i><span>Delivery cost and timing</span></li>
        </ul>
      </div>

      <div class="quote-note">
        <h3><i class="bi bi-headset"></i> Prefer to talk?</h3>
        <ul>
          <li><i class="bi bi-telephone"></i><span><a href="tel:{{ $site['phone_link'] }}" class="text-reset">{{ $site['phone'] }}</a></span></li>
          <li><i class="bi bi-envelope"></i><span><a href="mailto:{{ $site['email'] }}" class="text-reset">{{ $site['email'] }}</a></span></li>
        </ul>
      </div>
    </aside>

    {{-- ============ FORM ============ --}}
    <div>
      <form class="quote-form-card" method="POST" action="{{ route('quotation.store') }}" data-validate novalidate>
        @csrf
        <h2>Your request</h2>
        <p>Fields marked with an asterisk are required.</p>

        @if(session('quote_sent'))
          <div class="alert-pc alert-success"><i class="bi bi-check-circle-fill"></i><div>{{ session('quote_sent') }}</div></div>
        @endif

        @if($errors->any())
          <div class="alert-pc alert-danger"><i class="bi bi-exclamation-triangle-fill"></i><div>
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
          </div></div>
        @endif

        <div class="quote-row">
          <div class="form-field">
            <label for="qName">Full Name <span class="req">*</span></label>
            <input type="text" id="qName" name="name" value="{{ old('name') }}" class="form-control-pc @error('name') is-invalid @enderror" placeholder="e.g. Rafiqul Islam" required>
            @error('name')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
          <div class="form-field">
            <label for="qPhone">Mobile Number <span class="req">*</span></label>
            <input type="tel" id="qPhone" name="phone" value="{{ old('phone') }}" class="form-control-pc @error('phone') is-invalid @enderror" placeholder="01XXXXXXXXX" inputmode="tel" required>
            @error('phone')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="quote-row">
          <div class="form-field">
            <label for="qEmail">Email Address</label>
            <input type="email" id="qEmail" name="email" value="{{ old('email') }}" class="form-control-pc @error('email') is-invalid @enderror" placeholder="you@company.com">
            @error('email')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
          <div class="form-field">
            <label for="qCompany">Company / Factory</label>
            <input type="text" id="qCompany" name="company" value="{{ old('company') }}" class="form-control-pc @error('company') is-invalid @enderror" placeholder="Your business name">
            @error('company')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="quote-row-3">
          <div class="form-field">
            <label for="qCategory">Fabric Category</label>
            <select id="qCategory" name="category_id" class="form-select-pc">
              <option value="">Not sure yet</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-field">
            <label for="qQty">Quantity <span class="req">*</span></label>
            <input type="number" id="qQty" name="quantity" value="{{ old('quantity') }}" class="form-control-pc @error('quantity') is-invalid @enderror" min="1" step="0.5" placeholder="e.g. 500" required>
            @error('quantity')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
          <div class="form-field">
            <label for="qUnit">Unit <span class="req">*</span></label>
            <select id="qUnit" name="unit" class="form-select-pc @error('unit') is-invalid @enderror" required>
              <option value="kg" @selected(old('unit', 'kg') === 'kg')>Kilogram</option>
              <option value="metre" @selected(old('unit') === 'metre')>Metre</option>
              <option value="piece" @selected(old('unit') === 'piece')>Piece</option>
            </select>
            @error('unit')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-field">
          <label for="qDeadline">Delivery Deadline</label>
          <input type="date" id="qDeadline" name="deadline" value="{{ old('deadline') }}" class="form-control-pc @error('deadline') is-invalid @enderror" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
          @error('deadline')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
          <label for="qMessage">Additional Details</label>
          <textarea id="qMessage" name="message" rows="4" class="form-control-pc @error('message') is-invalid @enderror" placeholder="Colour, GSM, width, delivery city or any other requirement...">{{ old('message') }}</textarea>
          @error('message')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-pc btn-lg btn-block">
          <i class="bi bi-send"></i> Send Quotation Request
        </button>
      </form>
    </div>

  </div>
</div>
@endsection
