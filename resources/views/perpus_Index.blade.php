<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Perpustakaan - STMIK IKMI Cirebon</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2.5rem;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: #e0e0ff;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .subtitle {
            color: #9e9ebe;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .book-list {
            list-style: none;
        }

        .book-list li {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 0.75rem;
            color: #d0d0f0;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .book-list li:hover {
            transform: translateX(6px);
            background: rgba(255, 255, 255, 0.12);
        }

        .book-number {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            flex-shrink: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Katalog Perpustakaan</h1>
        <p class="subtitle">STMIK IKMI Cirebon</p>

        <ul class="book-list">
            @foreach ($data_buku as $index => $judul)
                <li>
                    <span class="book-number">{{ $index + 1 }}</span>
                    {{ $judul }}
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>