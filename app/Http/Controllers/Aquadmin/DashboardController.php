<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private const ALLOWED_REGIONS = ['kalimantan', 'sulawesi', 'dunia', 'gulma'];

    public function index()
    {
        $counts = [
            'kalimantan' => Schema::hasTable('data') ? DB::table('data')->count() : 0,
            'sulawesi' => Schema::hasTable('data_sulawesi') ? DB::table('data_sulawesi')->count() : 0,
            'dunia' => Schema::hasTable('dunia') ? DB::table('dunia')->count() : 0,
            'gulma' => Schema::hasTable('data_gulma') ? DB::table('data_gulma')->count() : 0,
            'senyawa' => Schema::hasTable('data_senyawa') ? DB::table('data_senyawa')->count() : 0,
            'artikel' => Schema::hasTable('artikel') ? DB::table('artikel')->count() : 0,
            'blog' => Schema::hasTable('blog') ? DB::table('blog')->count() : 0,
            'galeri' => Schema::hasTable('galeri') ? DB::table('galeri')->count() : 0,
            'member' => Schema::hasTable('member') ? DB::table('member')->count() : 0,
            'users' => Schema::hasTable('login') ? DB::table('login')->count() : 0,
        ];

        $counts['total_species'] = $counts['kalimantan'] + $counts['sulawesi'] + $counts['dunia'] + $counts['gulma'];
        $counts['dna_count'] = Schema::hasTable('data')
            ? DB::table('data')->whereNotNull('dna')->where('dna', '!=', '')->count()
            : 0;

        $visibility = [
            'kalimantan' => true,
            'sulawesi' => false,
            'dunia' => true,
            'gulma' => true,
        ];

        if (Schema::hasTable('region_visibility')) {
            foreach (DB::table('region_visibility')->get() as $row) {
                $key = strtolower((string) $row->region_key);
                if (array_key_exists($key, $visibility)) {
                    $visibility[$key] = ((int) $row->is_visible) === 1;
                }
            }
        }

        $rawBars = [
            ['label' => 'KLM', 'full' => 'Kalimantan', 'count' => $counts['kalimantan'], 'url' => route('aquadmin.kalimantan.index')],
            ['label' => 'SLW', 'full' => 'Sulawesi', 'count' => $counts['sulawesi'], 'url' => route('aquadmin.sulawesi.index')],
            ['label' => 'DN', 'full' => 'Dunia', 'count' => $counts['dunia'], 'url' => route('aquadmin.dunia.index')],
            ['label' => 'GLM', 'full' => 'Gulma', 'count' => $counts['gulma'], 'url' => route('aquadmin.gulma.index')],
            ['label' => 'BRT', 'full' => 'Berita', 'count' => $counts['artikel'], 'url' => route('aquadmin.berita.index')],
            ['label' => 'BLG', 'full' => 'Blog', 'count' => $counts['blog'], 'url' => route('aquadmin.blog.index')],
        ];

        $maxCount = max(1, (int) collect($rawBars)->max('count'));
        $maxIndex = null;
        $highestVal = -1;
        foreach ($rawBars as $i => $bar) {
            if ($bar['count'] > $highestVal) {
                $highestVal = $bar['count'];
                $maxIndex = $i;
            }
        }

        $chartBars = array_map(function ($bar, $idx) use ($maxCount, $maxIndex) {
            $pct = $bar['count'] > 0 ? (int) round(($bar['count'] / $maxCount) * 100) : 0;
            return [
                'label' => $bar['label'],
                'full' => $bar['full'],
                'count' => $bar['count'],
                'height' => $bar['count'] > 0 ? max(8, min(100, $pct)) : 2,
                'highlight' => $idx === $maxIndex && $bar['count'] > 0,
                'url' => $bar['url'],
            ];
        }, $rawBars, array_keys($rawBars));

        $recent = collect();
        if (Schema::hasTable('artikel')) {
            foreach (DB::table('artikel')->orderByDesc('tanggal')->orderByDesc('id_artikel')->take(5)->get() as $a) {
                $recent->push([
                    'title' => trim(strip_tags((string) $a->judul)) ?: 'Berita Riset',
                    'type' => 'Berita',
                    'date' => (string) ($a->tanggal ?? ''),
                    'sort_key' => ((string) ($a->tanggal ?? '0000-00-00')) . '-' . str_pad((string) $a->id_artikel, 6, '0', STR_PAD_LEFT),
                    'edit_url' => route('aquadmin.berita.edit', $a->id_artikel),
                ]);
            }
        }
        if (Schema::hasTable('blog')) {
            foreach (DB::table('blog')->orderByDesc('tanggal')->orderByDesc('id_blog')->take(5)->get() as $b) {
                $recent->push([
                    'title' => trim(strip_tags((string) $b->judul)) ?: 'Cerita Blog',
                    'type' => 'Blog',
                    'date' => (string) ($b->tanggal ?? ''),
                    'sort_key' => ((string) ($b->tanggal ?? '0000-00-00')) . '-' . str_pad((string) $b->id_blog, 6, '0', STR_PAD_LEFT),
                    'edit_url' => route('aquadmin.blog.edit', $b->id_blog),
                ]);
            }
        }
        $recentContent = $recent->sortByDesc('sort_key')->take(5)->values();

        $membersPreview = Schema::hasTable('member')
            ? DB::table('member')->orderBy('nomor_urut')->orderBy('id_member')->take(4)->get()
            : collect();

        return view('aquadmin.dashboard', compact(
            'counts',
            'visibility',
            'chartBars',
            'recentContent',
            'membersPreview'
        ));
    }

    public function updateRegionVisibility(Request $request)
    {
        $validated = $request->validate([
            'regions' => ['nullable', 'array'],
            'regions.*' => ['in:0,1'],
        ]);

        $submitted = $validated['regions'] ?? [];

        foreach (self::ALLOWED_REGIONS as $regionKey) {
            $visible = isset($submitted[$regionKey]) && (string) $submitted[$regionKey] === '1' ? 1 : 0;

            DB::table('region_visibility')->updateOrInsert(
                ['region_key' => $regionKey],
                ['is_visible' => $visible, 'updated_at' => now()]
            );
        }

        return redirect()->route('aquadmin.dashboard')
            ->with('status', 'Visibilitas wilayah publik berhasil diperbarui.');
    }
}
