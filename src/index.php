<?php
$query = '';
$response_data = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['query'])) {
        // Handle Predict request
        $query = trim($_POST['query']);
        $data = json_encode(['query' => $query]);

        // Jika request via AJAX, jadikan sebagai proxy SSE
        if (isset($_POST['ajax'])) {
            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache');
            header('Connection: keep-alive');
            header('X-Accel-Buffering: no'); // Penting untuk Nginx agar tidak membuffer SSE

            $ch = curl_init('http://ml:5000/predict');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data)
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);
            
            // Forward setiap chunk langsung ke output buffer browser
            curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($curl, $chunk) {
                echo $chunk;
                @ob_flush();
                @flush();
                return strlen($chunk);
            });
            
            curl_exec($ch);
            curl_close($ch);
            exit;
        } else {
            // Non-AJAX fallback (meski sekarang tidak dipakai karena frontend murni AJAX)
            $ch = curl_init('http://ml:5000/predict');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data)
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);
            $result = curl_exec($ch);
            curl_close($ch);
            $response_data = json_decode($result, true); // (Asumsinya response dari ML kini stream, jadi fallback ini tidak sepenuhnya valid, tp ok utk now)
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Support AI Assistant</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --accent: #10b981;
            --border: rgba(255, 255, 255, 0.1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.6s ease-out forwards;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
            background: linear-gradient(to right, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header p {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .search-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .input-group {
            position: relative;
        }

        input[type="text"] {
            width: 100%;
            padding: 16px 20px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
        }

        input[type="text"]::placeholder {
            color: #64748b;
        }

        input[type="text"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        button.btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.1s ease;
            font-family: 'Inter', sans-serif;
        }

        button.btn-primary:hover {
            background: var(--primary-hover);
        }

        button.btn-primary:active {
            transform: scale(0.98);
        }

        .result-container {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid var(--border);
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.2);
            color: var(--accent);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .response-box {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid var(--accent);
            line-height: 1.6;
            font-size: 15px;
        }

        .error-box {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="glass-card">
            <div class="header">
                <h1>IT Support AI</h1>
                <p>Sistem asisten cerdas yang menganalisis dan memberikan<br>solusi otomatis untuk kendala teknis Anda.
                </p>
            </div>

            <form method="POST" class="search-form">
                <div class="input-group">
                    <input type="text" name="query" placeholder="Ketik masalah Anda di sini..."
                        value="<?= htmlspecialchars($query) ?>" required autocomplete="off">
                </div>
                <button type="submit" class="btn-primary">Temukan Solusi</button>
            </form>

            <?php if ($error): ?>
                <div class="error-box">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($response_data && isset($response_data['label'])): ?>
                <div class="result-container">
                    <span class="badge">Kategori: <?= htmlspecialchars($response_data['label']) ?></span>
                    <div class="response-box">
                        <?= nl2br(htmlspecialchars($response_data['response'])) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

<script>
document.querySelector('.search-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const form = this;
    const button = form.querySelector('button');
    const input = form.querySelector('input[name="query"]');
    const query = input.value.trim();
    if (!query) return;

    // Show loading state
    const originalText = button.innerHTML;
    button.innerHTML = '✨ AI Sedang Berpikir...';
    button.disabled = true;

    // Remove old result & error
    const oldResult = document.querySelector('.result-container');
    if (oldResult) oldResult.remove();
    const oldError = document.querySelector('.error-box');
    if (oldError) oldError.remove();

    const formData = new FormData(form);
    formData.append('ajax', '1');

    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) throw new Error("Terjadi kesalahan jaringan.");
        
        const reader = response.body.getReader();
        const decoder = new TextDecoder('utf-8');

        // Setup container for real-time text
        const container = document.createElement('div');
        container.className = 'result-container';
        
        const badge = document.createElement('span');
        badge.className = 'badge';
        badge.innerText = 'Kategori: gemini';
        
        const box = document.createElement('div');
        box.className = 'response-box';
        box.innerHTML = '';
        
        container.appendChild(badge);
        container.appendChild(box);
        document.querySelector('.glass-card').appendChild(container);
        
        let rawText = "";

        while (true) {
            const { done, value } = await reader.read();
            if (done) break;
            
            const chunkText = decoder.decode(value, { stream: true });
            const lines = chunkText.split('\n');
            
            for (let line of lines) {
                if (line.startsWith('data: ')) {
                    const dataStr = line.substring(6).trim();
                    if (dataStr === '"[DONE]"') {
                        // Stream finished
                        break;
                    } else if (dataStr === '"[ERROR]"') {
                        box.innerHTML += '<br><br><span style="color:red;">Error saat menghasilkan teks.</span>';
                    } else if (dataStr) {
                        try {
                            const parsed = JSON.parse(dataStr);
                            rawText += parsed;
                            box.innerHTML = rawText.replace(/\n/g, '<br>');
                        } catch (e) {
                            // JSON parse error, ignore partial chunks
                        }
                    }
                }
            }
        }
    } catch (err) {
        showError(err.message || 'Terjadi kesalahan jaringan.');
    } finally {
        button.innerHTML = originalText;
        button.disabled = false;
    }
});

function showError(msg) {
    const box = document.createElement('div');
    box.className = 'error-box';
    box.innerText = msg;
    document.querySelector('.glass-card').appendChild(box);
}
</script>
</body>

</html>