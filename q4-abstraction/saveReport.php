declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    if ($basename === '' || basename($basename) !== $basename) {
        throw new InvalidArgumentException(
            "Invalid report filename."
        );
    }

    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        if (!mkdir($outputFolder, 0777, true) && !is_dir($outputFolder)) {
            throw new RuntimeException(
                "Unable to create output folder."
            );
        }
    }

    $filePath = $outputFolder . '/'
        . $basename . '.' . $e->getFileExtension();

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException(
            "Unable to save report."
        );
    }

    return $filePath;
}
