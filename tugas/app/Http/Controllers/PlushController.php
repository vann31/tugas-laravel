<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Models\Plush;
use App\Models\Transaction;

class PlushController extends Controller
{
    public function index(Request $request)
    {
        $availabilityFilter = $request->input('availability'); // misal 'Ready Stock'
        $allplushs = [
            [
                'title' => 'NESOBERI (Lay-Down) Plush Rui Kamishiro - A Miku Who Cant Sing Movie Ver. Project Sekai : Colorful Stage (9cm)',
                'image' => 'https://cdn.kyou.id/thumbnail/items/393354-nesoberi-lay-down-plush-rui-kamishiro-a-miku-who-cant-sing-movie-ver-project-sekai-colorful-stage-9cm.jpg.webp',
                'original_price' => 160000,
                'discount_price' => 149000,
                'status' => 'Ready Stock'
            ],
            [
                'title' => 'NESOBERI (Lay-Down) Plush Emu Otori - A Miku Who Cant Sing Movie Ver Project Sekai : Colorful Stage (9cm)',
                'image' => 'https://cdn.kyou.id/thumbnail/items/393352-nesoberi-lay-down-plush-emu-otori-a-miku-who-cant-sing-movie-ver-project-sekai-colorful-stage-9cm.jpg.webp',
                'original_price' => 360000,
                'discount_price' => 249000,
                'status' => 'Pre Order'
            ],
            [
                'title' => 'NESOBERI (Lay-Down) Project SEKAI Colorful Stage! feat. Hatsune Miku Nesoberi Plush Yoisaki Kanade ‐Brand New Style‐ S (16cm)',
                'image' => 'https://cdn.kyou.id/items/366826-project-sekai-colorful-stage-feat-hatsune-miku-nesoberi-plush-yoisaki-kanade-brand-new-style-s-16cm.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Back Order'
            ],
            [
                'title' => 'NESOBERI (Lay-Down) Project SEKAI Colorful Stage! feat. Hatsune Miku Nesoberi Plush Asahina Mafuyu ‐Brand New Style‐ S (16cm)',
                'image' => 'https://cdn.kyou.id/items/367065-project-sekai-colorful-stage-feat-hatsune-miku-nesoberi-plush-asahina-mafuyu-brand-new-style-s-16cm.jpg.webp',
                'original_price' => 780000,
                'discount_price' => 739000,
                'status' => 'Ready Stock'
            ],
            [
                'title' => 'NESOBERI (Lay-Down) Project SEKAI Colorful Stage! feat. Hatsune Miku Nesoberi Plush Akiyama Mizuki ‐Brand New Style‐ S (16cm)',
                'image' => 'https://cdn.kyou.id/items/366824-project-sekai-colorful-stage-feat-hatsune-miku-nesoberi-plush-akiyama-mizuki-brand-new-style-s-16cm.jpg.webp',
                'original_price' => 850000,
                'discount_price' => 800000,
                'status' => 'Back Order'
            ],
            [
                'title' => '[Spooktober SALE] Kusanagi Nene Mascot Badge Vol.3 - Project SEKAI Colorful Stage! feat. Hatsune Miku (6cm)',
                'image' => 'https://cdn.kyou.id/items/453499-kusanagi-nene-mascot-badge-vol3-hatsune-miku-colorful-stage-6cm-1752258795.jpg.webp',
                'original_price' => 100000,
                'discount_price' => 89000,
                'status' => 'Pre Order'
            ],
            [
                'title' => '[Spooktober SALE] Otori Emu Mascot Badge Vol.3 - Project SEKAI Colorful Stage! feat. Hatsune Miku (6cm)',
                'image' => 'https://cdn.kyou.id/items/453500-otori-emu-mascot-badge-vol3-hatsune-miku-colorful-stage-6cm-1670514693.jpg.webp',
                'original_price' => 100000,
                'discount_price' => 89000,
                'status' => 'Back Order'
            ],
            [
                'title' => '[Spooktober SALE] Hanasato Minori Mascot Badge Vol.3 - Project SEKAI Colorful Stage! feat. Hatsune Miku (6cm)',
                'image' => 'https://cdn.kyou.id/items/453502-hanasato-minori-mascot-badge-vol3-hatsune-miku-colorful-stage-6cm-364621331.jpg.webp',
                'original_price' => 100000,
                'discount_price' => 89000,
                'status' => 'Back Order'
            ],
            [
                'title' => '[Spooktober SALE] Kiritani Haruka Mascot Badge Vol.3 - Project SEKAI Colorful Stage! feat. Hatsune Miku (6cm)',
                'image' => 'https://cdn.kyou.id/items/453501-kiritani-haruka-mascot-badge-vol3-hatsune-miku-colorful-stage-6cm-1332449716.jpg.webp',
                'original_price' => 100000,
                'discount_price' => 89000,
                'status' => 'Pre Order'
            ],
            [
                'title' => '[Spooktober SALE] Fuwapuchi Mini Plush Yoisaki Kanade - Nightcord at 25:00 / 25ji Project Sekai The Movie (12cm)',
                'image' => 'https://cdn.kyou.id/items/414940-fuwapuchi-mini-plush-yoisaki-kanade-nightcord-at-2500-25ji-project-sekai-the-movie-12cm.jpg.webp',
                'original_price' => 500000,
                'discount_price' => 449000,
                'status' => 'Pre Order'
            ],
            [
                'title' => '[Spooktober SALE] Fuwapuchi Mini Plush Shinonome Ena - Nightcord at 25:00 / 25ji Project Sekai The Movie (12cm)',
                'image' => 'https://cdn.kyou.id/items/414924-fuwapuchi-mini-plush-shinonome-ena-nightcord-at-2500-25ji-project-sekai-the-movie-12cm.jpg.webp',
                'original_price' => 500000,
                'discount_price' => 449000,
                'status' => 'Ready Stock'
            ],
            [
                'title' => '[Spooktober SALE] Fuwapuchi Mini Plush Tenma Tsukasa - Wonderland x Showtime Project Sekai The Movie (12cm)',
                'image' => 'https://cdn.kyou.id/items/414931-fuwapuchi-mini-plush-tenma-tsukasa-wonderland-x-showtime-project-sekai-the-movie-12cm.jpg.webp',
                'original_price' => 500000,
                'discount_price' => 449000,
                'status' => 'Pre Order'
            ],
            [
                'title' => '[Spooktober SALE] Fuwapuchi Mini Plush Kusanagi Nene - Wonderland x Showtime Project Sekai The Movie (12cm)',
                'image' => 'https://cdn.kyou.id/items/414935-fuwapuchi-mini-plush-kusanagi-nene-wonderland-x-showtime-project-sekai-the-movie-12cm.jpg.webp',
                'original_price' => 500000,
                'discount_price' => 449000,
                'status' => 'Back Order'
            ],
            [
                'title' => '[Spooktober SALE] Fuwapuchi Mini Plush Asahina Mafuyu - Nightcord at 25:00 / 25ji Project Sekai The Movie (12cm)',
                'image' => 'https://cdn.kyou.id/items/414941-fuwapuchi-mini-plush-asahina-mafuyu-nightcord-at-2500-25ji-project-sekai-the-movie-12cm.jpg.webp',
                'original_price' => 500000,
                'discount_price' => 449000,
                'status' => 'Pre Order'
            ],
            [
                'title' => '[Spooktober SALE] Fuwapuchi Mini Plush Akiyama Mizuki - Nightcord at 25:00 / 25ji Project Sekai The Movie (12cm)',
                'image' => 'https://cdn.kyou.id/items/414933-fuwapuchi-mini-plush-akiyama-mizuki-nightcord-at-2500-25ji-project-sekai-the-movie-12cm.jpg.webp',
                'original_price' => 500000,
                'discount_price' => 449000,
                'status' => 'Ready Stock'
            ],
        ];

        // Filter jika tersedia
        if ($availabilityFilter) {
            $plushs = array_filter($allplushs, function ($plush) use ($availabilityFilter) {
                return $plush['status'] === $availabilityFilter;
            });
        } else {
            $plushs = $allplushs;
        }

        // Konversi ke Collection
        $plushCollection = collect($plushs);

        // Konfigurasi pagination
        $perPage = 9;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $plushCollection->forPage($currentPage, $perPage)->values();

        // Buat paginator
        $paginatedPlush = new LengthAwarePaginator(
            $currentPageItems,
            $plushCollection->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('plush', [
            'plushs' => $paginatedPlush,
            'availabilityFilter' => $availabilityFilter,
        ]);
    }

    public function buy(Request $request)
    {
        // Simpan data transaksi ke database
        $plush = new Transaction();
        $plush->user_name = $request->input('user_name');
        $plush->email = $request->input('email');
        $plush->manga_title = $request->input('manga_title');
        $plush->price = $request->input('price');
        $plush->save();

        return redirect()->back()->with('success', 'Transaksi berhasil!');
    }
}
