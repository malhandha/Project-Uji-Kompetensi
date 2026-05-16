<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    /**
     * INDEX
     */
    public function index(): View
    {
        $pegawais = Pegawai::oldest()->paginate(10);
        $genderData = Pegawai::select(
            'kelamin',
            DB::raw('count(*) as total')
        )
            ->groupBy('kelamin')
            ->get();

        // Pendidikan Chart
        $pendidikanData = Pegawai::select(
            'pendidikan',
            DB::raw('count(*) as total')
        )
            ->groupBy('pendidikan')
            ->get();

        // Usia Chart
        $usiaGroups = [
            '17-20' => 0,
            '21-25' => 0,
            '26-30' => 0,
            '31+' => 0,
        ];

        foreach (Pegawai::all() as $pegawai) {

            $usia = Carbon::parse(
                $pegawai->tanggal_lahir
            )->age;

            if ($usia >= 17 && $usia <= 20) {
                $usiaGroups['17-20']++;
            } elseif ($usia >= 21 && $usia <= 25) {
                $usiaGroups['21-25']++;
            } elseif ($usia >= 26 && $usia <= 30) {
                $usiaGroups['26-30']++;
            } else {
                $usiaGroups['31+']++;
            }
        }

        return view('pegawai.index', compact(
            'pegawais',
            'genderData',
            'pendidikanData',
            'usiaGroups'
        ));
    }

    /**
     * STORE
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi
        $request->validate([
            'name'            => 'required',
            'pendidikan'      => 'required',
            'tanggal_lahir'   => 'required|date',
            'kelamin'         => 'required',
        ]);

        // Simpan Data
        Pegawai::create([
            'name'            => $request->name,
            'pendidikan'      => $request->pendidikan,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'kelamin'         => $request->kelamin,
        ]);

        // Redirect
        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan!');
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id): RedirectResponse
    {
        // Validasi
        $request->validate([
            'name'            => 'required',
            'pendidikan'      => 'required',
            'tanggal_lahir'   => 'required|date',
            'kelamin'         => 'required',
        ]);

        // Cari Pegawai
        $pegawai = Pegawai::findOrFail($id);

        // Update
        $pegawai->update([
            'name'            => $request->name,
            'pendidikan'      => $request->pendidikan,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'kelamin'         => $request->kelamin,
        ]);

        // Redirect
        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diupdate!');
    }

    /**
     * DELETE
     */
    public function destroy($id): RedirectResponse
    {
        // Cari Pegawai
        $pegawai = Pegawai::findOrFail($id);

        // Hapus
        $pegawai->delete();

        // Redirect
        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus!');
    }
}
