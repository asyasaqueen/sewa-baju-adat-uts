@extends('layouts.app')
@section('isi')
<header>
  <span>Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
  <form method="POST" action="/logout">@csrf <button type="submit">Keluar</button></form>
</header>
<main>
  <h1>Koleksi baju adat</h1>
  <div class="katalog">
    @forelse (\App\Models\Baju::with('kategori')->get() as $baju)
      <article class="baju">
        <h2>{{ $baju->nama }}</h2>
        <p>Adat {{ $baju->kategori->nama }}, ukuran {{ $baju->ukuran }}</p>
        <p class="harga">Rp{{ number_format($baju->harga_per_hari, 0, ',', '.') }} / hari</p>
        <p>{{ $baju->stok > 0 ? "Tersedia $baju->stok" : 'Sedang habis' }}</p>
      </article>
    @empty
      <p>Belum ada baju. Admin bisa menambahkannya lewat API.</p>
    @endforelse
  </div>
</main>
@endsection
