<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$hn = $_POST['hn'];
$an = $_POST['an'];
$name = $_POST['name'];
$diagnosis = $_POST['diagnosis'];

$html = "
<h2>Conference Case</h2>
HN: $hn <br>
AN: $an <br>
ชื่อ: $name <br>
Diagnosis: $diagnosis
";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4');
$dompdf->render();
$dompdf->stream();
?>
