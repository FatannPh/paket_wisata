@extends('layouts.app')
@section('content')
<div class="row g-3">
  <div class="col-lg-8">
    <div id="carousel" class="carousel slide mb-3" data-bs-ride="carousel">
      <div class="carousel-inner">
        @foreach($package->images as $i => $img)
          <div class="carousel-item @if($i==0) active @endif">
            <img class="d-block w-100 rounded" style="max-height:380px;object-fit:cover"
                 src="{{ $img->url }}">
          </div>
        @endforeach
        @if($package->images->isEmpty())
          <div class="carousel-item active">
            <img class="d-block w-100 rounded" src="https://picsum.photos/seed/{{ $package->id }}/900/500">
          </div>
        @endif
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>

    <h3 class="mb-0">{{ $package->title }}</h3>
    <div class="text-muted mb-3">{{ $package->destination->name }} • {{ $package->duration_days }} hari</div>

    <ul class="nav nav-tabs" id="tabs" role="tablist">
      <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#desc">Deskripsi</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#itinerary">Itinerary</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">Reviews</button></li>
    </ul>
    <div class="tab-content border-bottom border-start border-end p-3 rounded-bottom">
      <div class="tab-pane fade show active" id="desc">{!! nl2br(e($package->description ?? '')) !!}</div>
      <div class="tab-pane fade" id="itinerary">
        <ol class="mb-0">
          @for($d=1; $d<=$package->duration_days; $d++)
            <li>Hari {{ $d }} — Aktivitas seru (contoh).</li>
          @endfor
        </ol>
      </div>
      <div class="tab-pane fade" id="reviews">
        @forelse($package->reviews as $r)
          <div class="border rounded p-2 mb-2">
            <div class="d-flex justify-content-between">
              <strong>{{ $r->user->name }}</strong>
              <span class="rating">
                @for($i=1;$i<=5;$i++)
                  <i class="bi bi-star{{ $i <= $r->rating ? '-fill' : '' }}"></i>
                @endfor
              </span>
            </div>
            <div>{{ $r->content }}</div>
          </div>
        @empty
          <div class="text-muted">Belum ada ulasan.</div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="border rounded p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted small mb-1">Harga mulai</div>
          <h4 class="mb-0">Rp {{ number_format($package->price,0,',','.') }}</h4>
        </div>
      </div>
      <hr>
      @auth
        <a href="{{ route('checkout.create',$package->slug) }}" class="btn btn-success w-100">Pesan Sekarang</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-success w-100">Login untuk Pesan</a>
      @endauth
    </div>

    @if($similar->isNotEmpty())
      <h6 class="mt-4">Paket lain di {{ $package->destination->name }}</h6>
      @foreach($similar as $s)
        <a class="d-flex gap-2 text-decoration-none mb-2" href="{{ route('packages.show',$s->slug) }}">
          <img src="{{ $s->coverImage->url ?? 'https://picsum.photos/seed/'.$s->id.'/120/80' }}" width="120" height="80" class="rounded" style="object-fit:cover">
          <div class="small">
            <div class="fw-semibold">{{ $s->title }}</div>
            <div>Rp {{ number_format($s->price,0,',','.') }}</div>
          </div>
        </a>
      @endforeach
    @endif
  </div>
</div>
@endsection
