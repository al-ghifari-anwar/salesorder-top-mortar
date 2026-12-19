<?php

class RekapNotClosing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('MSuratJalan');
        $this->load->model('MContact');
        $this->load->model('MProduk');
        $this->load->model('MDetailSuratJalan');
        $this->load->model('MUser');
        $this->load->model('MCity');
        $this->load->model('MKendaraan');
        $this->load->model('MVoucher');
        $this->load->model('Maxchathelper');
        $this->load->model('HTelegram');
        $this->load->library('form_validation');
    }

    public function save()
    {
        $chatId = "-1003589286815";

        $data['title'] = 'Rekap Pending Kiriman Item';
        $data['menuGroup'] = '';
        $data['menu'] = 'RekapNotClosing';

        $data['citys'] = $this->db->order_by('nama_city', 'ASC')->get_where('tb_city', ['group_city' => 1])->result_array();
        $data['produks'] = $this->MDetailSuratJalan->getNotClosingItemsByDateGlobal(date('Y-m-d'), null);

        // $this->load->view('RekapNotClosing/Print', $data);

        // $mpdf = new \Mpdf\Mpdf([
        //     'format' => 'A4',
        // ]);
        // $mpdf->SetMargins(0, 0, 0);
        // $html = $this->load->view('RekapNotClosing/Print', $data, true);
        // $mpdf->AddPage('L');
        // $mpdf->WriteHTML($html);
        // $mpdf->Output();

        // Buat direktori penyimpanan sementara
        $folderPath = FCPATH . 'assets/tmp/jadwal_visit/';
        $fileName = "Pendingan_kiriman" . date('d F Y') . '_' . time() . '.pdf';
        $filePath = $folderPath . $fileName;
        $fileUrl = "https://order.topmortarindonesia.com/assets/tmp/jadwal_visit/" . $fileName;

        $mpdf = new \Mpdf\Mpdf(['format' => 'A4']);
        $mpdf->SetMargins(0, 0, 5);
        $html = $this->load->view('RekapNotClosing/Print', $data, true);
        $mpdf->AddPage('L');
        $mpdf->WriteHTML($html);
        $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

        $message = "Rekap Pendingan Closing Tgl: " . date('d M Y');

        $send = $this->HTelegram->sendDocumentGroup($chatId, $message, $fileUrl);

        $result = [
            'code' => 200,
            'status' => 'ok',
            'msg' => 'Success',
            'data' => $send,
        ];

        return $this->output->set_output(json_encode($result));
    }
}
