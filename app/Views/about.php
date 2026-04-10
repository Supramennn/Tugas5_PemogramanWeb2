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

        main { flex: 1; padding: 3rem 2rem; max-width: 1000px; margin: 0 auto; width: 100%; }

        .page-header {
            margin-bottom: 2.5rem;
        }

        .section-label {
            font-family: var(--mono);
            font-size: 0.7rem;
            color: var(--accent2);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
        }

        .page-header h1 {
            font-size: 2.2rem;
            font-weight: normal;
        }

        .page-header h1 em { color: var(--accent); font-style: normal; }

        .page-header p { color: var(--muted); margin-top: 0.5rem; }

        /* TEAM TABLE */
        .team-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.2rem; margin-bottom: 2.5rem; }

        .member-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.8rem 1.5rem;
            text-align: center;
            transition: border-color 0.25s, transform 0.25s;
        }

        .member-card:hover {
            border-color: var(--accent);
            transform: translateY(-4px);
        }

        .avatar {
            width: 60px; height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent2), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin: 0 auto 1rem;
        }

        .member-card h3 { font-size: 1.1rem; margin-bottom: 0.3rem; }

        .nim {
            font-family: var(--mono);
            font-size: 0.75rem;
            color: var(--muted);
            margin-bottom: 0.8rem;
        }

        .role-badge {
            display: inline-block;
            font-family: var(--mono);
            font-size: 0.7rem;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background: rgba(110,231,183,0.1);
            border: 1px solid rgba(110,231,183,0.3);
            color: var(--accent);
        }

        /* PENJELASAN LOOP */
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

        .btn-back {
            display: inline-block;
            margin-top: 2rem;
            font-family: var(--mono);
            font-size: 0.85rem;
            padding: 0.7rem 1.5rem;
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            text-decoration: none;
            letter-spacing: 1px;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-back:hover { border-color: var(--accent); color: var(--accent); }

        footer {
            text-align: center; padding: 1.5rem;
            font-family: var(--mono); font-size: 0.75rem;
            color: var(--muted); border-top: 1px solid var(--border);
        }

        footer span { color: var(--accent); }

        @media (max-width: 600px) {
            .team-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-logo">&lt;<span>CI4</span>/&gt;</div>
    <ul>
        <li><a href="<?= base_url('/') ?>">Home</a></li>
        <li><a href="<?= base_url('home/about') ?>" class="active">About</a></li>
    </ul>
</nav>

<main>

    <div class="page-header">
        <p class="section-label">// Halaman About</p>
        <h1>Tim <em>Kami</em></h1>
        <p>Data anggota dikirim sebagai array dari Controller → View.</p>
    </div>

    <!-- LOOP ARRAY DARI CONTROLLER -->
    <div class="team-grid">
        <?php
        $emojis = ['👨‍💻', '👩‍💻', '🎨'];
        foreach ($anggota as $i => $member):
        ?>
        <div class="member-card">
            <div class="avatar"><?= $emojis[$i % 3] ?></div>
            <h3><?= esc($member['nama']) ?></h3>
            <div class="nim"><?= esc($member['nim']) ?></div>
            <span class="role-badge"><?= esc($member['role']) ?></span>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- PENJELASAN KODE -->
    <p class="section-label">// Cara loop array di View</p>
    <div class="code-block">
        <span class="comment">// Di View — app/Views/about.php</span><br>
        <span class="keyword">&lt;?php foreach</span> ($anggota <span class="keyword">as</span> $member): <span class="keyword">?&gt;</span><br>
        &nbsp;&nbsp;&lt;div class=<span class="string">"member-card"</span>&gt;<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&lt;h3&gt;<span class="keyword">&lt;?=</span> <span class="fn">esc</span>($member[<span class="string">'nama'</span>]) <span class="keyword">?&gt;</span>&lt;/h3&gt;<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&lt;p&gt;<span class="keyword">&lt;?=</span> <span class="fn">esc</span>($member[<span class="string">'role'</span>]) <span class="keyword">?&gt;</span>&lt;/p&gt;<br>
        &nbsp;&nbsp;&lt;/div&gt;<br>
        <span class="keyword">&lt;?php</span> endforeach; <span class="keyword">?&gt;</span>
    </div>

    <a href="<?= base_url('/') ?>" class="btn-back">← Kembali ke Home</a>

</main>

<footer>
    Dibangun dengan <span>CodeIgniter 4</span> — Tugas Pemrograman Web
</footer>

</body>
</html>
