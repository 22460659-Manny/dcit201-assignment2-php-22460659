declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
