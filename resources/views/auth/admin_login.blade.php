<h2>Login Admin</h2>
<form method="POST" action="/admin/login">
    @csrf
    <input type="email" name="email" placeholder="Email Admin" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
