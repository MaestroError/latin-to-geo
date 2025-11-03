<?php
require 'vendor/autoload.php';
use Smalot\PdfParser\Parser;

// PDF ფაილის გზა
$pdfPath = __DIR__ . '/dante.pdf';

// TXT ფაილის გზა
$txtPath = __DIR__ . '/output.txt';

// ლათინური -> ქართული ასოების შესაბამისობა
$translit = [
    'a' => 'ა',
    'b' => 'ბ',
    'g' => 'გ',
    'd' => 'დ',
    'e' => 'ე',
    'v' => 'ვ',
    'z' => 'ზ',
    'T' => 'თ',
    'i' => 'ი',
    'k' => 'კ',
    'l' => 'ლ',
    'm' => 'მ',
    'n' => 'ნ',
    'o' => 'ო',
    'p' => 'პ',
    'J' => 'ჟ',
    'r' => 'რ',
    's' => 'ს',
    't' => 'ტ',
    'u' => 'უ',
    'f' => 'ფ',
    'q' => 'ქ',
    'R' => 'ღ',
    'y' => 'ყ',
    'S' => 'შ',
    'C' => 'ჩ',
    'c' => 'ც',
    'Z' => 'ძ',
    'w' => 'წ',
    'W' => 'ჭ',
    'x' => 'ხ',
    'j' => 'ჯ',
    'h' => 'ჰ',
];


// ფუნქცია რომელიც ჩაანაცვლებს ყველა ასოს შესაბამისით
function translitToGeorgian(string $text, array $map): string {
    return strtr($text, $map);
}

// PDF parser-ის შექმნა
$parser = new Parser();
$pdf = $parser->parseFile($pdfPath);

// ყველა გვერდის წამოღება
$pages = $pdf->getPages();

$output = '';

foreach ($pages as $index => $page) {
    $output .= translitToGeorgian($page->getText(), $translit);
    $output .= "\n\n---\n\n"; // გამყოფი ყოველი გვერდის შემდეგ
}

// შედეგის ჩაწერა TXT ფაილში
file_put_contents($txtPath, $output);


