<?php

require_once __DIR__ . '/vendor/autoload.php';

use TrueServiceTime\Application\Factory\TimeServiceFactory;

$result = null;
$error = null;
$ipAddress = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ipAddress = $_POST['ip'] ?? null;
    
    try {
        $service = TimeServiceFactory::create();
        $clock = $ipAddress ? $service->getServerTime($ipAddress) : $service->getServerTime();
        
        $now = $clock->now();
        
        $result = [
            'datetime' => $now->format('Y-m-d H:i:s'),
            'iso8601' => $now->format('c'),
            'timezone' => $now->getTimezone()->getName(),
            'offset' => $now->format('P'),
            'timestamp' => $now->getTimestamp(),
            'ip_used' => $ipAddress ?: 'Auto-detected',
        ];
    } catch (\Exception $e) {
        $error = $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>True Service Time - Test Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .hint {
            margin-top: 6px;
            font-size: 12px;
            color: #999;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .result {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .result h2 {
            color: #333;
            margin-bottom: 16px;
            font-size: 18px;
        }
        
        .result-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .result-item:last-child {
            border-bottom: none;
        }
        
        .result-label {
            color: #666;
            font-weight: 500;
            font-size: 14px;
        }
        
        .result-value {
            color: #333;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            font-weight: 600;
        }
        
        .error {
            margin-top: 30px;
            padding: 16px;
            background: #fee;
            border-left: 4px solid #f44;
            border-radius: 8px;
            color: #c33;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            background: #667eea;
            color: white;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🕐 True Service Time</h1>
        <p class="subtitle">Get accurate server time based on IP geolocation <span class="badge">PSR-20</span></p>
        
        <form method="POST">
            <div class="form-group">
                <label for="ip">IP Address (optional)</label>
                <input 
                    type="text" 
                    id="ip" 
                    name="ip" 
                    placeholder="e.g., 8.8.8.8"
                    value="<?= htmlspecialchars($ipAddress ?? '') ?>"
                >
                <div class="hint">Leave empty for automatic IP detection</div>
            </div>
            
            <div style="display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap;">
                <button type="button" onclick="document.getElementById('ip').value='195.138.78.1'" style="width: auto; padding: 8px 12px; font-size: 13px; background: #28a745;">🇺🇦 Kyiv</button>
                <button type="button" onclick="document.getElementById('ip').value='8.8.8.8'" style="width: auto; padding: 8px 12px; font-size: 13px; background: #17a2b8;">🇺🇸 USA</button>
                <button type="button" onclick="document.getElementById('ip').value='212.27.48.10'" style="width: auto; padding: 8px 12px; font-size: 13px; background: #ffc107; color: #333;">🇫🇷 Paris</button>
                <button type="button" onclick="document.getElementById('ip').value='81.149.11.1'" style="width: auto; padding: 8px 12px; font-size: 13px; background: #6c757d;">🇬🇧 London</button>
                <button type="button" onclick="document.getElementById('ip').value=''" style="width: auto; padding: 8px 12px; font-size: 13px; background: #dc3545;">🌍 Auto</button>
            </div>
            
            <button type="submit">Get Server Time</button>
        </form>
        
        <?php if ($error): ?>
            <div class="error">
                <strong>Error:</strong> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($result): ?>
            <div class="result">
                <h2>✅ Result</h2>
                
                <div class="result-item">
                    <span class="result-label">IP Address:</span>
                    <span class="result-value"><?= htmlspecialchars($result['ip_used']) ?></span>
                </div>
                
                <div class="result-item">
                    <span class="result-label">Date & Time:</span>
                    <span class="result-value"><?= htmlspecialchars($result['datetime']) ?></span>
                </div>
                
                <div class="result-item">
                    <span class="result-label">Timezone:</span>
                    <span class="result-value"><?= htmlspecialchars($result['timezone']) ?></span>
                </div>
                
                <div class="result-item">
                    <span class="result-label">UTC Offset:</span>
                    <span class="result-value"><?= htmlspecialchars($result['offset']) ?></span>
                </div>
                
                <div class="result-item">
                    <span class="result-label">ISO 8601:</span>
                    <span class="result-value"><?= htmlspecialchars($result['iso8601']) ?></span>
                </div>
                
                <div class="result-item">
                    <span class="result-label">Unix Timestamp:</span>
                    <span class="result-value"><?= htmlspecialchars($result['timestamp']) ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
