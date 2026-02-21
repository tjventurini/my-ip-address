<?php
$raw = $_SERVER['HTTP_X_FORWARDED_FOR']
    ?? $_SERVER['HTTP_X_REAL_IP']
    ?? $_SERVER['REMOTE_ADDR']
    ?? null;

// X-Forwarded-For can contain a comma-separated list; take the first
if ($raw && str_contains($raw, ',')) {
    $raw = trim(explode(',', $raw)[0]);
}

$ipv4 = null;
$ipv6 = null;

if ($raw) {
    // IPv4-mapped IPv6 address (e.g. ::ffff:192.168.1.1)
    if (preg_match('/^::ffff:(\d+\.\d+\.\d+\.\d+)$/i', $raw, $matches)) {
        $ipv4 = $matches[1];
    } elseif (filter_var($raw, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        $ipv4 = $raw;
    } elseif (filter_var($raw, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
        $ipv6 = $raw;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My IP Address</title>
    <link rel="icon" href="/favicon.ico">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            font-family: system-ui, -apple-system, sans-serif;
            color: #f8fafc;
        }

        .cards {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            width: 100%;
            max-width: 600px;
            padding: 1rem;
        }

        .card {
            text-align: center;
            padding: 2.5rem 3rem;
            background: #1e293b;
            border-radius: 1rem;
            border: 1px solid #334155;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        }

        .card.inactive {
            opacity: 0.4;
        }

        .label {
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 1rem;
        }

        .ip {
            font-size: 2.5rem;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            color: #38bdf8;
            letter-spacing: 0.05em;
            word-break: break-all;
        }

        .ip.empty {
            font-size: 1.5rem;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="cards">
        <div class="card <?= $ipv4 ? '' : 'inactive' ?>">
            <p class="label">IPv4</p>
            <?php if ($ipv4): ?>
                <p class="ip"><?= htmlspecialchars($ipv4) ?></p>
            <?php else: ?>
                <p class="ip empty">Not detected</p>
            <?php endif; ?>
        </div>

        <div class="card <?= $ipv6 ? '' : 'inactive' ?>">
            <p class="label">IPv6</p>
            <?php if ($ipv6): ?>
                <p class="ip"><?= htmlspecialchars($ipv6) ?></p>
            <?php else: ?>
                <p class="ip empty">Not detected</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
