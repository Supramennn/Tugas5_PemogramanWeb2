<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> TUGAS 5</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #0f1117;
            --surface: #1a1d27;
            --border:  #2a2d3e;
            --accent:  #6ee7b7;
            --accent2: #818cf8;
            --text:    #e2e8f0;
            --muted:   #64748b;
            --mono:    'Courier New', monospace;
        }

        body {
            font-family: 'Georgia', serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAV */
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo { font-family: var(--mono); color: var(--accent); letter-spacing: 2px; }
        .nav-logo span { color: var(--accent2); }

        nav ul { list-style: none; display: flex; gap: 2rem; }
        nav a {
            color: var(--muted); text-decoration: none;
            font-family: var(--mono); font-size: 0.85rem;
            letter-spacing: 1px; transition: color 0.2s;
        }
        nav a:hover, nav a.active { color: var(--accent); }

        /* MAIN */
        main { flex: 1; padding: 3rem 2rem; max-width: 1000px; margin: 0 auto; width: 100%; }

        /* HERO */
        .hero {
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 3rem;
            background: var(--surface);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(110,231,183,0.15), transparent 70%);
        }

        .badge {
            display: inline-block;
            font-family: var(--mono);
            font-size: 0.75rem;
            background: rgba(110,231,183,0.1);
            color: var(--accent);
            border: 1px solid rgba(110,231,183,0.3);
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
            margin-bottom: 1.2rem;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-size: 2.5rem;
            line-height: 1.2;
            margin-bottom: 1rem;
            font-weight: normal;
        }

        .hero h1 em { color: var(--accent); font-style: normal; }

        .hero p { color: var(--muted); line-height: 1.7; max-width: 520px; }

        /* SECTION: DATA DARI CONTROLLER */
        .section-label {
            font-family: var(--mono);
            font-size: 0.7rem;
            color: var(--accent2);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        /* CARDS GRID */
        .cards { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; margin-bottom: 2rem; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius, 12px);
            padding: 1.5rem;
            transition: border-color 0.2s;
        }

        .card:hover { border-color: var(--accent); }
        .card h3 { font-family: var(--mono); font-size: 0.8rem; color: var(--muted); margin-bottom: 0.5rem; letter-spacing: 1px; }
        .card p { font-size: 1.1rem; }

        /* SKILLS */
        .skills-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .skills-list { display: flex; gap: 0.8rem; flex-wrap: wrap; margin-top: 1rem; }

        .skill-chip {
            font-family: var(--mono);
            font-size: 0.8rem;
            padding: 0.4rem 1rem;
            border-radius: 999px;
            background: rgba(129,140,248,0.1);
            border: 1px solid rgba(129,140,248,0.3);
            color: var(--accent2);
            letter-spacing: 0.5px;
        }

        /* CODE BLOCK: menampilkan konsep CI4 */
        .code-block {
            background: #0d1117;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            font-family: var(--mono);
            font-size: 0.82rem;
            line-height: 1.8;
            color: #c9d1d9;
        }

        .code-block .comment { color: #8b949e; }
        .code-block .keyword { color: var(--accent2); }
        .code-block .string  { color: var(--accent); }
        .code-block .fn      { color: #ffa657; }

        /* BTN */
        .btn {
            display: inline-block;
            margin-top: 1.5rem;
            font-family: var(--mono);
            font-size: 0.85rem;
            padding: 0.7rem 1.5rem;
            background: var(--accent);
            color: #0f1117;
            border-radius: 8px;
            text-decoration: none;
            letter-spacing: 1px;
            transition: opacity 0.2s;
        }

        .btn:hover { opacity: 0.85; }

        /* FOOTER */
        footer {
            text-align: center; padding: 1.5rem;
            font-family: var(--mono); font-size: 0.75rem;
            color: var(--muted); border-top: 1px solid var(--border);
        }

        footer span { color: var(--accent); }

        @media (max-width: 600px) {
            .cards { grid-template-columns: 1fr; }
            .hero h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-logo">&lt;<span>NEXUS DIJI</span>&gt;</div>
    <ul>
        <li><a href="<?= base_url('/') ?>" class="active">Home</a></li>
        <li><a href="<?= base_url('home/about') ?>">About</a></li>
    </ul>
</nav>

<main>

    <!-- HERO -->
    <div class="hero">
        <div class="badge">WELLCOME</div>
        <h1>Halo, <em><?= esc($nama) ?></em> 👋</h1>
        <p>
            Website sederhana ini dibangun menggunakan framework <strong>CodeIgniter 4</strong>
            dengan konsep <strong>Controller</strong> dan <strong>View</strong>.
            Data di halaman ini dikirim dari Controller ke View.
        </p>
        <a href="<?= base_url('home/about') ?>" class="btn">→ Lihat Halaman About</a>
    </div>

    <!-- INFO DARI CONTROLLER -->
    <p class="section-label">// Data dari Controller</p>
    <div class="cards" style="margin-bottom: 2rem;">
        <div class="card">
            <h3>$nama</h3>
            <p><?= esc($nama) ?></p>
        </div>
        <div class="card">
            <h3>$kampus</h3>
            <p><?= esc($kampus) ?></p>
        </div>
    </div>

    <!-- SKILLS — dari array di controller -->
    <div class="skills-wrap">
        <p class="section-label">// $skills — array dari Controller</p>
        <div class="skills-list">
            <?php foreach ($skills as $skill): ?>
                <span class="skill-chip"><?= esc($skill) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- CONTOH KODE: cara Controller kirim data -->
    <p class="section-label">// Cara kerjanya</p>
    <div class="code-block">
        <span class="comment">// app/Controllers/Home.php</span><br>
        <span class="keyword">public function</span> <span class="fn">index</span>(): string {<br>
        &nbsp;&nbsp;$data = [<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<span class="string">'nama'</span>   => <span class="string">'Mahasiswa Informatika'</span>,<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<span class="string">'kampus'</span> => <span class="string">'Universitas Teknologi'</span>,<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<span class="string">'skills'</span> => [<span class="string">'PHP'</span>, <span class="string">'Python'</span>, ...]<br>
        &nbsp;&nbsp;];<br>
        &nbsp;&nbsp;<span class="keyword">return</span> <span class="fn">view</span>(<span class="string">'home'</span>, $data); <span class="comment">// kirim ke View</span><br>
        }
    </div>

</main>

<footer>
    Dibangun dengan <span>CodeIgniter 4</span> — Tugas Pemrograman Web
</footer>

</body>
</html>
