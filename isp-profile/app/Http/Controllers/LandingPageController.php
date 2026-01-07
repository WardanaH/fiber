<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Mengambil semua layanan beserta paket-paket di dalamnya
        $services = Service::with('packages')->get();

        // Mengirim data ke view 'welcome'
        return view('welcome', compact('services'));
    }

    public function storeOrder(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string',
            'installation_address' => 'required',
        ]);

        // Simpan ke tabel orders
        \App\Models\Order::create($validated);

        return back()->with('success', 'Pendaftaran berhasil! Tim kami akan menghubungi Anda.');
    }

    public function adminDashboard()
    {
        // Mengambil data untuk ringkasan di dashboard
        $totalOrders = \App\Models\Order::count();
        $pendingOrders = \App\Models\Order::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalOrders', 'pendingOrders'));
    }

    public function adminOrders()
    {
        // Mengambil data pesanan beserta paket yang dipilih
        $orders = \App\Models\Order::with('package')->latest()->get();
        return view('admin.orders', compact('orders'));
    }
}
