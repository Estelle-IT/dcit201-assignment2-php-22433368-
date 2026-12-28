<?php
declare(strict_types=1);

//Estelle Naa Manko Nuekie Annang
//22433368
//q4


class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        if ($columns === []) {
            return $heading;
        }

        $labels = array_map(
            static fn ($value): string => str_replace('|', '\\|', (string) $value),
            $columns
        );

        return $heading . "\n\n| " . implode(' | ', $labels) . " |\n| "
            . implode(' | ', array_fill(0, count($labels), '---')) . ' |';
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn ($value): string => str_replace('|', '\\|', (string) $value),
            array_values($row)
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatFooter(int $count): string
    {
        return "\n\n---\n\n" . parent::formatFooter($count);
    }
}

