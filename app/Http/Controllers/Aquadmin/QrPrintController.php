<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use App\Services\Aquadmin\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QrPrintController extends Controller
{
    public function __construct(private readonly MediaService $media)
    {
    }

    public function index(Request $request)
    {
        $region = strtolower((string) $request->query('region', 'kalimantan'));
        if (!in_array($region, ['kalimantan', 'sulawesi', 'dunia', 'gulma'], true)) {
            $region = 'kalimantan';
        }

        $items = match ($region) {
            'kalimantan' => DB::table('data')
                ->leftJoin('spesies', 'data.id_spesies', '=', 'spesies.id_spesies')
                ->select('data.id as pk', 'data.nama_daun as title', 'spesies.nama_spesies as subtitle', 'data.foto as photo')
                ->orderByDesc('data.id')
                ->get(),
            'sulawesi' => DB::table('data_sulawesi')
                ->select('id_sulawesi as pk', 'jenis as title', 'suku as subtitle', 'foto_sulawesi as photo')
                ->orderByDesc('id_sulawesi')
                ->get(),
            'dunia' => DB::table('dunia')
                ->select('id_dunia as pk', 'commoname as title', 'family as subtitle', 'foto as photo')
                ->orderByDesc('id_dunia')
                ->get(),
            'gulma' => DB::table('data_gulma')
                ->select('id_gulma as pk', 'nama_gulma as title', DB::raw("'Koleksi Gulma' as subtitle"), 'foto as photo')
                ->orderByDesc('id_gulma')
                ->get(),
        };

        $media = $this->media;

        return view('aquadmin.qr.index', compact('region', 'items', 'media'));
    }

    public function print(Request $request)
    {
        $validated = $request->validate([
            'region' => ['required', 'in:kalimantan,sulawesi,dunia,gulma'],
            'ids' => ['required', 'array', 'min:1', 'max:60'],
            'ids.*' => ['required', 'integer', 'min:1'],
        ], [
            'ids.required' => 'Pilih minimal satu spesimen untuk dicetak.',
        ]);

        $region = $validated['region'];
        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));

        $rows = match ($region) {
            'kalimantan' => DB::table('data')
                ->leftJoin('spesies', 'data.id_spesies', '=', 'spesies.id_spesies')
                ->whereIn('data.id', $ids)
                ->select('data.id as pk', 'data.nama_daun as title', 'spesies.nama_spesies as subtitle', 'data.foto as photo')
                ->get(),
            'sulawesi' => DB::table('data_sulawesi')
                ->whereIn('id_sulawesi', $ids)
                ->select('id_sulawesi as pk', 'jenis as title', 'suku as subtitle', 'foto_sulawesi as photo')
                ->get(),
            'dunia' => DB::table('dunia')
                ->whereIn('id_dunia', $ids)
                ->select('id_dunia as pk', 'commoname as title', 'family as subtitle', 'foto as photo')
                ->get(),
            'gulma' => DB::table('data_gulma')
                ->whereIn('id_gulma', $ids)
                ->select('id_gulma as pk', 'nama_gulma as title', DB::raw("'Koleksi Gulma' as subtitle"), 'foto as photo')
                ->get(),
        };

        $bucket = $region === 'gulma' ? 'gulma' : 'foto';
        $cards = $rows->map(function ($row) use ($region, $bucket) {
            return [
                'pk' => $row->pk,
                'title' => $row->title ?: 'Spesimen Herbaquatic',
                'subtitle' => $row->subtitle ?: '',
                'photoUrl' => $this->media->resolveUrl($row->photo, $bucket),
                'targetUrl' => route('species.index', [
                    'region' => $region,
                    'search' => $row->title,
                ]),
            ];
        });

        return view('aquadmin.qr.print', compact('region', 'cards'));
    }
}
