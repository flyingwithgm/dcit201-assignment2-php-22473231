<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 4
declare(strict_types=1);

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];
        if (count($rows) > 0) {
            $lines[] = $this->formatHeader(array_keys($rows[0]));
        }
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}
