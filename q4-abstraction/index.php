<?php
declare(strict_types=1);

/*
 * Name: Jacqueline Opoku Awuah
 * Student ID: 22493347
 * Question: 4 - Abstraction
 */

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\n\nRecords: " . $count . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= "\n" . $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));
        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    private function csvLine(array $values): string
    {
        $escaped = array_map(
            static function ($value): string {
                $text = (string) $value;

                if (strpbrk($text, ",\"\n\r") !== false) {
                    return '"' . str_replace('"', '""', $text) . '"';
                }

                return $text;
            },
            $values
        );

        return implode(",", $escaped);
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
        $heading = "# " . $this->title . "\n\n";
        $headerRow = "| " . implode(" | ", $columns) . " |";
        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $heading . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn($value): string => str_replace("|", "\\|", (string) $value),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . "output";

    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException("Could not create output directory.");
    }

    $safeBasename = basename($basename);
    $relativePath = "output/" . $safeBasename . "." . $e->getFileExtension();
    $fullPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $relativePath);

    if (file_put_contents($fullPath, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save report to " . $relativePath);
    }

    return $relativePath;
}

// -----------------------------
// Test program
// -----------------------------
echo "QUESTION 4: REPORT EXPORTERS\n";

$studentRows = [
    ["Student ID" => "22493347", "Name" => "Jacqueline", "Course" => "DCIT 201", "Score" => 86],
    ["Student ID" => "22493348", "Name" => "Ama", "Course" => "DCIT 203", "Score" => 78],
    ["Student ID" => "22493349", "Name" => "Kojo", "Course" => "DCIT 205", "Score" => 69],
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-28");
$markdownExporter = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28");

echo "\nCSV REPORT:\n";
echo $csvExporter->export($studentRows) . "\n";

echo "\nMARKDOWN REPORT:\n";
echo $markdownExporter->export($studentRows) . "\n";

echo "\nSaved files:\n";
echo saveReport($csvExporter, $studentRows, "student-scores") . "\n";
echo saveReport($markdownExporter, $studentRows, "student-scores") . "\n";

echo "\nTesting abstract class instantiation:\n";
try {
    new ReportExporter("Test Report", "2026-12-28");
} catch (Error $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}
