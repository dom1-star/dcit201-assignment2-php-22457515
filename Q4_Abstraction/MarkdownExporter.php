<?php

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "|";

        foreach ($columns as $column) {
            $output .= " --- |";
        }

        return $output . "\n";
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace(
                "|",
                "\\|",
                (string) $value
            ),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

