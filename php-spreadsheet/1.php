<?php

use PhpOffice\PhpSpreadsheet\IOFactory;

require_once __DIR__ . "/vendor/autoload.php";

$inputFileName = __DIR__ . "/ICICI_Lombard_Oct-21_Follower.xlsx";

$reader = IOFactory::createReader("Xlsx");

$reader->setReadDataOnly(true);

$spreadsheet = $reader->load($inputFileName);

// Get total sheet count
$sheetCount = $spreadsheet->getSheetCount();

echo "Total Sheets: " . $sheetCount . "<br>";

// Array to store all records
$records = array();

// Loop through all worksheets
for ($i = 0; $i < $sheetCount; $i++) {

    $worksheet = $spreadsheet->getSheet($i);

    $worksheetArray = $worksheet->toArray();

    // Loop through every row
    for ($j = 0; $j < count($worksheetArray); $j++) {

        // Check whether header is present
        if (in_array("PRODUCT_NAME", $worksheetArray[$j], true)) {

            echo "Header found in sheet: "
                 . $worksheet->getTitle() . "<br>";

            echo "Header Row: " . ($j + 1) . "<br>";

            // Store the header row
            $headers = $worksheetArray[$j];

            // Read all rows after the header
            for ($k = $j + 1; $k < count($worksheetArray); $k++) {

                $row = $worksheetArray[$k];

                // Skip completely empty rows
                if (count(array_filter($row, function ($value) {
                    return $value !== null && $value !== "";
                })) == 0) {
                    continue;
                }

                // Combine headers with values
                $record = array_combine($headers, $row);

                // Push record into records array
                array_push($records, $record);
            }

            break;
        }
    }
}

echo "Total Records: " . count($records);

echo "<pre>";
echo htmlspecialchars(print_r($records, true));
echo "</pre>";

?>