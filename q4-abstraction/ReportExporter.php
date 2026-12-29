<?php
declare(strict_types=1);

// Name: Aurelia Kumadey
// Student ID: 22438158
// Question 4: Abstraction

interface Exportable{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable{
    public function stamp(string $date): string{
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract protected function formatFooter(int $count): string;

    final public function export(array $rows): string{
        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

class CsvExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string{
        return implode(",", array_values($row)) . "\n";
    }

    protected function formatFooter(int $count): string{
        return "\nRecords: " . $count . "\n" .
            $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string{
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "| " .
            implode(" | ", array_fill(0, count($columns), "---")) .
            " |\n";

        return $output;
    }

    protected function formatRow(array $row): string{
        return "| " . implode(" | ", array_values($row)) . " |\n";
    }

    protected function formatFooter(int $count): string{
        return "\nRecords: " . $count . "\n" .
            $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string{
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . "." . $e->getFileExtension();
    $path = $outputDirectory . "/" . $filename;

    file_put_contents($path, $e->export($rows));

    return $path;
}