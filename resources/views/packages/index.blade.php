@extends('layouts.app')
@section('content')
<div class="row">
  <aside class="col-md-3">
    <div class="border rounded p-3 mb-3">
      <h6 class="mb-3">Filter</h6>
      <form>
        <div class="mb-2">
          <label class="form-label">Destinasi</label>
          <select name="destination" class="form-select">
            <option value="">Semua</option>
            @foreach($destinations as $d)
              <option value="{{ $d->slug }}" @selected(request('destination')==$d->slug)>{{ $d->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">Harga Min</label>
          <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="1000000">
        </div>
        <div class="mb-2">
          <label class="form-label">Harga Max</label>
          <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="5000000">
        </div>
        <div class="mb-2">
          <label class="form-label">Durasi (hari)</label>
          <input type="number" name="duration" value="{{ request('duration') }}" class="form-control" placeholder="3">
        </div>
        <div class="mb-2">
          <label class="form-label">Cari</label>
          <input type="text" name="s" value="{{ request('s') }}" class="form-control" placeholder="Bali paket...">
        </div>
        <button class="btn btn-success w-100">Terapkan</button>
      </form>
    </div>
  </aside>

  <section class="col-md-9">
    <div class="row g-3">
      @forelse($packages as $p)
        <div class="col-md-4">
          <div class="card h-100">
            <img class="card-img-top" src="{{ $p->coverImage->url ?? 'https://picsum.photos/seed/'.$p->id.'/600/400' }}">
            <div class="card-body">
              <h6 class="mb-1">{{ $p->title }}</h6>
              <div class="small text-muted">{{ $p->destination->name ?? '' }} • {{ $p->duration_days }}h</div>
              <div class="fw-bold mt-2">Rp {{ number_format($p->price,0,',','.') }}</div>
              <a href="{{ route('packages.show',$p->slug) }}" class="btn btn-outline-success btn-sm mt-2">Detail</a>
            </div>
          </div>
        </div>
      @empty
        <div class="col"><div class="alert alert-warning">Tidak ada paket ditemukan.</div></div>
      @endforelse
    </div>

    <div class="mt-3">
      {{ $packages->links() }}
    </div>
  </section>
</div>
@endsection
