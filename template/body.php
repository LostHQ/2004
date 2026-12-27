<body class="bg2" <?= function_exists('onBodyLoad') ? ' onload="'.onBodyLoad().'"': '' ?>>
    <div class="body">
        <div style="position: relative; align-self: center;">
            <style>
                .edition-menu { position: absolute; right: 0; top: -2px; z-index: 10; text-align: left; }
                .edition-menu summary { display: block; list-style: none; cursor: pointer; outline: none; user-select: none; -webkit-user-select: none; -webkit-tap-highlight-color: transparent; }
                .edition-menu summary::-webkit-details-marker { display: none; }
                .edition-menu summary:focus-visible .year { outline: 2px solid #ffe139; }
                .edition-menu .year { display: block; white-space: nowrap; line-height: 1; background: #a70700 url('/img/title/tiledshinystonered.jpg'); border-style: outset; border-color: #570700; color: white; font-weight: bold; font-family: Arial, Helvetica, sans-serif; text-shadow: 1px 1px 0 #000; }
                .edition-menu summary:hover .year, .edition-menu[open] .year { background-image: url('/img/title/tiledssredbright.jpg'); border-color: #a70700; }
                .edition-menu ul { position: absolute; right: 0; top: 100%; min-width: 120px; box-sizing: border-box; margin: 2px 0 0; padding: 0; list-style: none; background: black url('/img/title/tileddarkstoneback.gif'); border: 2px solid #484848; }
                .edition-menu li { display: block; margin: 0; padding: 0; }
                .edition-menu li + li { border-top: 2px solid #484848; }
                .edition-menu li a, .edition-menu li span { display: flex; align-items: center; justify-content: center; height: 24px; line-height: 1; padding: 0 12px; color: white; text-align: center; text-decoration: none; font: bold 13px Arial, Helvetica, sans-serif; white-space: nowrap; cursor: pointer; }
                .edition-menu li span.current { color: #ffe139; cursor: default; }
                .edition-menu li a:hover, .edition-menu li a:focus, .edition-menu li span.hide:hover { background: url('/img/title/tiledshinystonered.jpg'); outline: none; }

                @media (pointer: coarse) {
                    .edition-menu[open] summary::after { content: ''; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.6); }
                    .edition-menu ul { position: fixed; left: 50%; right: auto; top: 50%; transform: translate(-50%, -50%); margin: 0; min-width: 220px; z-index: 1; }
                    .edition-menu li a, .edition-menu li span { height: 48px; font-size: 20px; }
                }
            </style>
            <a href="/"><img src="/img/losthq.png" width="256" height="141" alt="LostHQ" style="display: block;"></a>
            <details class="edition-menu">
                <summary><span class="year" style="border-width: 2px; padding: 3px 6px; font-size: 15px;">2004</span></summary>
                <ul>
                    <li><span class="current">2004</span></li>
                    <li><a href="https://2005.losthq.rs/" onclick="if (typeof confirmNavigation === 'function') return confirmNavigation(event, this.href);">2005</a></li>
                    <li><a disabled>2006</a></li>
                </ul>
            </details>
            <script>
                document.addEventListener('click', function (e) {
                    for (const menu of document.querySelectorAll('.edition-menu[open]')) {
                        if (!menu.contains(e.target)) menu.open = false;
                    }
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        for (const menu of document.querySelectorAll('.edition-menu[open]')) { menu.open = false; }
                    }
                });
            </script>
        </div>
        <?php include 'template/menu.php'; ?>
        <?php include 'template/breadcrumbs.php'; ?>
        <div class="top-border"></div>
        <div class="main-content">
            <div class="left-border"></div>
