@extends('layouts.app')

@section('content')
<div class="login-container">
    <div class="login-box">
        <h2>Masuk ke Akun</h2>
        <p class="subtitle">Selamat datang kembali di <b>MiniProject</b></p>

        <form action="/dashboard" method="GET">
            <div class="input-group">
                <input type="text" name="username" required>
                <label>Username</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit">Masuk</button>

            <p class="register-text">
                Belum punya akun? <a href="#">Daftar Sekarang</a>
            </p>
        </form>
    </div>
</div>

<style>
/* Background */
.login-container {
    width: 100%;
    min-height: 90vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at top left, #90caf9, #0d47a1);
    animation: fadeIn 1s ease-in-out;
}

/* Login box */
.login-box {
    width: 360px;
    padding: 40px 35px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    color: #0d47a1;
    text-align: center;
    animation: slideUp 0.8s ease-out;
}

@keyframes slideUp {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Judul dan teks */
.login-box h2 {
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 1.6rem;
}
.subtitle {
    color: #333;
    font-size: 0.9rem;
    margin-bottom: 25px;
}

/* Input style */
.input-group {
    position: relative;
    margin-bottom: 25px;
}
.input-group input {
    width: 100%;
    padding: 12px 10px;
    border: none;
    border-radius: 10px;
    outline: none;
    background: rgba(255,255,255,0.85);
    font-size: 1rem;
    transition: 0.3s;
}
.input-group label {
    position: absolute;
    top: 12px;
    left: 14px;
    color: #555;
    font-size: 0.9rem;
    pointer-events: none;
    transition: 0.3s;
}
.input-group input:focus + label,
.input-group input:valid + label {
    top: -8px;
    left: 10px;
    font-size: 0.8rem;
    background: #fff;
    padding: 0 6px;
    color: #0d47a1;
}

/* Tombol login */
button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #1976d2, #0d47a1);
    border: none;
    color: #fff;
    font-weight: 500;
    border-radius: 10px;
    cursor: pointer;
