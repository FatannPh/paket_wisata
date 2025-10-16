@extends('layouts.app')
@section('content')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="border rounded p-3">
      <h4 class="mb-3">Checkout</h4>
      <form method="post" action="{{ route('checkout.store',$package->slug) }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Tanggal Keberangkatan</label>
          <input type="date" class="form-control @error('travel_date') is-invalid @enderror" name="travel_date" value="{{ old('travel_date') }}">
          @error('travel_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Jumlah Orang</label>
          <input type="number" min="1" class="form-control @error('people') is-invalid @enderror" name="people" value="{{ old('people',1) }}">
          @error('people')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Catatan</label>
          <input type="text" class="form-control" name="note" value="{{ old('note') }}" placeholder="Permintaan khusus?">
        </div>
        <button class="btn btn-success">Pesan Sekarang</button>
      </form>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="border rounded p-3">
      <h6>Ringkasan Pembayaran</h6>
      <div class="d-flex gap-2">
        <img src="{{ $package->coverImage->url ?? 'https://picsum.photos/seed/'.$package->id.'/100/70' }}" width="100" height="70" class="rounded" style="object-fit:cover">
        <div class="small">
          <div class="fw-semibold">{{ $package->title }}</div>
          <div>Harga per orang: Rp {{ number_format($package->price,0,',','.') }}</div>
        </div>
      </div>
      <hr>
      <div class="small text-muted">Total akan dihitung setelah submit (contoh: harga × jumlah orang).</div>
    </div>
  </div>
</div>
@endsection
