<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonorController extends Controller
{
    public function index(Request $request)
    {
        $query = Donor::where('status', 'tersedia')->latest();

        if ($request->filled('golongan_darah')) $query->where('golongan_darah', $request->golongan_darah);
        if ($request->filled('kota'))           $query->where('kota', 'like', '%'.$request->kota.'%');
        if ($request->filled('rumah_sakit'))    $query->where('rumah_sakit', 'like', '%'.$request->rumah_sakit.'%');

        $donors = $query->get();
        return view('pencari.cari', compact('donors'));
    }

    public function create()
    {
        return view('donor.daftar');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'no_hp'         => 'required|string|max:15',
            'golongan_darah'=> 'required|in:A,B,AB,O',
            'rhesus'        => 'required|in:+,-',
            'kota'          => 'required|string|max:100',
            'umur'          => 'required|integer|min:17|max:65',
            'rumah_sakit'   => 'required|string|max:150',
            'alamat_rs'     => 'required|string|max:255',
            'jadwal_donor'  => 'required|string|max:100',
            'status'        => 'required|in:tersedia,tidak_tersedia',
            'keterangan'    => 'nullable|string',
            'terakhir_donor'=> 'nullable|date',
        ]);

        Donor::create(array_merge($request->all(), ['user_id' => Auth::id()]));

        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.donors.index')->with('success', 'Data donor berhasil ditambahkan!');
        return redirect()->route('donor.dashboard')->with('success', 'Kamu berhasil terdaftar sebagai donor! 🩸');
    }

    public function show(Donor $donor)
    {
        $role = Auth::user()->role;
        if ($role === 'pencari') return view('pencari.detail', compact('donor'));
        if ($role === 'donor')   return view('donor.detail', compact('donor'));
        return view('admin.donor-detail', compact('donor'));
    }

    public function edit(Donor $donor)
    {
        $role = Auth::user()->role;
        if ($role === 'admin') return view('admin.donor-edit', compact('donor'));
        return view('donor.edit', compact('donor'));
    }

    public function update(Request $request, Donor $donor)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'no_hp'         => 'required|string|max:15',
            'golongan_darah'=> 'required|in:A,B,AB,O',
            'rhesus'        => 'required|in:+,-',
            'kota'          => 'required|string|max:100',
            'umur'          => 'required|integer|min:17|max:65',
            'rumah_sakit'   => 'required|string|max:150',
            'alamat_rs'     => 'required|string|max:255',
            'jadwal_donor'  => 'required|string|max:100',
            'status'        => 'required|in:tersedia,tidak_tersedia',
            'keterangan'    => 'nullable|string',
            'terakhir_donor'=> 'nullable|date',
        ]);

        $donor->update($request->all());

        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.donors.index')->with('success', 'Data donor diperbarui!');
        return redirect()->route('donor.dashboard')->with('success', 'Data kamu berhasil diperbarui!');
    }

    public function destroy(Donor $donor)
    {
        $donor->delete();
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.donors.index')->with('success', 'Data donor dihapus!');
        return redirect()->route('donor.dashboard')->with('success', 'Data donor dihapus.');
    }
}
