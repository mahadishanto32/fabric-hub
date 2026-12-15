@extends('frontend.layouts.app')

@section('title', 'Contact Us | PC Fabric Hub')
@section('meta_description', 'Contact PC Fabric Hub for wholesale knit fabric pricing, bulk orders and delivery information in Bangladesh.')

@push('styles')
<style>
  .contact-grid{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:var(--pc-s-6);align-items:start}
  .contact-cards{display:grid;gap:var(--pc-s-3);margin-bottom:var(--pc-s-5)}
  .contact-card{display:flex;gap:var(--pc-s-3);align-items:flex-start;padding:var(--pc-s-4);border:1px solid var(--pc-line-soft);border-radius:var(--pc-r-lg);background:var(--pc-surface);transition:var(--pc-t)}
  .contact-card:hover{border-color:var(--pc-accent);transform:translateY(-3px);box-shadow:var(--pc-shadow-sm)}
  .contact-card > i{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:var(--pc-accent-soft);color:var(--pc-accent-600);font-size:1.2rem;flex:0 0 auto}
  .contact-card strong{display:block;color:var(--pc-ink);font-size:var(--pc-fs-base);font-weight:600}
  .contact-card span{font-size:var(--pc-fs-sm);color:var(--pc-muted)}
  .contact-card a{color:var(--pc-brand);font-weight:600}
  .contact-card a:hover{text-decoration:underline}
  .contact-form{background:var(--pc-surface);border:1px solid var(--pc-line-soft);border-radius:var(--pc-r-lg);padding:var(--pc-s-6)}
  .contact-form h2{font-size:var(--pc-fs-lg);margin-bottom:var(--pc-s-2)}
  .contact-form>p{color:var(--pc-muted);font-size:var(--pc-fs-sm);margin-bottom:var(--pc-s-5)}
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:var(--pc-s-3)}
  .contact-map{border-radius:var(--pc-r-lg);overflow:hidden;margin-top:var(--pc-s-5);border:1px solid var(--pc-line-soft)}
  .contact-map iframe{width:100%;height:260px;border:0;display:block}
  .office-hours{margin-top:var(--pc-s-5);padding:var(--pc-s-4);background:var(--pc-surface-alt);border-radius:var(--pc-r-md)}
  .office-hours h3{font-size:var(--pc-fs-sm);margin-bottom:.6rem}
  .office-hours li{display:flex;justify-content:space-between;font-size:var(--pc-fs-sm);padding:.3rem 0;color:var(--pc-body)}
  .office-hours li span:last-child{color:var(--pc-muted)}
  @media (max-width:991.98px){.contact-grid{grid-template-columns:1fr}}
  @media (max-width:575.98px){.form-row{grid-template-columns:1fr}.contact-form{padding:var(--pc-s-4)}}
</style>
@endpush

@section('content')

<section class="page-hero">
  <div class="container-xxl">
    <nav class="breadcrumb-pc" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <i class="bi bi-chevron-right"></i>
      <span class="current">Contact</span>
    </nav>
    <h1>Get in touch</h1>
    <p>Questions about GSM, pricing, minimum order quantities or delivery? Send us a message and we will reply within one business day.</p>
  </div>
</section>

<div class="container-xxl page-body">
  <div class="contact-grid">

    {{-- ============ CONTACT DETAILS ============ --}}
    <div>
      <div class="contact-cards">
        <div class="contact-card">
          <i class="bi bi-geo-alt-fill"></i>
          <div>
            <strong>Our Location</strong>
            <span>{{ $site['address'] }}, Bangladesh</span>
          </div>
        </div>
        <div class="contact-card">
          <i class="bi bi-telephone-fill"></i>
          <div>
            <strong>Call Us</strong>
            <a href="tel:{{ $site['phone_link'] }}">{{ $site['phone'] }}</a>
          </div>
        </div>
        <div class="contact-card">
          <i class="bi bi-envelope-fill"></i>
          <div>
            <strong>Email Us</strong>
            <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
          </div>
        </div>
        <div class="contact-card">
          <i class="bi bi-file-earmark-text-fill"></i>
          <div>
            <strong>Need a Bulk Quote?</strong>
            <a href="{{ route('quotation.create') }}">Request a quotation &rarr;</a>
          </div>
        </div>
      </div>

      <div class="office-hours">
        <h3>Business Hours</h3>
        <ul>
          <li><span>Saturday &ndash; Thursday</span><span>9:00 AM &ndash; 7:00 PM</span></li>
          <li><span>Friday</span><span>By appointment</span></li>
        </ul>
      </div>

      <div class="contact-map">
        <iframe
          title="PC Fabric Hub location on the map"
          src="https://www.google.com/maps?q=Dhaka,Bangladesh&output=embed"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>

    {{-- ============ FORM ============ --}}
    <div>
      <form class="contact-form" method="POST" action="{{ route('contact.store') }}" data-validate novalidate>
        @csrf
        <h2>Send us a message</h2>
        <p>Fill in the form and our team will get back to you shortly.</p>

        @if(session('contact_sent'))
          <div class="alert-pc alert-success"><i class="bi bi-check-circle-fill"></i><div>{{ session('contact_sent') }}</div></div>
        @endif

        @if($errors->any())
          <div class="alert-pc alert-danger"><i class="bi bi-exclamation-triangle-fill"></i><div>
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
          </div></div>
        @endif

        <div class="form-row">
          <div class="form-field">
            <label for="cName">Your Name <span class="req">*</span></label>
            <input type="text" id="cName" name="name" value="{{ old('name') }}" class="form-control-pc @error('name') is-invalid @enderror" placeholder="e.g. Rafiqul Islam" required>
            @error('name')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
          <div class="form-field">
            <label for="cPhone">Mobile Number <span class="req">*</span></label>
            <input type="tel" id="cPhone" name="phone" value="{{ old('phone') }}" class="form-control-pc @error('phone') is-invalid @enderror" placeholder="01XXXXXXXXX" inputmode="tel" required>
            @error('phone')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-row">
          <div class="form-field">
            <label for="cEmail">Email Address</label>
            <input type="email" id="cEmail" name="email" value="{{ old('email') }}" class="form-control-pc @error('email') is-invalid @enderror" placeholder="you@company.com">
            @error('email')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
          <div class="form-field">
            <label for="cSubject">Subject <span class="req">*</span></label>
            <select id="cSubject" name="subject" class="form-select-pc @error('subject') is-invalid @enderror" required>
              <option value="">Choose a topic</option>
              <option value="Bulk Order Inquiry" @selected(old('subject') === 'Bulk Order Inquiry')>Bulk Order Inquiry</option>
              <option value="Price Quotation" @selected(old('subject') === 'Price Quotation')>Price Quotation</option>
              <option value="Delivery &amp; Stock" @selected(old('subject') === 'Delivery & Stock')>Delivery &amp; Stock</option>
              <option value="Fabric Quality" @selected(old('subject') === 'Fabric Quality')>Fabric Quality</option>
              <option value="Other" @selected(old('subject') === 'Other')>Other</option>
            </select>
            @error('subject')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="form-field">
          <label for="cMessage">Your Message <span class="req">*</span></label>
          <textarea id="cMessage" name="message" rows="5" class="form-control-pc @error('message') is-invalid @enderror" placeholder="Tell us the fabric, quantity and your delivery deadline..." required>{{ old('message') }}</textarea>
          @error('message')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-pc btn-lg btn-block">
          <i class="bi bi-send"></i> Send Message
        </button>
      </form>
    </div>

  </div>
</div>
@endsection
