<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    // READ - tampilkan semua donor
    public function index(Request $request)
    {
        $query = Donor::latest();

        // Filter golongan darah
        if ($request->filled('golongan_darah')) {
            $query->where('golongan_darah', $request->golongan_darah);
        }

        // Filter kota
        if ($request->filled('kota')) {
            $query->where('kota', 'like', '%' . $request->kota . '%');
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $donors = $query->get();

        return view('donors.index', compact('donors'));
    }

    // CREATE - tampilkan form tambah donor
    public function create()
    {
        return view('donors.create');
    }

    // STORE - simpan donor baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:100',
            'no_hp'          => 'required|string|max:15',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'rhesus'         => 'required|in:+,-',
            'kota'           => 'required|string|max:100',
            'umur'           => 'required|integer|min:17|max:65',
            'status'         => 'required|in:tersedia,tidak_tersedia',
            'keterangan'     => 'nullable|string',
            'terakhir_donor' => 'nullable|date',
        ], [
            'nama.required'           => 'Nama wajib diisi.',
            'no_hp.required'          => 'Nomor HP wajib diisi.',
            'golongan_darah.required' => 'Golongan darah wajib dipilih.',
            'rhesus.required'         => 'Rhesus wajib dipilih.',
            'kota.required'           => 'Kota wajib diisi.',
            'umur.required'           => 'Umur wajib diisi.',
            'umur.min'                => 'Umur minimal 17 tahun.',
            'umur.max'                => 'Umur maksimal 65 tahun.',
        ]);

        Donor::create($request->all());

        return redirect()->route('donors.index')
            ->with('success', 'Data donor berhasil ditambahkan! Terima kasih sudah mau membantu. 🩸');
    }

    // SHOW - detail donor
    public function show(Donor $donor)
    {
        return view('donors.show', compact('donor'));
    }

    // EDIT - tampilkan form edit
    public function edit(Donor $donor)
    {
        return view('donors.edit', compact('donor'));
    }

    // UPDATE - simpan perubahan data donor
    public function update(Request $request, Donor $donor)
    {
        $request->validate([
            'nama'           => 'required|string|max:100',
            'no_hp'          => 'required|string|max:15',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'rhesus'         => 'required|in:+,-',
            'kota'           => 'required|string|max:100',
            'umur'           => 'required|integer|min:17|max:65',
            'status'         => 'required|in:tersedia,tidak_tersedia',
            'keterangan'     => 'nullable|string',
            'terakhir_donor' => 'nullable|date',
        ]);

        $donor->update($request->all());

        return redirect()->route('donors.index')
            ->with('success', 'Data donor berhasil diperbarui!');
    }

    // DELETE - hapus data donor
    public function destroy(Donor $donor)
    {
        $donor->delete();

        return redirect()->route('donors.index')
            ->with('success', 'Data donor berhasil dihapus.');
    }
}
