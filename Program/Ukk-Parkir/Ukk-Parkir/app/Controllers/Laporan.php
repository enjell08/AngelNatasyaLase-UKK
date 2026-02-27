<?php

namespace App\Controllers;
use Dompdf\Dompdf;
use App\Models\ParkirModel;

class Laporan extends BaseController
{
    protected $parkirModel;

    public function __construct()
    {
        $this->parkirModel = new ParkirModel();
    }

    public function index()
    {
        return view('laporan/index');
    }

    public function filter()
    {
        $from = $this->request->getPost('from');
        $to   = $this->request->getPost('to');

        $data['laporan'] = $this->parkirModel
            ->where('status', 'keluar')
            ->where("waktu_keluar >=", $from . " 00:00:00")
            ->where("waktu_keluar <=", $to . " 23:59:59")
            ->findAll();

        $data['from'] = $from;
        $data['to'] = $to;

        return view('laporan/index', $data);
    }

    public function exportPdf()
{
    $from = $this->request->getGet('from');
    $to   = $this->request->getGet('to');

    $data = $this->parkirModel
        ->where('status','keluar')
        ->where("waktu_keluar >=", $from." 00:00:00")
        ->where("waktu_keluar <=", $to." 23:59:59")
        ->findAll();

    $html = view('laporan/pdf', ['laporan'=>$data]);

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->render();
    $dompdf->stream("laporan.pdf");
}

}