<footer class="site-footer">
  <div class="container-xxl">
    <div class="footer-top">
      <div class="row g-5">

        <div class="col-lg-4 col-md-6">
          <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">PC</span>
            <span class="brand-text brand-text-light">
              <strong>{{ $site['name'] }}</strong>
              <small>{{ $site['tagline'] }}</small>
            </span>
          </a>
          <p class="footer-about">{{ $site['about_short'] }} Supplying garment factories, traders and wholesalers across Bangladesh with competitively priced knit fabrics.</p>
          <div class="d-flex gap-2">
            <a href="{{ $site['social']['facebook'] }}" class="social-btn" aria-label="Facebook" rel="noopener"><i class="bi bi-facebook"></i></a>
            <a href="{{ $site['social']['youtube'] }}" class="social-btn" aria-label="YouTube" rel="noopener"><i class="bi bi-youtube"></i></a>
            <a href="{{ $site['social']['linkedin'] }}" class="social-btn" aria-label="LinkedIn" rel="noopener"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-6 col-6">
          <h6 class="footer-title">Quick Links</h6>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('shop.index') }}">All Fabrics</a></li>
            <li><a href="{{ route('shop.index', ['sort' => 'latest']) }}">New Arrivals</a></li>
            <li><a href="{{ route('about.index') }}">About Us</a></li>
            <li><a href="{{ route('contact.index') }}">Contact</a></li>
            <li><a href="{{ route('quotation.create') }}">Request Quote</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-6 col-6">
          <h6 class="footer-title">Fabric Categories</h6>
          <ul class="footer-links">
            @forelse($navCategories->take(6) as $cat)
              <li><a href="{{ route('shop.category', $cat->slug) }}">{{ $cat->name }}</a></li>
            @empty
              <li><a href="{{ route('shop.index') }}">Browse all fabrics</a></li>
            @endforelse
          </ul>
        </div>

        <div class="col-lg-4 col-md-6">
          <h6 class="footer-title">Get in Touch</h6>
          <ul class="footer-contact">
            <li>
              <i class="bi bi-geo-alt-fill"></i>
              <span>{{ $site['address'] }}, Bangladesh</span>
            </li>
            <li>
              <i class="bi bi-telephone-fill"></i>
              <a href="tel:{{ $site['phone_link'] }}" class="text-reset">{{ $site['phone'] }}</a>
            </li>
            <li>
              <i class="bi bi-envelope-fill"></i>
              <a href="mailto:{{ $site['email'] }}" class="text-reset">{{ $site['email'] }}</a>
            </li>
          </ul>

          <h6 class="footer-title mt-4">Newsletter</h6>
          <p class="footer-about mt-0">Get new fabric arrivals and bulk offers before anyone else.</p>
          <form class="footer-newsletter" action="{{ route('newsletter.store') }}" method="POST" data-validate>
            @csrf
            <label class="visually-hidden" for="footerEmail">Your email address</label>
            <input type="email" id="footerEmail" name="email" value="{{ old('email') }}"
                   placeholder="Your Email Address" required>
            <button type="submit">Subscribe</button>
          </form>
        </div>

      </div>
    </div>

    <div class="footer-bottom">
      <div class="container-xxl">
        <span>&copy; {{ date('Y') }} {{ $site['name'] }}. All Rights Reserved.</span>
        <span>Designed for Bangladesh <span class="bd-flag" aria-hidden="true"></span></span>
      </div>
    </div>
  </div>
</footer>
