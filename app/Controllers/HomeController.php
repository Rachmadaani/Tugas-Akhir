<?php

namespace App\Controllers;

use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $eventModel = new EventModel();

        $events = $eventModel->orderBy('tanggal_event', 'ASC')->findAll();

        return view('home', [
            'events' => $events
        ]);
    }

    public function search(): string
    {
        $eventModel = new EventModel();

        $keyword = $this->request->getGet('q');

        if (empty($keyword)) {
            $events = $eventModel->orderBy('tanggal_event', 'ASC')->findAll();
        } else {
            $events = $eventModel
                ->like('nama_event', $keyword)
                ->orLike('lokasi', $keyword)
                ->orderBy('tanggal_event', 'ASC')
                ->findAll();
        }
        return view('home', [
            'events' => $events,
            'keyword' => $keyword
        ]);
    }

    public function kontak(): string
    {
        return view('kontak');
    }

    public function tentang(): string
    {
        return view('tentang');
    }
}
