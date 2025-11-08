<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Transaction;

class MangaController extends Controller
{
    public function index(Request $request)
    {
        $availabilityFilter = $request->input('availability');
        $allMangas = [
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN 25ji Yoisaki Kanade All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166773-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-25ji-yoisaki-kanade-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Ready Stock'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN 25ji Asahina Mafuyu All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166772-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-25ji-asahina-mafuyu-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Pre Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN 25ji Shinonome Ena All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166774-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-25ji-shinonome-ena-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Back Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Wonderlands x Showtime Kusanagi Nene All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166768-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-wonderlands-x-showtime-kusanagi-nene-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Ready Stock'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Wonderlands x Showtime Otori Emu All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166767-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-wonderlands-x-showtime-otori-emu-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Back Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Wonderlands x Showtime Tenma Tsukasa All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166770-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-wonderlands-x-showtime-tenma-tsukasa-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Pre Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN MORE MORE JUMP! Hanasato Minori All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166763-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-more-more-jump-hanasato-minori-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Back Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN MORE MORE JUMP! Kiritani Haruka All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166765-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-more-more-jump-kiritani-haruka-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Back Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Virtual Singer Hatsune Miku All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166777-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-virtual-singer-hatsune-miku-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Pre Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN 25ji Akiyama Mizuki All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166771-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-25ji-akiyama-mizuki-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Pre Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Wonderlands x Showtime Kamishiro Rui All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166769-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-wonderlands-x-showtime-kamishiro-rui-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Ready Stock'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN MORE MORE JUMP! Hinomori Shizuku All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166766-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-more-more-jump-hinomori-shizuku-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Pre Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Leo/Need Mochizuki Honami All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166756-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-leoneed-mochizuki-honami-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Back Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Leo/Need Tenma Saki All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166757-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-leoneed-tenma-saki-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Pre Order'
            ],
            [
                'title' => 'Project Sekai Colorful Stage! Feat. Hatsune Miku x ZOZOTOWN Leo/Need Hoshino Ichika All Goods Set (Acrylic Stand, Clear File, Badge)',
                'image' => 'https://cdn.kyou.id/items/166758-project-sekai-colorful-stage-feat-hatsune-miku-x-zozotown-leoneed-hoshino-ichika-all-goods-set-acrylic-stand-clear-file-badge.jpg.webp',
                'original_price' => 650000,
                'discount_price' => 600000,
                'status' => 'Ready Stock'
            ],
        ];

        if ($availabilityFilter) {
            $mangas = array_filter($allMangas, function ($manga) use ($availabilityFilter) {
                return $manga['status'] === $availabilityFilter;
            });
        } else {
            $mangas = $allMangas;
        }

        $mangaCollection = collect($mangas);
        $perPage = 9;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $mangaCollection->forPage($currentPage, $perPage)->values();

        $paginatedManga = new LengthAwarePaginator(
            $currentPageItems,
            $mangaCollection->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('manga', compact('paginatedManga', 'availabilityFilter'));
    }

    public function buy(Request $request)
    {
        // Simpan data transaksi ke database
        $transaction = new Transaction();
        $transaction->user_name = $request->input('user_name');
        $transaction->email = $request->input('email');
        $transaction->manga_title = $request->input('manga_title');
        $transaction->price = $request->input('price');
        $transaction->save();

        return redirect()->back()->with('success', 'Transaksi berhasil!');
    }
}
