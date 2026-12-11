<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Under Maintenance</title>

    <style>
        :root {
            --bg: #0a0a0a;
            /* black */
            --card: #ffffff;
            /* white */
            --border: #e5e5e5;
            --text: #0a0a0a;
            --muted: #525252;
            --accent: #dc2626;
            /* red */
            --accent-soft: #fee2e2;
            --accent-dark: #b91c1c;
            --track: #f5f5f5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .card {
            width: 100%;
            max-width: 480px;
            text-align: center;
            background: var(--card);
            border-radius: 16px;
            padding: 44px 32px 36px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .5);
        }

        .icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 24px;
            border-radius: 50%;
            background: var(--accent-soft);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon svg {
            animation: swing 2.4s ease-in-out infinite;
            transform-origin: 50% 50%;
        }

        @keyframes swing {

            0%,
            100% {
                transform: rotate(-12deg);
            }

            50% {
                transform: rotate(12deg);
            }
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            border-radius: 9999px;
            background: var(--accent-soft);
            color: var(--accent-dark);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .02em;
            margin-bottom: 16px;
        }

        .badge .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
            animation: pulse 1.6s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: .4;
                transform: scale(.8);
            }
        }

        h1 {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            line-height: 1.7;
            color: var(--muted);
        }

        .progress {
            height: 6px;
            margin: 28px auto 0;
            max-width: 280px;
            border-radius: 9999px;
            background: var(--track);
            overflow: hidden;
        }

        .progress span {
            display: block;
            height: 100%;
            width: 40%;
            border-radius: 9999px;
            background: var(--accent);
            animation: slide 1.8s ease-in-out infinite;
        }

        @keyframes slide {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(260%);
            }
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 32px 0 20px;
        }

        .contact {
            font-size: 12px;
        }

        .contact a {
            color: var(--accent-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .contact a:hover {
            text-decoration: underline;
        }

        @media (prefers-reduced-motion: reduce) {

            .icon svg,
            .badge .dot,
            .progress span {
                animation: none;
            }
        }
    </style>
</head>

<body>

    <main class="card" role="main">

        <div class="icon" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
            </svg>
        </div>

        <span class="badge">
            <span class="dot"></span>
            Scheduled Maintenance
        </span>

        <h1>We'll be back soon!</h1>

        <p>
            Our website is currently undergoing scheduled maintenance to improve your experience.
            Thank you for your patience &mdash; we expect to be back online shortly.
        </p>

        <div class="progress" role="progressbar" aria-label="Maintenance in progress">
            <span></span>
        </div>

        <div class="divider"></div>

        <p class="contact">
            Need help? Contact us at
            <a href="mailto:info@example.com">customer.relations@toyota-baguio.com</a>
        </p>

    </main>

</body>

</html>