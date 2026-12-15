@php
  $err = fn ($k) => $errors->first($k) ? '<div class="text-danger small mt-1">' . e($errors->first($k)) . '</div>' : '';
  $rows = old('items', $order->exists
      ? $order->items->map(fn ($i) => ['variant_id' => $i->product_variant_id, 'quantity' => $i->quantity])->all()
      : [['variant_id' => '', 'quantity' => 1]]);
  if (empty($rows)) $rows = [['variant_id' => '', 'quantity' => 1]];
  $design = $order->design ?? null;
@endphp

<div class="row g-4">
  {{-- Left column --}}
  <div class="col-lg-8">
    <div class="card mb-4">
      <h5 class="card-header">Customer details</h5>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label class="form-label">Name *</label>
          <input type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}"
            class="form-control @error('customer_name') is-invalid @enderror">
          {!! $err('customer_name') !!}
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone *</label>
          <input type="text" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}"
            placeholder="01XXXXXXXXX" class="form-control @error('customer_phone') is-invalid @enderror">
          {!! $err('customer_phone') !!}
        </div>
        <div class="col-12">
          <label class="form-label">Shipping address *</label>
          <textarea name="shipping_address" rows="3"
            class="form-control @error('shipping_address') is-invalid @enderror">{{ old('shipping_address', $order->shipping_address) }}</textarea>
          {!! $err('shipping_address') !!}
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Order items</h5>
        <button type="button" class="btn btn-sm btn-outline-primary" id="addRow"><i class="bx bx-plus"></i> Add item</button>
      </div>
      <div class="card-body">
        {!! $err('items') !!}
        {!! $err('items.*') !!}
        <div class="table-responsive">
          <table class="table align-middle" id="itemsTable">
            <thead>
              <tr><th style="min-width:280px">Product / Variant</th><th style="width:110px">Qty</th><th class="text-end">Unit</th><th class="text-end">Line total</th><th></th></tr>
            </thead>
            <tbody>
              @foreach ($rows as $i => $row)
                <tr class="item-row">
                  <td>
                    <select name="items[{{ $i }}][variant_id]" class="form-select variant-select">
                      <option value="">Select…</option>
                      @foreach ($variants as $v)
                        <option value="{{ $v->id }}" data-price="{{ $v->price }}" @selected(($row['variant_id'] ?? '') == $v->id)>
                          {{ $products[$v->product_id] ?? 'Product' }} — {{ $v->label }} (stock {{ $v->quantity }})
                        </option>
                      @endforeach
                    </select>
                  </td>
                  <td><input type="number" min="1" name="items[{{ $i }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" class="form-control qty-input"></td>
                  <td class="text-end unit-cell">৳0.00</td>
                  <td class="text-end line-cell">৳0.00</td>
                  <td class="text-end"><button type="button" class="btn btn-sm btn-icon btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <small class="text-muted">Prices come from the product catalog when the order is saved.</small>
      </div>
    </div>

    <div class="card mb-4">
      <h5 class="card-header">Payment &amp; notes</h5>
      <div class="card-body row g-3">
        <div class="col-md-4">
          <label class="form-label">Payment method *</label>
          <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
            @foreach (['cod' => 'Cash on delivery', 'bkash' => 'bKash', 'card' => 'Card'] as $k => $l)
              <option value="{{ $k }}" @selected(old('payment_method', $order->payment_method) === $k)>{{ $l }}</option>
            @endforeach
          </select>
          {!! $err('payment_method') !!}
        </div>
        <div class="col-md-4">
          <label class="form-label">Holder / bKash number</label>
          <input type="text" name="payment_holder_name" value="{{ old('payment_holder_name', $order->payment_holder_name) }}" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">Transaction ID</label>
          <input type="text" name="transaction_id" value="{{ old('transaction_id', $order->transaction_id) }}"
            class="form-control @error('transaction_id') is-invalid @enderror">
          {!! $err('transaction_id') !!}
        </div>
        <div class="col-12">
          <label class="form-label">Order notes</label>
          <textarea name="notes" rows="2" class="form-control">{{ old('notes', $order->notes) }}</textarea>
        </div>
      </div>
    </div>
  </div>

  {{-- Right column --}}
  <div class="col-lg-4">
    <div class="card mb-4">
      <h5 class="card-header">Status</h5>
      <div class="card-body row g-3">
        <div class="col-12">
          <label class="form-label">Order status *</label>
          <select name="status" class="form-select">
            @foreach ($statuses as $s)
              <option value="{{ $s }}" @selected(old('status', $order->status) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Payment status *</label>
          <select name="payment_status" class="form-select">
            @foreach ($paymentStatuses as $s)
              <option value="{{ $s }}" @selected(old('payment_status', $order->payment_status) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <h5 class="card-header">Totals</h5>
      <div class="card-body">
        <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong id="subtotal">৳0.00</strong></div>
        <div class="mb-2">
          <label class="form-label">Discount</label>
          <input type="number" step="0.01" min="0" name="discount_amount" id="discount" value="{{ old('discount_amount', $order->discount_amount ?? 0) }}" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">VAT</label>
          <input type="number" step="0.01" min="0" name="vat_amount" id="vat" value="{{ old('vat_amount', $order->vat_amount ?? 0) }}" class="form-control">
        </div>
        <div class="d-flex justify-content-between border-top pt-3"><span>Net total</span><strong id="net">৳0.00</strong></div>
      </div>
    </div>

    <div class="card mb-4">
      <h5 class="card-header">Customer design</h5>
      <div class="card-body">
        @foreach (['front' => 'front_preview', 'back' => 'back_preview'] as $label => $field)
          <div class="mb-3">
            <label class="form-label text-capitalize">{{ $label }}</label>
            @if ($design?->$field)
              <div class="mb-2">
                <img src="{{ asset($design->$field) }}" alt="{{ $label }}" class="img-fluid rounded border" style="max-height:160px;background:#f8f8f8">
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="remove_{{ $label }}" value="1" id="rm_{{ $label }}">
                <label class="form-check-label" for="rm_{{ $label }}">Remove</label>
              </div>
            @endif
            <input type="file" name="{{ $field }}" accept="image/*" class="form-control @error($field) is-invalid @enderror">
            {!! $err($field) !!}
          </div>
        @endforeach
        <small class="text-muted">Upload to add or replace a preview.</small>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const body = document.querySelector('#itemsTable tbody');
    const money = n => '৳' + n.toFixed(2);

    function recalc() {
      let sub = 0;
      body.querySelectorAll('.item-row').forEach(row => {
        const opt = row.querySelector('.variant-select').selectedOptions[0];
        const price = parseFloat(opt?.dataset.price || 0);
        const qty = parseInt(row.querySelector('.qty-input').value || 0, 10);
        const line = price * qty;
        row.querySelector('.unit-cell').textContent = money(price);
        row.querySelector('.line-cell').textContent = money(line);
        sub += line;
      });
      const disc = parseFloat(document.getElementById('discount').value || 0);
      const vat = parseFloat(document.getElementById('vat').value || 0);
      document.getElementById('subtotal').textContent = money(sub);
      document.getElementById('net').textContent = money(sub - disc + vat);
    }

    function reindex() {
      body.querySelectorAll('.item-row').forEach((row, i) => {
        row.querySelector('.variant-select').name = `items[${i}][variant_id]`;
        row.querySelector('.qty-input').name = `items[${i}][quantity]`;
      });
    }

    document.getElementById('addRow').addEventListener('click', () => {
      const clone = body.querySelector('.item-row').cloneNode(true);
      clone.querySelector('.variant-select').value = '';
      clone.querySelector('.qty-input').value = 1;
      body.appendChild(clone);
      reindex(); recalc();
    });

    body.addEventListener('click', e => {
      if (!e.target.closest('.remove-row')) return;
      if (body.querySelectorAll('.item-row').length > 1) {
        e.target.closest('.item-row').remove();
        reindex(); recalc();
      }
    });

    document.addEventListener('input', e => {
      if (e.target.matches('.qty-input, #discount, #vat')) recalc();
    });
    document.addEventListener('change', e => {
      if (e.target.matches('.variant-select')) recalc();
    });

    recalc();
  })();
</script>