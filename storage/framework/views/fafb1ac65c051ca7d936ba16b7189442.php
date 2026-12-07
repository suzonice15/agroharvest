<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome — <?php echo e(config('app.name')); ?></title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html, body { height: 100%; }

        body {
            margin: 0;
            display: grid;
            place-items: center;
            padding: clamp(1.25rem, 4vw, 3rem);
            background: #0d1210;
            color: #f3f1ea;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* Soft ambient light behind the card */
        .aurora {
            position: fixed;
            inset: -30vmax;
            background:
                radial-gradient(38vmax 38vmax at 22% 26%, rgba(156, 181, 154, 0.20), transparent 65%),
                radial-gradient(34vmax 34vmax at 80% 18%, rgba(201, 169, 106, 0.14), transparent 65%),
                radial-gradient(40vmax 40vmax at 62% 88%, rgba(94, 129, 116, 0.18), transparent 70%);
            filter: blur(10px);
            pointer-events: none;
        }

        .shell {
            position: relative;
            width: 100%;
            max-width: 56rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
        }

        .card {
            width: 100%;
            padding: clamp(2.5rem, 7vw, 5.5rem) clamp(1.5rem, 6vw, 4.5rem);
            text-align: center;
            border: 1px solid rgba(243, 241, 234, 0.10);
            border-radius: 28px;
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.055), rgba(255, 255, 255, 0.02));
            box-shadow: 0 40px 120px -40px rgba(0, 0, 0, 0.75), inset 0 1px 0 rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(14px);
            animation: rise 0.9s cubic-bezier(0.2, 0.7, 0.2, 1) both;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.85rem;
            border: 1px solid rgba(201, 169, 106, 0.35);
            border-radius: 999px;
            color: #d8bd85;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #9cb59a;
            box-shadow: 0 0 12px #9cb59a;
        }

        h1 {
            margin: clamp(1.25rem, 3vw, 2rem) 0 0;
            font-family: "Iowan Old Style", "Palatino Linotype", Palatino, Georgia, serif;
            font-weight: 500;
            font-size: clamp(3.5rem, 12vw, 7rem);
            line-height: 0.95;
            letter-spacing: -0.04em;
        }

        h1 .dot { color: #c9a96a; }

        .lead {
            max-width: 34rem;
            margin: 1.4rem auto 0;
            color: rgba(243, 241, 234, 0.68);
            font-size: clamp(0.95rem, 2vw, 1.08rem);
            line-height: 1.7;
        }

        .rule {
            width: min(18rem, 60%);
            height: 1px;
            margin: clamp(1.75rem, 4vw, 2.5rem) auto;
            background: linear-gradient(90deg, transparent, rgba(201, 169, 106, 0.45), transparent);
        }

        .hint {
            margin: 0;
            color: rgba(243, 241, 234, 0.45);
            font-size: 0.85rem;
            line-height: 1.8;
        }

        code {
            padding: 0.14em 0.42em;
            border: 1px solid rgba(243, 241, 234, 0.12);
            border-radius: 6px;
            background: rgba(0, 0, 0, 0.25);
            color: #d8bd85;
            font-family: ui-monospace, "Cascadia Code", Consolas, monospace;
            font-size: 0.82em;
        }

        footer {
            color: rgba(243, 241, 234, 0.3);
            font-size: 0.72rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(18px) scale(0.99); }
            to   { opacity: 1; transform: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .card { animation: none; }
        }
    </style>
</head>
<body>
    <div class="aurora" aria-hidden="true"></div>

    <main class="shell">
        <section class="card">
            <span class="badge">Laravel <?php echo e(app()->version()); ?></span>

            <h1>Welcome<span class="dot">.</span></h1>

            <p class="lead">
                Your application is up and running with a single home route.
                Everything else has been cleared away for a clean start.
            </p>

            <div class="rule" role="presentation"></div>

            <p class="hint">
                Start building in <code>routes/web.php</code> and
                <code>resources/views/welcome.blade.php</code>
            </p>
        </section>

        <footer><?php echo e(config('app.name')); ?> · <?php echo e(now()->year); ?></footer>
    </main>
</body>
</html>
<?php /**PATH D:\Work\My Personal Client\gobindo\resources\views/welcome.blade.php ENDPATH**/ ?>