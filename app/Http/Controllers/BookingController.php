<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    // ===============================================
    // Upload bukti transfer (langsung ubah jadi 'paid')
    // ===============================================
    public function uploadProof(Request $request, \App\Models\Booking $booking)
    {
        // Pastikan user hanya bisa unggah untuk booking miliknya
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        Log::info('uploadProof HIT', [
            'booking_id' => $booking->id,
            'user_id'    => $request->user()->id,
            'status'     => $booking->status,
        ]);

        // Validasi file bukti transfer (max 5MB)
        $data = $request->validate([
            'proof' => ['required','image','mimes:jpg,jpeg,png,webp','max:5120'],
        ]);

        try {
            // Simpan file ke storage/app/public/bukti_transfer/{user_id}
            $path = $data['proof']->store("bukti_transfer/{$request->user()->id}", 'public');

            // Update data pesanan: simpan gambar & ubah status jadi 'paid'
            // Gunakan forceFill agar tetap berhasil meski kolom tidak ada di $fillable
            $booking->forceFill([
                'proof_image' => $path,
                'status'      => 'paid',
            ])->save();

            Log::info('uploadProof UPDATED', [
                'booking_id' => $booking->id,
                'proof'      => $path,
                'new_status' => 'paid',
            ]);

            return redirect()->route('orders.mine')
                ->with('ok', 'Bukti transfer berhasil diunggah! Status pesanan otomatis menjadi paid.');
        } catch (\Throwable $e) {
            Log::error('uploadProof FAILED', [
                'booking_id' => $booking->id,
                'error'      => $e->getMessage(),
            ]);

            return redirect()->route('orders.mine')
                ->withErrors(['proof' => 'Upload gagal: '.$e->getMessage()]);
        }
    }

    // ======================================================
    // Halaman checkout (membuat pesanan baru)
    // ======================================================
    public function create($slug)
    {
        $package = Package::where('slug',$slug)->firstOrFail();
        return view('checkout.create', compact('package'));
    }

    // ======================================================
    // Simpan pesanan baru ke database
    // ======================================================
    public function store(Request $request, $slug)
    {
        $package = Package::where('slug',$slug)->firstOrFail();

        $data = $request->validate([
            'travel_date' => ['required','date','after:today'],
            'people'      => ['required','integer','min:1','max:20'],
            'note'        => ['nullable','string','max:500'],
        ]);

        $total = $package->price * $data['people'];

        DB::transaction(function() use ($data,$package,$total,$request) {
            Booking::create([
                'user_id'    => $request->user()->id,
                'package_id' => $package->id,
                'travel_date'=> $data['travel_date'],
                'people'     => $data['people'],
                'note'       => $data['note'] ?? null,
                'total'      => $total,
                'status'     => 'pending',
            ]);
        });

        return redirect()->route('orders.mine')->with('ok','Pesanan berhasil dibuat!');
    }

    // ======================================================
    // Halaman "Pesanan Saya"
    // ======================================================
    public function mine(Request $request)
    {
        $orders = Booking::with('package')
            ->where('user_id',$request->user()->id)
            ->latest()
            ->paginate(10);

        return view('checkout.mine', compact('orders'));
    }
}
