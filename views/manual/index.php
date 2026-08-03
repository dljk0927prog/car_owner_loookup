<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('manual_title')); ?> - <?php echo htmlspecialchars(__('app_name')); ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        /* Full-width page layout (width:100%, not browser Fullscreen API) */
        html, body {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
        }

        body.manual-page {
            display: block;
            background: #f0f2f7;
            min-height: 100vh;
        }

        .manual-shell {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .manual-topbar {
            width: 100%;
            box-sizing: border-box;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 4px 18px rgba(102, 126, 234, 0.25);
        }

        .manual-topbar h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .manual-topbar .subtitle {
            margin: 4px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .manual-top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .manual-top-actions a,
        .manual-top-actions button {
            appearance: none;
            border: 1px solid rgba(255,255,255,0.45);
            background: rgba(255,255,255,0.12);
            color: #fff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .manual-top-actions a:hover,
        .manual-top-actions button:hover {
            background: rgba(255,255,255,0.22);
        }

        .manual-top-actions .lang-switcher .lang-btn {
            color: #fff;
            padding: 4px 6px;
        }

        .manual-top-actions .lang-switcher .lang-btn.active {
            background: rgba(255,255,255,0.28);
            color: #fff;
        }

        .manual-top-actions .lang-switcher .lang-sep {
            color: rgba(255,255,255,0.5);
        }

        .manual-layout {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            display: flex;
            align-items: flex-start;
            gap: 0;
            flex: 1;
        }

        .manual-toc {
            width: 260px;
            flex: 0 0 260px;
            position: sticky;
            top: 0;
            align-self: flex-start;
            max-height: 100vh;
            overflow-y: auto;
            background: #fff;
            border-right: 1px solid #e4e7ef;
            padding: 24px 18px;
            box-sizing: border-box;
        }

        .manual-toc h2 {
            margin: 0 0 14px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #667eea;
        }

        .manual-toc a {
            display: block;
            color: #2c3e50;
            text-decoration: none;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.4;
            margin-bottom: 2px;
        }

        .manual-toc a:hover,
        .manual-toc a.active {
            background: rgba(102, 126, 234, 0.12);
            color: #4c5fd5;
            font-weight: 600;
        }

        .manual-content {
            flex: 1 1 auto;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            padding: 28px 32px 40px;
            background: #f7f8fc;
        }

        .manual-section {
            background: #fff;
            border-radius: 14px;
            padding: 24px 28px;
            margin-bottom: 18px;
            box-shadow: 0 6px 20px rgba(44, 62, 80, 0.06);
            border: 1px solid #ebedf5;
            scroll-margin-top: 16px;
        }

        .manual-section h2 {
            margin: 0 0 14px;
            color: #2c3e50;
            font-size: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(102, 126, 234, 0.2);
        }

        .manual-section p {
            margin: 0 0 12px;
            color: #445;
            line-height: 1.7;
            font-size: 15px;
        }

        .manual-section ul,
        .manual-section ol {
            margin: 0 0 12px;
            padding-left: 22px;
            color: #445;
            line-height: 1.75;
            font-size: 15px;
        }

        .manual-section li {
            margin-bottom: 6px;
        }

        .manual-tip {
            background: linear-gradient(135deg, rgba(102,126,234,0.08), rgba(118,75,162,0.08));
            border-left: 4px solid #667eea;
            padding: 12px 14px;
            border-radius: 0 10px 10px 0;
            color: #394;
            font-size: 14px;
            margin-top: 8px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 8px;
        }

        .feature-card {
            background: linear-gradient(180deg, #fafbff 0%, #f3f5fb 100%);
            border: 1px solid #e6e9f2;
            border-radius: 12px;
            padding: 16px;
        }

        .feature-card h3 {
            margin: 0 0 8px;
            font-size: 15px;
            color: #4c5fd5;
        }

        .feature-card p {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: #556;
        }

        .faq-item {
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #e4e7ef;
        }

        .faq-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .faq-item strong {
            display: block;
            color: #2c3e50;
            margin-bottom: 4px;
            font-size: 15px;
        }

        .manual-meta {
            text-align: right;
            color: #889;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .manual-page .site-footer {
            margin-top: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .manual-page .site-footer::before {
            background: rgba(255,255,255,0.35);
        }

        .manual-page .site-footer p {
            color: rgba(255,255,255,0.9);
        }

        @media (max-width: 960px) {
            .manual-layout {
                flex-direction: column;
            }
            .manual-toc {
                width: 100%;
                flex: none;
                position: relative;
                max-height: none;
                border-right: none;
                border-bottom: 1px solid #e4e7ef;
            }
            .feature-grid {
                grid-template-columns: 1fr 1fr;
            }
            .manual-content {
                padding: 20px 16px 28px;
            }
        }

        @media (max-width: 640px) {
            .feature-grid {
                grid-template-columns: 1fr;
            }
            .manual-topbar h1 {
                font-size: 20px;
            }
            .manual-section {
                padding: 18px 16px;
            }
        }

        @media print {
            .manual-top-actions,
            .manual-toc {
                display: none !important;
            }
            .manual-content {
                padding: 0;
                background: #fff;
            }
            .manual-section {
                box-shadow: none;
                border: none;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="manual-page">
    <div class="manual-shell">
        <header class="manual-topbar">
            <div>
                <h1><?php echo htmlspecialchars(__('manual_title')); ?></h1>
                <p class="subtitle"><?php echo htmlspecialchars(__('manual_subtitle')); ?></p>
            </div>
            <div class="manual-top-actions">
                <?php echo lang_switcher_html(); ?>
                <button type="button" onclick="window.print()"><?php echo htmlspecialchars(__('manual_print')); ?></button>
                <?php
                $isAdmin = !empty($_SESSION['admin_logged_in']);
                $isOwner = !empty($_SESSION['owner_logged_in']);
                if ($isAdmin) {
                    $backUrl = 'index.php?page=scan';
                } elseif ($isOwner) {
                    $backUrl = 'index.php?page=owner&action=login';
                } else {
                    $backUrl = 'index.php?page=login';
                }
                ?>
                <a href="<?php echo htmlspecialchars($backUrl); ?>"><?php echo htmlspecialchars(__('manual_back_system')); ?></a>
            </div>
        </header>

        <div class="manual-layout">
            <nav class="manual-toc" aria-label="Table of contents">
                <h2><?php echo htmlspecialchars(__('manual_toc')); ?></h2>
                <a href="#s1"><?php echo htmlspecialchars(__('manual_s1_title')); ?></a>
                <a href="#s2"><?php echo htmlspecialchars(__('manual_s2_title')); ?></a>
                <a href="#s3"><?php echo htmlspecialchars(__('manual_s3_title')); ?></a>
                <a href="#s4"><?php echo htmlspecialchars(__('manual_s4_title')); ?></a>
                <a href="#s5"><?php echo htmlspecialchars(__('manual_s5_title')); ?></a>
                <a href="#s6"><?php echo htmlspecialchars(__('manual_s6_title')); ?></a>
                <a href="#s7"><?php echo htmlspecialchars(__('manual_s7_title')); ?></a>
                <a href="#s8"><?php echo htmlspecialchars(__('manual_s8_title')); ?></a>
                <a href="#s9"><?php echo htmlspecialchars(__('manual_s9_title')); ?></a>
                <a href="#s10"><?php echo htmlspecialchars(__('manual_s10_title')); ?></a>
            </nav>

            <main class="manual-content">
                <p class="manual-meta"><?php echo htmlspecialchars(__('manual_updated')); ?></p>

                <section class="manual-section" id="s1">
                    <h2><?php echo htmlspecialchars(__('manual_s1_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s1_p1')); ?></p>
                    <p><?php echo htmlspecialchars(__('manual_s1_p2')); ?></p>
                    <ul>
                        <li><?php echo htmlspecialchars(__('manual_s1_li1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s1_li2')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s1_li3')); ?></li>
                    </ul>
                </section>

                <section class="manual-section" id="s2">
                    <h2><?php echo htmlspecialchars(__('manual_s2_title')); ?></h2>
                    <div class="feature-grid">
                        <div class="feature-card">
                            <h3><?php echo htmlspecialchars(__('manual_s2_f1_t')); ?></h3>
                            <p><?php echo htmlspecialchars(__('manual_s2_f1_d')); ?></p>
                        </div>
                        <div class="feature-card">
                            <h3><?php echo htmlspecialchars(__('manual_s2_f2_t')); ?></h3>
                            <p><?php echo htmlspecialchars(__('manual_s2_f2_d')); ?></p>
                        </div>
                        <div class="feature-card">
                            <h3><?php echo htmlspecialchars(__('manual_s2_f3_t')); ?></h3>
                            <p><?php echo htmlspecialchars(__('manual_s2_f3_d')); ?></p>
                        </div>
                        <div class="feature-card">
                            <h3><?php echo htmlspecialchars(__('manual_s2_f4_t')); ?></h3>
                            <p><?php echo htmlspecialchars(__('manual_s2_f4_d')); ?></p>
                        </div>
                        <div class="feature-card">
                            <h3><?php echo htmlspecialchars(__('manual_s2_f5_t')); ?></h3>
                            <p><?php echo htmlspecialchars(__('manual_s2_f5_d')); ?></p>
                        </div>
                        <div class="feature-card">
                            <h3><?php echo htmlspecialchars(__('manual_s2_f6_t')); ?></h3>
                            <p><?php echo htmlspecialchars(__('manual_s2_f6_d')); ?></p>
                        </div>
                    </div>
                </section>

                <section class="manual-section" id="s3">
                    <h2><?php echo htmlspecialchars(__('manual_s3_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s3_p1')); ?></p>
                    <p><?php echo htmlspecialchars(__('manual_s3_p2')); ?></p>
                    <ul>
                        <li><?php echo htmlspecialchars(__('manual_s3_li1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s3_li2')); ?></li>
                    </ul>
                    <p><?php echo htmlspecialchars(__('manual_s3_p3')); ?></p>
                    <div class="manual-tip"><?php echo htmlspecialchars(__('manual_s3_tip')); ?></div>
                </section>

                <section class="manual-section" id="s4">
                    <h2><?php echo htmlspecialchars(__('manual_s4_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s4_p1')); ?></p>
                    <ol>
                        <li><?php echo htmlspecialchars(__('manual_s4_step1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s4_step2')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s4_step3')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s4_step4')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s4_step5')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s4_step6')); ?></li>
                    </ol>
                    <p><strong><?php echo htmlspecialchars(__('manual_s4_note')); ?></strong></p>
                    <ul>
                        <li><?php echo htmlspecialchars(__('manual_s4_n1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s4_n2')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s4_n3')); ?></li>
                    </ul>
                </section>

                <section class="manual-section" id="s5">
                    <h2><?php echo htmlspecialchars(__('manual_s5_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s5_p1')); ?></p>
                    <ul>
                        <li><?php echo htmlspecialchars(__('manual_s5_li1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s5_li2')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s5_li3')); ?></li>
                    </ul>
                    <div class="manual-tip"><?php echo htmlspecialchars(__('manual_s5_tip')); ?></div>
                </section>

                <section class="manual-section" id="s6">
                    <h2><?php echo htmlspecialchars(__('manual_s6_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s6_p1')); ?></p>
                    <ul>
                        <li><?php echo htmlspecialchars(__('manual_s6_li1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s6_li2')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s6_li3')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s6_li4')); ?></li>
                    </ul>
                    <p><?php echo htmlspecialchars(__('manual_s6_p2')); ?></p>
                </section>

                <section class="manual-section" id="s7">
                    <h2><?php echo htmlspecialchars(__('manual_s7_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s7_p1')); ?></p>
                    <ol>
                        <li><?php echo htmlspecialchars(__('manual_s7_step1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s7_step2')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s7_step3')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s7_step4')); ?></li>
                    </ol>
                </section>

                <section class="manual-section" id="s8">
                    <h2><?php echo htmlspecialchars(__('manual_s8_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s8_p1')); ?></p>
                    <ul>
                        <li><?php echo htmlspecialchars(__('manual_s8_li1')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s8_li2')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s8_li3')); ?></li>
                        <li><?php echo htmlspecialchars(__('manual_s8_li4')); ?></li>
                    </ul>
                </section>

                <section class="manual-section" id="s9">
                    <h2><?php echo htmlspecialchars(__('manual_s9_title')); ?></h2>
                    <p><?php echo htmlspecialchars(__('manual_s9_p1')); ?></p>
                    <p><?php echo htmlspecialchars(__('manual_s9_p2')); ?></p>
                </section>

                <section class="manual-section" id="s10">
                    <h2><?php echo htmlspecialchars(__('manual_s10_title')); ?></h2>
                    <div class="faq-item">
                        <strong><?php echo htmlspecialchars(__('manual_s10_q1')); ?></strong>
                        <p><?php echo htmlspecialchars(__('manual_s10_a1')); ?></p>
                    </div>
                    <div class="faq-item">
                        <strong><?php echo htmlspecialchars(__('manual_s10_q2')); ?></strong>
                        <p><?php echo htmlspecialchars(__('manual_s10_a2')); ?></p>
                    </div>
                    <div class="faq-item">
                        <strong><?php echo htmlspecialchars(__('manual_s10_q3')); ?></strong>
                        <p><?php echo htmlspecialchars(__('manual_s10_a3')); ?></p>
                    </div>
                    <div class="faq-item">
                        <strong><?php echo htmlspecialchars(__('manual_s10_q4')); ?></strong>
                        <p><?php echo htmlspecialchars(__('manual_s10_a4')); ?></p>
                    </div>
                </section>
            </main>
        </div>

        <?php include __DIR__ . '/../includes/footer.php'; ?>
    </div>

    <script>
        (function () {
            var links = document.querySelectorAll('.manual-toc a');
            var sections = [];
            for (var i = 0; i < links.length; i++) {
                var id = links[i].getAttribute('href').replace('#', '');
                var el = document.getElementById(id);
                if (el) sections.push({ link: links[i], el: el });
            }

            function onScroll() {
                var current = sections[0] ? sections[0].link : null;
                for (var i = 0; i < sections.length; i++) {
                    var rect = sections[i].el.getBoundingClientRect();
                    if (rect.top <= 80) current = sections[i].link;
                }
                for (var j = 0; j < links.length; j++) {
                    links[j].className = (links[j] === current) ? 'active' : '';
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
</body>
</html>
