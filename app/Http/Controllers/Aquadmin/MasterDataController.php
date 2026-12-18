<?php

namespace App\Http\Controllers\Aquadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterDataController extends Controller
{
    private const CONFIG = [
        'spesies' => ['table' => 'spesies', 'pk' => 'id_spesies', 'col' => 'nama_spesies', 'title' => 'Nama Spesies'],
        'ujungdaun' => ['table' => 'ujungdaun', 'pk' => 'id_ujungdaun', 'col' => 'bentuk_ujungdaun', 'title' => 'Ujung Daun'],
        'tepidaun' => ['table' => 'tepidaun', 'pk' => 'id_tepidaun', 'col' => 'tepi_daun', 'title' => 'Tepi Daun'],
        'permukaan' => ['table' => 'permukaan', 'pk' => 'id_permukaan', 'col' => 'permukaan_daun', 'title' => 'Permukaan Daun'],
        'dudukan' => ['table' => 'dudukan', 'pk' => 'id_dudukan', 'col' => 'dudukan_daun', 'title' => 'Dudukan Daun'],
        'pangkal' => ['table' => 'pangkal', 'pk' => 'id_pangkal', 'col' => 'pangkal_daun', 'title' => 'Pangkal Daun'],
        'bentuk' => ['table' => 'bentuk', 'pk' => 'id_bentuk', 'col' => 'bentuk_daun', 'title' => 'Bentuk Daun'],
        'tulang' => ['table' => 'tulang', 'pk' => 'id_tulang', 'col' => 'tulang_daun', 'title' => 'Tulang Daun'],
    ];

    public function index(string $type)
    {
        $cfg = $this->resolveConfig($type);
        $items = DB::table($cfg['table'])->orderByDesc($cfg['pk'])->get();

        return view('aquadmin.master.index', [
            'type' => $type,
            'cfg' => $cfg,
            'items' => $items,
            'allTypes' => self::CONFIG,
        ]);
    }

    public function store(Request $request, string $type)
    {
        $cfg = $this->resolveConfig($type);
        $data = $request->validate([
            'value' => ['required', 'string', 'max:100'],
        ]);

        DB::table($cfg['table'])->insert([
            $cfg['col'] => trim($data['value']),
        ]);

        return redirect()->route('aquadmin.master.index', $type)
            ->with('status', "{$cfg['title']} baru berhasil ditambahkan.");
    }

    public function update(Request $request, string $type, int $id)
    {
        $cfg = $this->resolveConfig($type);
        $data = $request->validate([
            'value' => ['required', 'string', 'max:100'],
        ]);

        $exists = DB::table($cfg['table'])->where($cfg['pk'], $id)->exists();
        if (!$exists) {
            abort(404);
        }

        DB::table($cfg['table'])->where($cfg['pk'], $id)->update([
            $cfg['col'] => trim($data['value']),
        ]);

        return redirect()->route('aquadmin.master.index', $type)
            ->with('status', "{$cfg['title']} berhasil diperbarui.");
    }

    public function destroy(string $type, int $id)
    {
        $cfg = $this->resolveConfig($type);
        DB::table($cfg['table'])->where($cfg['pk'], $id)->delete();

        return redirect()->route('aquadmin.master.index', $type)
            ->with('status', "{$cfg['title']} berhasil dihapus.");
    }

    private function resolveConfig(string $type): array
    {
        if (!array_key_exists($type, self::CONFIG)) {
            abort(404);
        }

        return self::CONFIG[$type];
    }
}
