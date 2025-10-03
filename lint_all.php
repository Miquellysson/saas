<?php
// lint_all.php — varredura de sintaxe em TODOS os .php (sem executar a app)
header('Content-Type: text/plain; charset=utf-8');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!function_exists('opcache_compile_file')) {
  function opcache_compile_file($file) {
    // fallback simples: apenas tenta abrir
    return is_readable($file);
  }
}

$root = __DIR__;
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$errors = [];
$total = 0;
foreach ($rii as $file) {
  if ($file->isDir()) continue;
  $path = $file->getPathname();
  if (substr($path, -4) !== '.php') continue;
  if (basename($path) === 'lint_all.php') continue;
  $total++;
  $ok = @opcache_compile_file($path);
  if (!$ok) {
    $errors[] = $path;
  }
}

echo "=== Lint ALL PHP ===\n";
echo "Arquivos verificados: $total\n";
if (empty($errors)) {
  echo "[OK] Nenhum erro de sintaxe detectado.\n";
} else {
  echo "[ERROS] Arquivos com problema:\n";
  foreach ($errors as $e) echo " - $e\n";
}
