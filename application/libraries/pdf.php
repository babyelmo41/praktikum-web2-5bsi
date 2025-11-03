<?php
require_once APPPATH . 'third_party/vendor/autoload.php';

use Dompdf\Dompdf;

class Pdf
{
    public function generate($html, $filename = 'document.pdf', $paper = 'A4', $orientation = 'portrait')
    {
        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();
        $filename = 'Daftar_Mahasiswa_' . date('d-m-Y') . '.pdf';
        $dompdf->stream($filename, array("Attachment" => true));
    }
}
