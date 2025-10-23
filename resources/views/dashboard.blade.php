<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Jual Beli</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            min-height: 100vh;
        }

        header {
            background: #0d47a1;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        header h1 {
            font-size: 1.5rem;
        }

        .username {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 8px;
        }

        .content {
            padding: 40px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
            text-align: center;
        }

        .card-body h3 {
            margin: 0;
            color: #0d47a1;
            font-size: 1.1rem;
        }

        .price {
            color: #1565c0;
            font-weight: bold;
            margin: 8px 0;
        }

        .btn {
            background: linear-gradient(90deg, #1565c0, #42a5f5);
            border: none;
            border-radius: 8px;
            padding: 10px 15px;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn:hover {
            background: linear-gradient(90deg, #42a5f5, #1565c0);
        }

        footer {
            background: #0d47a1;
            color: white;
            text-align: center;
            padding: 15px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <h1>🛒 Mini Toko Agomo</h1>
        <div class="username">
            Halo, {{ request('username') ?? 'Pengguna' }}
        </div>
    </header>

    <div class="content">
        <h2 style="color:#0d47a1;">Rekomendasi Produk Hari Ini</h2>
        <div class="product-grid">
            @php
                $produk = [
                    ['nama' => 'Baju hem batik', 'harga' => '300.000', 'img' => 'images/baju.jpg'],
                    ['nama' => 'Tas Eiger', 'harga' => '200.000', 'img' => 'images/tas.jpg'],
                    ['nama' => ' Botol Dr.Brown', 'harga' => '100.000', 'img' => 'images/botol.jpg'],
                    ['nama' => 'Buku sidu', 'harga' => '75.000', 'img' => 'images/buku.jpg'],
                    ['nama' => 'HP Vivo y21s', 'harga' => '2.000.000', 'img' => 'images/hp.jpg'],
                    ['nama' => ' Leptop Hp', 'harga' => '8.500.000', 'img' => 'images/leptop.jpg'],
                ];
            @endphp

            @foreach ($produk as $item)
            <div class="card">
                <img src="{{ $item['img'] }}" alt="{{ $item['nama'] }}">
                <div class="card-body">
                    <h3>{{ $item['nama'] }}</h3>
                    <p class="price">Rp {{ $item['harga'] }}</p>
                    <button class="btn">Beli Sekarang</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer>
        © 2025 Mini Toko Agomo 
</body>
</html>
