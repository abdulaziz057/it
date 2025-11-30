<?php

namespace App\Controllers;

use App\Models\PegawaiModel;

/**
 * Controller untuk halaman statis (About, Contact, FAQs).
 */
class Page extends BaseController
{
    /**
     * Menampilkan halaman About dengan daftar pegawai.
     */
    public function about()
    {
        $pegawaiModel = new PegawaiModel();
        $pegawai      = $pegawaiModel->orderBy('id_pegawai', 'asc')->findAll();

        return view('about', [
            'pegawai'    => $pegawai,
            'showHeader' => false,
        ]);
    }

    /**
     * Menampilkan halaman Contact.
     */
    public function contact()
    {
        $data = [
            'name' => 'ROHANI SMK Jaya Buana',
        ];

        return view('contact', $data);
    }

    /**
     * Menampilkan halaman FAQs (Frequently Asked Questions).
     */
    public function faqs()
    {
        $data = [
            'data_faqs' => [
                [
                    'question' => 'Apa itu Codeigniter?',
                    'answer'   => 'Codeigniter adalah framework untuk membuat web',
                ],
                [
                    'question' => 'Siapa yang membuat Codeigniter?',
                    'answer'   => 'CI awalnya dibuat oleh Ellislab',
                ],
                [
                    'question' => 'Codeigniter versi berapakah yang digunakan pada tutorial ini?',
                    'answer'   => 'Codeigniter versi 4.0.4',
                ],
            ],
        ];

        return view('faqs', $data);
    }
}
