<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalDonor     = Donor::count();
        $siapDonor      = Donor::where('status', 'tersedia')->count();
        $totalUser      = User::count();
        $totalPencari   = User::where('role', 'pencari')->count();
        $totalDonorUser = User::where('role', 'donor')->count();
        $donors         = Donor::latest()->take(8)->get();
        return view('admin.dashboard', compact('totalDonor','siapDonor','totalUser','totalPencari','totalDonorUser','donors'));
    }

    public function donor()
    {
        $user  = Auth::user();
        $donor = Donor::where('user_id', $user->id)->latest()->first();
        $totalTersedia = Donor::where('status', 'tersedia')->count();
        return view('donor.dashboard', compact('user', 'donor', 'totalTersedia'));
    }

    public function pencari()
    {
        $user   = Auth::user();
        $donors = Donor::where('status', 'tersedia')->latest()->take(6)->get();
        $total  = Donor::where('status', 'tersedia')->count();
        return view('pencari.dashboard', compact('user', 'donors', 'total'));
    }
}
