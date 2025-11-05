<h2>Dashboard Member</h2>
<p>Selamat datang, {{ auth()->user()->name }}!</p>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>

