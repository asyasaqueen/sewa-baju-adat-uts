<h2>Halo, {{ auth()->user()->name }}</h2>
<p>Role kamu: {{ auth()->user()->role }}</p>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Keluar</button>
</form>
