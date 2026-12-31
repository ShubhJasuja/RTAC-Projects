<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

require_once __DIR__ . "/vendor/autoload.php";

$company = $_POST["company"];
$fromdate = $_POST["fromdate"];
$todate = $_POST["todate"];

if ($fromdate > $todate) {
    exit("Invalid date range");
}

$fromdate = date("d-m-Y", strtotime($fromdate));
$todate = date("d-m-Y", strtotime($todate));


$spreadsheet = new Spreadsheet();

$activeSheet = $spreadsheet->getActiveSheet();


$spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName("Times New Roman");


$activeSheet->setCellValue("A1", "Employee Data For RTAC");

$activeSheet->mergeCells("A1:G1");


$activeSheet->getStyle("A1")
            ->getFont()
            ->setSize(24)
            ->setBold(true);

$activeSheet->getStyle("A1")
            ->getFont()
            ->getColor()
            ->setRGB("00008B");

$activeSheet->getStyle("A1:G1")
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB("DDEBF7");

$activeSheet->getStyle("A1")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

$activeSheet->getRowDimension(1)->setRowHeight(35);


$activeSheet->setCellValue("A2", "Company name: " . $company);

$activeSheet->mergeCells("A2:G2");


$activeSheet->setCellValue(
    "A3",
    "Employee data between " . $fromdate . " - " . $todate
);

$activeSheet->mergeCells("A3:G3");

$activeSheet->getStyle("A2:A3")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

$headers = array(
    "Sr No",
    "Emp ID",
    "Emp Name",
    "Emp Contact",
    "Emp Email",
    "Emp Position",
    "Emp Salary"
);

$activeSheet->fromArray($headers, null, "A5");


$activeSheet->getStyle("A5:G5")
            ->getFont()
            ->setBold(true)
            ->setSize(14);


$employees = array(
    array(1, 101, "Shubh", "0000000001", "shubh@example.com", "Developer", 30000),
    array(2, 102, "Rahul", "0000000002", "rahul@example.com", "Tester", 25000),
    array(3, 103, "Amit", "0000000003", "amit@example.com", "Designer", 28000),
    array(4, 104, "Priya", "0000000004", "priya@example.com", "HR", 32000),
    array(5, 105, "Neha", "0000000005", "neha@example.com", "Developer", 35000),
    array(6, 106, "Rohan", "0000000006", "rohan@example.com", "Analyst", 40000),
    array(7, 107, "Sneha", "0000000007", "sneha@example.com", "Tester", 27000),
    array(8, 108, "Karan", "0000000008", "karan@example.com", "Manager", 50000),
    array(9, 109, "Pooja", "0000000009", "pooja@example.com", "Developer", 38000),
    array(10, 110, "Vijay", "0000000010", "vijay@example.com", "Support", 24000)
);


$activeSheet->fromArray($employees, null, "A6");

$activeSheet->getStyle("A6:A15")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

$activeSheet->getStyle("B6:B15")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

$activeSheet->getStyle("G6:G17")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT);


$activeSheet->getColumnDimension("A")->setWidth(12);
$activeSheet->getColumnDimension("B")->setWidth(14);
$activeSheet->getColumnDimension("C")->setWidth(20);
$activeSheet->getColumnDimension("D")->setWidth(22);
$activeSheet->getColumnDimension("E")->setWidth(32);
$activeSheet->getColumnDimension("F")->setWidth(22);
$activeSheet->getColumnDimension("G")->setWidth(20);

$total = 0;

foreach ($employees as $employee) {

    $total += $employee[6];

}

$activeSheet->setCellValue("A16", "Total Salary (PHP)");

$activeSheet->mergeCells("A16:F16");

$activeSheet->setCellValue("G16", $total);


$activeSheet->setCellValue("A17", "Total Salary (Formula)");

$activeSheet->mergeCells("A17:F17");

$activeSheet->setCellValue("G17", "=SUM(G6:G15)");


$activeSheet->getStyle("A16:G17")
            ->getFont()
            ->setBold(true);

$activeSheet->getStyle("G6:G17")
            ->getNumberFormat()
            ->setFormatCode("#,##0");


header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

header('Content-Disposition: attachment; filename="EmployeeData.xlsx"');

$writer = new Xlsx($spreadsheet);

$writer->save("php://output");

exit;