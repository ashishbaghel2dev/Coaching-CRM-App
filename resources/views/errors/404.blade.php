<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | Youth Group</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: #172033;
            font-family: Arial, Helvetica, sans-serif;
            background:
                linear-gradient(135deg, rgba(0, 86, 179, .08), rgba(20, 148, 119, .08)),
                #f4f7fb;
        }

        .error-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px;
        }

        .error-panel {
            width: 100%;
            max-width: 860px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #dde5ef;
            border-radius: 8px;
            box-shadow: 0 24px 70px rgba(23, 32, 51, .12);
        }

        .error-grid {
            display: grid;
            grid-template-columns: 42% 58%;
            min-height: 420px;
        }

        .brand-side {
            padding: 44px;
            color: #fff;
            background: #0056b3;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-mark {
            width: 76px;
            height: 76px;
            border-radius: 8px;
            background: #fff;
            padding: 8px;
        }

        .brand-mark img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-side h1 {
            margin: 26px 0 10px;
            font-size: 62px;
            line-height: 1;
            font-weight: 800;
            letter-spacing: 0;
        }

        .brand-side p {
            margin: 0;
            color: rgba(255, 255, 255, .86);
            font-size: 15px;
            line-height: 1.6;
        }

        .content-side {
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .status-chip {
            display: inline-flex;
            width: fit-content;
            gap: 8px;
            align-items: center;
            padding: 8px 12px;
            border-radius: 6px;
            color: #0056b3;
            background: #eef6ff;
            font-size: 13px;
            font-weight: 700;
        }

        h2 {
            margin: 18px 0 10px;
            color: #111827;
            font-size: 30px;
            line-height: 1.2;
        }

        .lead {
            margin: 0 0 24px;
            max-width: 440px;
            color: #5b6472;
            font-size: 15px;
            line-height: 1.65;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 16px;
            border-radius: 6px;
            border: 1px solid #0056b3;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .btn-primary {
            color: #fff;
            background: #0056b3;
        }

        .btn-light {
            color: #0056b3;
            background: #fff;
        }

        .hint {
            margin-top: 26px;
            padding-top: 16px;
            border-top: 1px solid #edf1f5;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 760px) {
            .error-grid {
                grid-template-columns: 1fr;
            }

            .brand-side,
            .content-side {
                padding: 30px;
            }

            .brand-side h1 {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>
<main class="error-page">
    <section class="error-panel">
        <div class="error-grid">
            <div class="brand-side">
                <div>
                    <div class="brand-mark">
                        <img src="{{ asset('logo.png') }}" alt="Youth Group">
                    </div>
                    <h1>404</h1>
                    <p>The page may have moved, been renamed, or never existed.</p>
                </div>
                <p>Youth Group Admin & Student Portal</p>
            </div>

            <div class="content-side">
                <span class="status-chip"><i class="fa-solid fa-magnifying-glass"></i> Page not found</span>
                <h2>This link does not lead anywhere useful.</h2>
                <p class="lead">Check the address, use the dashboard navigation, or return to the previous page to continue your work.</p>

                <div class="actions">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('login') }}" class="btn btn-primary">
                        <i class="fa-solid fa-arrow-left"></i> Go Back
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-light">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                </div>

                <div class="hint">
                    If this happened from a menu button, please share the page URL with the admin team.
                </div>
            </div>
        </div>
    </section>
</main>
</body>
</html>
