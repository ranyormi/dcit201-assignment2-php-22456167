<?php
// Name: Richard Anyormi
// Student ID: 22456167
// Question 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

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
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        // if there are no rows there are no columns either
        $output = $this->formatHeader(array_keys($rows[0] ?? []));
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows)) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        // put quotes round a value that has a comma, quote or new line
        $values = array_map(function ($value) {
            $value = (string) $value;
            if (strpbrk($value, ",\"\n") !== false) {
                $value = '"' . str_replace('"', '""', $value) . '"';
            }
            return $value;
        }, $row);
        return implode(",", $values) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $line = str_repeat("| --- ", count($columns)) . "|\n";
        return "# {$this->title}\n\n" . $this->formatRow($columns) . $line;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        // blank line so the footer is not part of the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . "/output";
    if (!is_dir($folder)) {
        mkdir($folder);
    }
    file_put_contents("$folder/$basename." . $e->getFileExtension(), $e->export($rows));
    return "output/$basename." . $e->getFileExtension();
}
