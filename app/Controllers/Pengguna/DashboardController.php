<?php

namespace App\Controllers\Pengguna;

use App\Controllers\BaseController;
use App\Models\EventModel;

class DashboardController extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new EventModel();
    }

    public function index()
    {
        // Ambil semua event (hanya yang memiliki tanggal_event valid)
        $events = $this->eventModel
            ->where('tanggal_event >=', date('Y-m-d'))
            ->orderBy('tanggal_event', 'ASC')
            ->findAll();

        $data = [
            'events' => $events
        ];

        return view('pengguna/beranda', $data);
    }

    public function tentang()
    {
        return view('pengguna/tentang');
    }

    public function kontak()
    {
        return view('pengguna/kontak');
    }
}
