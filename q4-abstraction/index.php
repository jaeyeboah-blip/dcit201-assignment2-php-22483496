<?php
declare(strict_types=1);

// Name: Jochobel Amma Essi Yeboah
// Student ID: 22483496
// Question 4: Abstraction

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
        return "Total Records: " . $count . "\n" .
            $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = [];

        if (!empty($rows)) {
            $columns = array_keys($rows[0]);
        }

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            array_values($row)
        );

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
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";
        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        return "\n**Total Records:** " . $count . "\n\n" .
            $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . "/output";

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $outputDirectory . "/" .
        $basename . "." . $exporter->getFileExtension();

    $content = $exporter->export($rows);

    if (file_put_contents($filename, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filename;
}

// TESTING

echo "QUESTION 4: ABSTRACTION\n";
echo "=======================\n\n";

$students = [
    [
        "Student ID" => "22483496",
        "Name" => "Jochobel",
        "Score" => 85
    ],
    [
        "Student ID" => "22483497",
        "Name" => "Ama",
        "Score" => 78
    ],
    [
        "Student ID" => "22483498",
        "Name" => "Kwame",
        "Score" => 92
    ]
];

$date = date("Y-m-d");

$csvExporter = new CsvExporter("Student Scores Report", $date);
$markdownExporter = new MarkdownExporter("Student Scores Report", $date);

echo "CSV REPORT\n";
echo $csvExporter->export($students);

echo "\nMARKDOWN REPORT\n";
echo $markdownExporter->export($students);

echo "\nSAVING REPORTS\n";

$csvPath = saveReport($csvExporter, $students, "student_scores");
$markdownPath = saveReport($markdownExporter, $students, "student_scores");

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

echo "\nABSTRACT CLASS TEST\n";

try {
    $reflection = new ReflectionClass(ReportExporter::class);
    $reflection->newInstance("Test Report", $date);
} catch (Throwable $e) {
    echo "ReportExporter cannot be instantiated because it is abstract.\n";
}