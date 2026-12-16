@extends('layouts.app')
@section('isi')
<main>
  <div class="kotak">
    <h1>Sewa Baju Adat</h1>
    <p>Masuk untuk melihat koleksi butik.</p>
    @error('email') <p style="color:#b00020">{{ $message }}</p> @enderror
    <form method="POST" action="/login">
      @csrf
      <input type="email" name="email" placeholder="Email" aria-label="Email" value="{{ old('email') }}" required>
      <input type="password" name="password" placeholder="Password" aria-label="Password" required>
      <button type="submit">Masuk</button>
    </form>
  </div>
</main>
@endsection
