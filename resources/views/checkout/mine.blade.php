@extends('layouts.app')
@section('content')
<h4 class="mb-3">Pesanan Saya</h4>

@if (session('ok'))
  <div class="alert alert-success">{{ session('ok') }}</div>
@endif

@if ($errors->any())
  <div class="alert alert-danger">
    <div class="fw-semibold mb-1">Gagal mengunggah:</div>
    <ul class="mb-0">
      @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="table-responsive">
<table class="table align-middle">
  <thead>
    <tr>
      <th>#</th>
      <th>Paket</th>
      <th>Tanggal</th>
      <th>Orang</th>
      <th>Status</th>
      <th>Total</th>
      <th style="width:300px">Aksi</th>
    </tr>
  </thead>
  <tbody>
  @forelse($orders as $o)
    <tr>
      <td>{{ $o->id }}</td>
      <td><a href="{{ route('packages.show',$o->package->slug) }}">{{ $o->package->title }}</a></td>
      <td>{{ \Illuminate\Support\Carbon::parse($o->travel_date)->translatedFormat('d M Y') }}</td>
      <td>{{ $o->people }}</td>
      <td>
        @php
          $badge = match($o->status){
            'paid' => 'success',
            'pending' => 'secondary',
            'waiting_verification' => 'warning',
            default => 'secondary'
          };
        @endphp
        <span class="badge text-bg-{{ $badge }}">{{ $o->status }}</span>
      </td>
      <td class="fw-semibold">Rp {{ number_format($o->total,0,',','.') }}</td>
      <td>
        @if($o->status === 'pending')
          <form class="d-flex gap-2" method="post"
                action="{{ route('orders.uploadProof', $o) }}"
                enctype="multipart/form-data">
            @csrf
            <input class="form-control form-control-sm" type="file" name="proof" accept="image/*" required>
            <button class="btn btn-sm btn-success">Upload</button>
          </form>
          <div class="form-text">Format: JPG/PNG/WEBP, maks 5MB.</div>
        @else
          @if(method_exists($o, 'getProofUrlAttribute') && $o->proof_url)
            <a class="btn btn-sm btn-outline-primary" href="{{ $o->proof_url }}" target="_blank">Lihat Bukti</a>
          @else
            <span class="text-muted small">—</span>
          @endif
        @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>
  @endforelse
  </tbody>
</table>
</div>

{{ $orders->links() }}
@endsection
