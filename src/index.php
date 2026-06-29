<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aplikasi PHP - Docker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffd6e7 0%, #ffe9c6 40%, #d9f3ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 760px;
            width: 100%;
        }

        .card {
            background: #fffafc;
            border-radius: 24px;
            box-shadow: 0 20px 70px rgba(224, 102, 162, 0.22);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
            border: 1px solid rgba(255, 182, 206, 0.5);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            padding: 38px 30px;
            text-align: center;
        }

        .header.success {
            background: linear-gradient(135deg, #ff8fb1 0%, #ffbf69 100%);
        }

        .header.error {
            background: linear-gradient(135deg, #ff7a7a 0%, #ffcf6b 100%);
        }

        .header h1 {
            color: white;
            font-size: 30px;
            margin-bottom: 10px;
            font-weight: 800;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.16);
        }

        .header p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 16px;
            margin-bottom: 5px;
        }

        .status-icon {
            font-size: 54px;
            margin-bottom: 15px;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.85;
                transform: scale(1.06);
            }
        }

        .body {
            padding: 34px 30px 26px;
            text-align: center;
        }

        .info-box {
            background: #fff7fb;
            padding: 22px;
            border-radius: 16px;
            margin: 20px 0;
            border-left: 5px solid;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.7);
        }

        .info-box.success {
            border-left-color: #ff8fb1;
            background: #fff3f7;
        }

        .info-box.error {
            border-left-color: #ff8a65;
            background: #fff8f0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 0;
            border-bottom: 1px dashed rgba(0, 0, 0, 0.12);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 700;
            color: #8a4b66;
            text-align: left;
        }

        .info-value {
            color: #4d3a4a;
            font-family: 'Courier New', monospace;
            font-weight: 600;
            text-align: right;
            word-break: break-all;
        }

        .success .info-label,
        .success .info-value {
            color: #8a4b66;
        }

        .error .info-label,
        .error .info-value {
            color: #8a4b2e;
        }

        .footer {
            padding: 18px 30px 24px;
            background: #fff7fb;
            text-align: center;
            font-size: 14px;
            color: #8d6b7b;
            border-top: 1px solid #ffe4ee;
        }

        .tech-stack {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .badge {
            background: #e7f8ff;
            color: #2f6f91;
            padding: 7px 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(92, 168, 206, 0.16);
        }

        .badge.docker {
            background: #e8f0ff;
            color: #3764b8;
        }

        .badge.php {
            background: #f4e7ff;
            color: #7b4bb5;
        }

        .badge.mysql {
            background: #fff4e5;
            color: #c96d16;
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 22px;
            }

            .header {
                padding: 28px 20px;
            }

            .body {
                padding: 24px 20px 20px;
            }

            .info-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .info-value {
                text-align: left;
                margin-top: 6px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <?php
        $host = 'db';
        $user = 'root';
        $pass = 'root';
        $db = 'my_first_db';

        $conn = mysqli_connect($host, $user, $pass, $db);

        if (mysqli_connect_errno()) {
            echo '
            <div class="card">
                <div class="header error">
                    <div class="status-icon">😿</div>
                    <h1>Uh-oh, ada yang belum siap</h1>
                    <p>Database belum mau diajak main 😅</p>
                </div>
                <div class="body">
                    <div class="info-box error">
                        <div class="info-row">
                            <span class="info-label">Error:</span>
                            <span class="info-value">' . mysqli_connect_error() . '</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Host:</span>
                            <span class="info-value">' . $host . '</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Database:</span>
                            <span class="info-value">' . $db . '</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Saran:</span>
                            <span class="info-value">Coba cek container Docker lagi ya</span>
                        </div>
                    </div>
                </div>
                <div class="footer">
                    <p>Silakan jalankan: <code>docker-compose up -d</code></p>
                </div>
            </div>
            ';
        } else {
            $version_query = mysqli_query($conn, "SELECT VERSION()");
            $version_row = mysqli_fetch_array($version_query);
            $mysql_version = $version_row[0];

            echo '
            <div class="card">
                <div class="header success">
                    <div class="status-icon">🐰✨</div>
                    <h1>Yay, sistemnya aman dan gemas!</h1>
                    <p>Docker dan database siap bikin project makin cute 🩷</p>
                </div>
                <div class="body">
                    <div class="info-box success">
                        <div class="info-row">
                            <span class="info-label">Status Koneksi:</span>
                            <span class="info-value">🟢 Terhubung dan happy</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Host Database:</span>
                            <span class="info-value">' . $host . '</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Database:</span>
                            <span class="info-value">' . $db . '</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">MySQL Version:</span>
                            <span class="info-value">' . $mysql_version . '</span>
                        </div>
                    </div>

                    <div style="margin-top: 30px;">
                        <p style="margin-bottom: 15px; color: #8a4b66; font-weight: 700;">Tech Stack yang lagi ngambek tapi lucu:</p>
                        <div class="tech-stack">
                            <span class="badge php">PHP 8.2</span>
                            <span class="badge mysql">MySQL 8.0</span>
                            <span class="badge docker">Docker</span>
                            <span class="badge">Apache</span>
                        </div>
                    </div>
                </div>
                <div class="footer">
                    ✨ Selamat datang! Aplikasi Anda siap dipakai dan dipeluk.
                </div>
            </div>
            ';

            mysqli_close($conn);
        }
        ?>
    </div>
</body>

</html>