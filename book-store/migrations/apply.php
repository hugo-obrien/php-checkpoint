<?php
// Применение миграций: php migrations/apply.php
// Читает sql-файлы из этой папки по порядку и выполняет их через PDO.

$config = require __DIR__ . '/../eshop/core/config.php';

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $config['host'], $config['port'] ?? '3306', $config['name'], $config['charset'] ?? 'utf8mb4'),
    $config['user'],
    $config['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$files = glob(__DIR__ . '/*.sql');
sort($files);

foreach ($files as $file) {
    $sql = file_get_contents($file);
    $base = basename($file);

    if (strpos($sql, '-- @PROC') !== false) {
        // Файл процедур: каждый блок между @PROC и @END.
        preg_match_all(
            '/-- @PROC\s+\S+\s*\n(.*?)\n-- @END/s',
            $sql,
            $matches,
            PREG_SET_ORDER
        );
        foreach ($matches as $m) {
            $pdo->exec($m[1]);
        }
        echo "$base: " . count($matches) . " процедур(ы) обновлены\n";
    } else {
        // Файл без процедур: отбрасываем комментарии и выполняем по одному оператору через ;.
        $clean = implode("\n", array_filter(
            array_map('trim', explode("\n", $sql)),
            function ($line) { return $line === '' || strpos($line, '--') !== 0; }
        ));
        foreach (array_filter(array_map('trim', explode(';', $clean))) as $statement) {
            if ($statement !== '') {
                $pdo->exec($statement);
            }
        }
        echo "$base: применено\n";
    }
}

echo "Готово.\n";
