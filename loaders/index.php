<?php
$idRaw = $_GET['id'] ?? '';
$id = preg_replace('/[^a-zA-Z0-9_-]/', '', $idRaw);

if ($id !== '') {
    $codeFile = __DIR__ . '/codes/' . $id . '.lua';
    $displayId = $id;
    $rawUrl = '/' . $id . '?raw=1';
} else {
    $codeFile = __DIR__ . '/code.lua';
    $displayId = 'code';
    $rawUrl = '?raw=1';
}

function isBrowserRequest() {
    if (isset($_GET['raw'])) return false;
    if (isset($_GET['view'])) return true;
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $secFetch = $_SERVER['HTTP_SEC_FETCH_MODE'] ?? '';
    if ($secFetch === 'navigate') return true;
    if (strpos($accept, 'text/html') !== false && strpos($ua, 'Mozilla') !== false) return true;
    return false;
}

if (!isBrowserRequest()) {
    if (!file_exists($codeFile)) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo '-- not found';
        exit;
    }
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    header('Vary: User-Agent, Accept');
    readfile($codeFile);
    exit;
}

$code = file_exists($codeFile) ? file_get_contents($codeFile) : '-- file tidak ditemukan';
$escaped = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($displayId, ENT_QUOTES, 'UTF-8'); ?> - Viewer</title>
<style>
body { margin: 0; background: #0d1117; color: #e6edf3; font-family: monospace; }
.top { padding: 14px 16px; display: flex; gap: 10px; align-items: center; justify-content: space-between; border-bottom: 1px solid #30363d; }
button, a.btn { background: #21262d; color: #fff; border: 1px solid #30363d; padding: 8px 12px; border-radius: 8px; text-decoration: none; cursor: pointer; font-family: inherit; }
pre { margin: 0; padding: 16px; overflow: auto; white-space: pre; font-size: 13px; line-height: 1.5; }
</style>
</head>
<body>
<div class="top">
<b><?php echo htmlspecialchars($displayId, ENT_QUOTES, 'UTF-8'); ?></b>
<div>
<a class="btn" href="<?php echo htmlspecialchars($rawUrl, ENT_QUOTES, 'UTF-8'); ?>">Raw</a>
<button onclick="copyCode()">Copy</button>
</div>
</div>
<pre id="codeBox"><code><?php echo $escaped; ?></code></pre>
<script>
function copyCode() {
  const t = document.getElementById('codeBox').innerText;
  navigator.clipboard.writeText(t).then(() => alert('copied'));
}
</script>
</body>
</html>
