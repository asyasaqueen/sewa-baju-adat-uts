<h2>Login Sewa Baju Adat</h2>

@error('email') <p style="color:red">{{ $message }}</p> @enderror

<form method="POST" action="/login">
    @csrf
    <p><input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required></p>
    <p><input type="password" name="password" placeholder="Password" required></p>
    <button type="submit">Masuk</button>
</form>
