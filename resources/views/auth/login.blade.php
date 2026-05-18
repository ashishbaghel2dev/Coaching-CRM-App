<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Youth Group</title>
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

        .login-page {
            min-height: 100vh;
            display: table;
            width: 100%;
            padding: 28px;
        }

        .login-shell {
            display: table-cell;
            vertical-align: middle;
        }

        .login-panel {
            width: 100%;
            max-width: 980px;
            margin: 0 auto;
            overflow: hidden;
            background: #fff;
            border: 1px solid #dde5ef;
            border-radius: 8px;
            box-shadow: 0 24px 70px rgba(23, 32, 51, .12);
        }

        .panel-table {
            width: 100%;
            border-collapse: collapse;
        }

        .brand-side,
        .form-side {
            width: 50%;
            padding: 44px;
            vertical-align: middle;
        }

        .brand-side {
            color: #fff;
            background: #0056b3;
        }

        .brand-mark {
            width: 76px;
            height: 76px;
            margin-bottom: 24px;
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
            margin: 0 0 12px;
            font-size: 32px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: 0;
        }

        .brand-side p {
            margin: 0;
            max-width: 360px;
            color: rgba(255, 255, 255, .86);
            font-size: 15px;
            line-height: 1.6;
        }

        .role-list {
            width: 100%;
            margin-top: 34px;
            border-collapse: collapse;
        }

        .role-list td {
            padding: 10px 0;
            color: rgba(255, 255, 255, .9);
            font-size: 13px;
            border-top: 1px solid rgba(255, 255, 255, .2);
        }

        .role-icon {
            width: 34px;
            font-weight: bold;
            color: #b8f3df;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h2 {
            margin: 0 0 8px;
            color: #111827;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: 0;
        }

        .form-header p {
            margin: 0;
            color: #667085;
            font-size: 14px;
            line-height: 1.5;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #344054;
            font-size: 13px;
            font-weight: 700;
        }

        .field input {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            color: #101828;
            font-size: 15px;
            border: 1px solid #cfd8e3;
            border-radius: 6px;
            background: #fff;
            outline: none;
        }

        .field input:focus {
            border-color: #0056b3;
            box-shadow: 0 0 0 4px rgba(0, 86, 179, .12);
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 78px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 8px;
            min-width: 58px;
            height: 34px;
            border: 0;
            border-radius: 5px;
            color: #0056b3;
            background: #eef5ff;
            font-size: 12px;
            font-weight: 800;
            line-height: 34px;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .password-toggle:hover {
            background: #dbeafe;
        }

        .password-toggle:focus {
            outline: 2px solid rgba(0, 86, 179, .35);
            outline-offset: 2px;
        }

        .login-button {
            width: 100%;
            min-height: 50px;
            margin-top: 8px;
            border: 0;
            border-radius: 6px;
            color: #fff;
            background: #0056b3;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
        }

        .login-button:hover {
            background: #004a99;
        }

        .help-line {
            margin-top: 18px;
            color: #667085;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 760px) {
            .login-page {
                display: block;
                padding: 18px;
            }

            .login-shell {
                display: block;
            }

            .panel-table,
            .panel-table tbody,
            .panel-table tr,
            .brand-side,
            .form-side {
                display: block;
                width: 100%;
            }

            .brand-side,
            .form-side {
                padding: 28px 22px;
            }

            .brand-side h1 {
                font-size: 26px;
            }

            .form-header h2 {
                font-size: 24px;
            }

            .role-list {
                margin-top: 22px;
            }
        }
    </style>
</head>
<body>
@include('shared.toasts')

<main class="login-page">
    <div class="login-shell">
        <section class="login-panel">
            <table class="panel-table">
                <tr>
                    <td class="brand-side">
                        <div class="brand-mark">
                            <img src="https://youthgroup.in/logo.jpeg" alt="Youth Group Logo">
                        </div>
                        <h1>Youth Group Management</h1>
                        <p>Sign in to manage students, attendance, fees, invoices, and daily institute operations.</p>

                        <table class="role-list">
                            <tr>
                                <td class="role-icon">A</td>
                                <td>Admin dashboard access</td>
                            </tr>
                            <tr>
                                <td class="role-icon">T</td>
                                <td>Teacher timetable and attendance tools</td>
                            </tr>
                            <tr>
                                <td class="role-icon">S</td>
                                <td>Student portal for fees and records</td>
                            </tr>
                        </table>
                    </td>
                    <td class="form-side">
                        <div class="form-header">
                            <h2>Welcome back</h2>
                            <p>Use your assigned username and password to continue.</p>
                        </div>

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf

                            <div class="field">
                                <label for="username">Username</label>
                                <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
                            </div>

                            <div class="field">
                                <label for="password">Password</label>
                                <div class="password-wrap">
                                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                                    <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false">Show</button>
                                </div>
                            </div>

                            <button type="submit" class="login-button">Login</button>
                        </form>

                        <div class="help-line">Contact admin if your account is blocked or password is incorrect.</div>
                    </td>
                </tr>
            </table>
        </section>
    </div>
</main>
<script>
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-password-toggle'));

            if (! input) {
                return;
            }

            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.textContent = isHidden ? 'Hide' : 'Show';
            button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            button.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        });
    });
</script>
</body>
</html>
