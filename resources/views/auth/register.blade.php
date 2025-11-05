<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
<h2>Daftar Akun Baru</h2>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <input type="text" name="name" placeholder="Nama Lengkap" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required><br>
    <select name="role">
        <option value="member">Member</option>
        <option value="admin">Admin</option>
    </select><br>
    <button type="submit">Daftar</button>
</form>
<a href="{{ route('login.form') }}">Sudah punya akun? Login</a>
</body>
</html>

