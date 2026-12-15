@php($isEdit = isset($customer))

<div class="row g-3">
  <div class="col-md-6">
    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name"
      class="form-control @error('name') is-invalid @enderror"
      value="{{ old('name', $customer->name ?? '') }}" placeholder="Full name" required />
    @error('name')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="phone" class="form-label">Phone</label>
    <input type="text" id="phone" name="phone"
      class="form-control @error('phone') is-invalid @enderror"
      value="{{ old('phone', $customer->phone ?? '') }}" placeholder="Optional" />
    @error('phone')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
    <input type="email" id="email" name="email"
      class="form-control @error('email') is-invalid @enderror"
      value="{{ old('email', $customer->email ?? '') }}" placeholder="name@example.com" required />
    @error('email')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
      @foreach (['active', 'inactive'] as $s)
        <option value="{{ $s }}" @selected(old('status', $customer->status ?? 'active') === $s)>
          {{ ucfirst($s) }}
        </option>
      @endforeach
    </select>
    @error('status')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="password" class="form-label">
      Password @if ($isEdit) <small class="text-muted">(leave blank to keep current)</small> @else <span class="text-danger">*</span> @endif
    </label>
    <input type="password" id="password" name="password"
      class="form-control @error('password') is-invalid @enderror"
      @unless ($isEdit) required @endunless autocomplete="new-password" />
    @error('password')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="password_confirmation" class="form-label">Confirm Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
      autocomplete="new-password" />
  </div>

  <div class="col-12">
    <div class="form-check form-switch">
      <input class="form-check-input" type="checkbox" role="switch" id="email_verified" name="email_verified"
        value="1" @checked(old('email_verified', $isEdit && $customer->email_verified_at)) />
      <label class="form-check-label" for="email_verified">Email verified</label>
    </div>
  </div>
</div>