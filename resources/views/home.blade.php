@extends('layouts.app')
@section('content')
<div class="hero p-4 d-flex align-items-end">
  <div class="bg-white p-3 rounded-3 shadow-sm w-100">
    <form action="{{ route('packages.index') }}" class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label">Tujuan</label>
        <select class="form-select" name="destination">
          <option value="">Semua Destinasi</option>
          @foreach($destinations as $d)
            <option value="{{ $d->slug }}">{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Tanggal</label>
        <input type="date" class="form-control" name="date">
      </div>
      <div class="col-md-2">
        <label class="form-label">Durasi (hari)</label>
        <input type="number" class="form-control" name="duration" min="1" placeholder="3">
      </div>
      <div class="col-md-2">
        <button class="btn btn-success w-100">Cari</button>
      </div>
    </form>
  </div>
</div>

<h4 class="mt-4 mb-3">Paket Populer</h4>
<div class="row g-3">
  @foreach($popular as $p)
    <div class="col-md-4">
      <div class="card h-100">
        <img class="card-img-top" src="{{ $p->coverImage->url ?? 'https://picsum.photos/seed/'.$p->id.'/600/400' }}">
        <div class="card-body">
          <h5 class="card-title mb-1">{{ $p->title }}</h5>
          <div class="small text-muted">{{ $p->destination->name ?? '' }} • {{ $p->duration_days }} hari</div>
          <div class="fw-bold mt-2">Rp {{ number_format($p->price,0,',','.') }}</div>
          <a href="{{ route('packages.show',$p->slug) }}" class="btn btn-outline-success btn-sm mt-2">Lihat</a>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
