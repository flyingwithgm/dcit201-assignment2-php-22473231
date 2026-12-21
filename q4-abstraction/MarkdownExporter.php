<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 4
declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = str_repeat('| --- ', count($columns)) . '|';
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // blank line so the footer is not part of the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
