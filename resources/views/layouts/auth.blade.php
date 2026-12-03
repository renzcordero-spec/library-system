<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'LibraFlow')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            color: #334155;
            background: linear-gradient(
                135deg,
                #e0edff,
                #f3e8ff,
                #e1f5ed
            );
            padding: 24px;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            padding: 36px;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 15px 45px rgba(71, 85, 105, 0.10);
        }

        .brand {
            text-align: center;
            color: #647bb6;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 24px;
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dbe3ee;
            border-radius: 12px;
            background: #f8fafc;
            font-size: 14px;
            color: #334155;
        }

        input:focus {
            outline: 2px solid #bfdbfe;
            border-color: #93c5fd;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #dbeafe;
            color: #31538c;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #bfdbfe;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #647bb6;
            text-decoration: none;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 20px;
        }

        .help-text {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

    <main class="auth-card">

        <div class="brand">LibraFlow</div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('status'))
            <div class="alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
