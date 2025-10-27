<h2>Form Register</h2>

<form method="POST" action="/register">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="name" placeholder="Nama Lengkap"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" placeholder="Alamat Email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" placeholder="Kata Sandi"><br><br>

    <label>Konfirmasi Password:</label><br>
    <input type="password" name="password_confirmation" placeholder="Ulangi Kata Sandi"><br><br>

    <!-- Tambahan Dropdown Role -->
    <label>Role:</label><br>
    <select name="role" required>
        <option value="">-- Pilih Role --</option>
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <button type="submit">Daftar</button>
</form>
