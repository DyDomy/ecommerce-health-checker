<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'HealthChecker\\';
    $baseDir = __DIR__ . '/src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use HealthChecker\Parser\CsvParser;
use HealthChecker\Parser\XmlParser;
use HealthChecker\Checker\HealthChecker;
use HealthChecker\Report\HtmlReport;
use HealthChecker\Report\CliReport;

function parseArgs(array $argv): array
{
    $file = null;
    $output = 'report.html';

    foreach (array_slice($argv, 1) as $arg) {
        if (strncmp('--output=', $arg, 9) === 0) {
            $output = substr($arg, 9);
        } elseif ($arg[0] !== '-') {
            $file = $arg;
        }
    }

    return [$file, $output];
}

[$inputFile, $outputFile] = parseArgs($argv);

if ($inputFile === null) {
    fwrite(STDERR, "Utilizzo: php check.php <file.csv|file.xml> [--output=report.html]\n");
    exit(1);
}

$ext = strtolower(pathinfo($inputFile, PATHINFO_EXTENSION));

if (!in_array($ext, ['csv', 'tsv', 'xml'], true)) {
    fwrite(STDERR, "Errore: Estensione non supportata '{$ext}'. Usare .csv, .tsv o .xml.\n");
    exit(1);
}

if (!file_exists($inputFile)) {
    fwrite(STDERR, "Errore: il file '{$inputFile}' non esiste.\n");
    exit(1);
}

if (in_array($ext, ['csv', 'tsv'], true)) {
    $parser = new CsvParser();
} else {
    $parser = new XmlParser();
}

$products = $parser->parse($inputFile);

if ($products === null) {
    fwrite(STDERR, "Errore: impossibile leggere il file '{$inputFile}'.\n");
    exit(1);
}

$checker = new HealthChecker($products);
$result = $checker->run();

$cli = new CliReport($result);
echo $cli->render();

$filename = pathinfo($inputFile, PATHINFO_FILENAME);
$html = new HtmlReport($result, $filename);
$htmlContent = $html->render();

if (file_put_contents($outputFile, $htmlContent) === false) {
    fwrite(STDERR, "Errore: impossibile scrivere il file '{$outputFile}'.\n");
    exit(1);
}

echo "\nReport HTML salvato in: {$outputFile}\n";
exit(0);
