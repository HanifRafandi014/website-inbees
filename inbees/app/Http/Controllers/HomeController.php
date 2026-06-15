<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\Testimonial;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $timeline = [
            [
                'title' => 'Pembukaan Pendaftaran',
                'start' => Carbon::create(2026, 1, 13),
                'end' => Carbon::create(2026, 2, 12),
            ],
            [
                'title' => 'Technical Meeting',
                'start' => Carbon::create(2026, 2, 13),
                'end' => Carbon::create(2026, 2, 13),
            ],
            [
                'title' => 'Pengumpulan Proposal Bisnis',
                'start' => Carbon::create(2026, 2, 20),
                'end' => Carbon::create(2026, 2, 20),
            ],
            [
                'title' => 'Seleksi Administrasi',
                'start' => Carbon::create(2026, 2, 25),
                'end' => Carbon::create(2026, 2, 25),
            ],
            [
                'title' => 'Pitching',
                'start' => Carbon::create(2026, 3, 7),
                'end' => Carbon::create(2026, 3, 7),
            ],
            [
                'title' => 'Pengumuman Tenant',
                'start' => Carbon::create(2026, 3, 13),
                'end' => Carbon::create(2026, 3, 13),
            ],
        ];

        foreach ($timeline as &$step) {
            $step['active'] = $today->gte($step['start']);
        }
        unset($step);

        $timelineCount = count($timeline);

        if ($timelineCount <= 4) {
            $timelineSize = 'xl';
        } elseif ($timelineCount <= 6) {
            $timelineSize = 'md';
        } else {
            $timelineSize = 'sm';
        }

        $nextEvent = Event::published()
            ->upcoming()
            ->orderBy('start_date', 'asc')
            ->first();

        $data = [
            'upcomingEvents' => Event::published()
                ->upcoming()
                ->orderBy('start_date', 'asc')
                ->limit(3)
                ->get(),
            'teams' => Team::active()
                ->ordered()
                ->get(),
            'featuredTenants' => Tenant::active()
                ->featured()
                ->with('products')
                ->limit(6)
                ->get(),
            'featuredGalleries' => Gallery::featured()
                ->with('category')
                ->latest()
                ->limit(6)
                ->get(),
            'nextEvent' => $nextEvent,
            'testimonials' => Testimonial::with('registration') // Asumsi relasi ke user
                ->latest()
                ->limit(3)
                ->get(),
            'stats' => [
                'totalTenants' => Tenant::active()->count(),
                'totalEvents' => Event::published()->count(),
                'totalProducts' => \App\Models\Product::active()->count(),
            ]
        ];

        $whyUsData = [
            [
                'question' => 'Pendampingan bertahap sesuai fase bisnismu.',
                'answer' => 'Pre-incubation, incubation, sampai siap scaling.'
            ],
            [
                'question' => 'Belajar langsung dari tantangan bisnis nyata.',
                'answer' => 'Kurikulum praktis yang relevan dan bisa langsung diterapkan.'
            ],
            [
                'question' => 'Didampingi praktisi & coach berpengalaman.',
                'answer' => 'Dapat insight, arahan, dan feedback langsung dari ahlinya.'
            ],
            [
                'question' => 'Progres bisnis dipantau secara terstruktur.',
                'answer' => 'Ada sistem monitoring dan evaluasi agar perkembangan bisnismu tetap on track.'
            ],
            [
                'question' => 'Akses jejaring & peluang kolaborasi.',
                'answer' => 'Terhubung dengan industri, komunitas, hingga peluang pembiayaan.'
            ],
            [
                'question' => 'Tools manajemen bisnis.',
                'answer' => 'Gunakan OKR, KPI, dan dashboard progres untuk mengelola bisnis lebih rapi.'
            ],
            [
                'question' => 'Validasi pasar & MVP sprint terarah.',
                'answer' => 'Uji produkmu lebih cepat untuk memastikan benar-benar dibutuhkan pasar.'
            ],
        ];

        return view('home', array_merge($data, [
            'timeline'       => $timeline,
            'today'          => $today,
            'timelineCount'  => $timelineCount,
            'timelineSize'   => $timelineSize,
            'whyUsData'      => $whyUsData,
        ]));
    }
}