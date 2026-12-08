<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\PaymentMethod;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    // ── 1. Sesi Parkir ────────────────────────────────────────────────────────
    public function sessions(Request $request)
    {
        $filter = $request->query('status', 'all');
        $sessions = collect();
        $counts = ['all' => 0, 'active' => 0, 'cancelled' => 0];

        if (Schema::hasTable('reservations')) {
            $base = Reservation::where('user_id', Auth::id())
                ->where('booking_type', 'reservasi');

            $counts['all']       = (clone $base)->count();
            $counts['active']    = (clone $base)->where('status', 'active')->count();
            $counts['cancelled'] = (clone $base)->where('status', 'cancelled')->count();

            $q = (clone $base)->latest();
            if (in_array($filter, ['active', 'cancelled'], true)) {
                $q->where('status', $filter);
            }
            $sessions = $q->get();
        }

        return view('account.sessions', compact('sessions', 'filter', 'counts'));
    }

    public function cancelSession(string $code)
    {
        if (Schema::hasTable('reservations')) {
            $res = Reservation::where('booking_code', $code)
                ->where('user_id', Auth::id())
                ->first();
            if ($res) {
                $res->update(['status' => 'cancelled']);
                return back()->with('success', "Reservasi {$code} berhasil dibatalkan.");
            }
        }
        return back()->with('error', 'Reservasi tidak ditemukan.');
    }

    // ── 2. Parkir Bulanan ─────────────────────────────────────────────────────
    public function monthly()
    {
        $passes = collect();
        if (Schema::hasTable('reservations')) {
            $passes = Reservation::where('user_id', Auth::id())
                ->where('booking_type', 'bulanan')
                ->latest()
                ->get();
        }

        $recommended = collect(ParkingController::lots())
            ->where('driveUp', false)
            ->take(4)
            ->values();

        return view('account.monthly', compact('passes', 'recommended'));
    }

    // ── 3. Favorit ────────────────────────────────────────────────────────────
    public function favorites()
    {
        $lotsById = collect(ParkingController::lots())->keyBy('id');
        $favoriteIds = [];

        if (Schema::hasTable('favorites')) {
            $favoriteIds = Favorite::where('user_id', Auth::id())
                ->latest()
                ->pluck('parking_lot_id')
                ->all();
        }

        $favoriteLots = collect($favoriteIds)
            ->map(fn ($id) => $lotsById->get((int) $id))
            ->filter()
            ->values();

        $suggestions = collect(ParkingController::lots())
            ->filter(fn ($lot) => ! in_array($lot['id'], $favoriteIds, true))
            ->take(4)
            ->values();

        return view('account.favorites', compact('favoriteLots', 'suggestions'));
    }

    public function toggleFavorite(Request $request)
    {
        $request->validate([
            'parking_lot_id' => 'required|integer',
        ]);

        if (! Schema::hasTable('favorites')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Jalankan php artisan migrate terlebih dahulu.'], 500);
            }
            return back()->with('error', 'Tabel favorit belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $lotId = (int) $request->input('parking_lot_id');
        $existing = Favorite::where('user_id', Auth::id())
            ->where('parking_lot_id', $lotId)
            ->first();

        if ($existing) {
            $existing->delete();
            $favorited = false;
            $msg = 'Lokasi dihapus dari daftar Favorit.';
        } else {
            Favorite::create([
                'user_id'        => Auth::id(),
                'parking_lot_id' => $lotId,
            ]);
            $favorited = true;
            $msg = 'Lokasi ditambahkan ke daftar Favorit.';
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'favorited' => $favorited, 'message' => $msg]);
        }

        return back()->with('success', $msg);
    }

    // ── 4. Profil ─────────────────────────────────────────────────────────────
    public function profile()
    {
        $user = Auth::user();
        $stats = [
            'reservations' => Schema::hasTable('reservations') ? Reservation::where('user_id', $user->id)->count() : 0,
            'favorites'    => Schema::hasTable('favorites') ? Favorite::where('user_id', $user->id)->count() : 0,
            'vehicles'     => Schema::hasTable('vehicles') ? Vehicle::where('user_id', $user->id)->count() : 0,
        ];
        return view('account.profile', compact('user', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'        => 'nullable|string|max:30',
            'new_password' => 'nullable|min:6|confirmed',
        ], [
            'name.required'          => 'Nama lengkap tidak boleh kosong.',
            'email.required'         => 'Email tidak boleh kosong.',
            'email.unique'           => 'Email sudah digunakan akun lain.',
            'new_password.min'       => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $data = [
            'name'  => trim($validated['name']),
            'email' => trim($validated['email']),
        ];

        if (Schema::hasColumn('users', 'phone')) {
            $data['phone'] = $validated['phone'] ? trim($validated['phone']) : null;
        }

        if (! empty($validated['new_password'])) {
            $data['password'] = Hash::make($validated['new_password']);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // ── 5. Metode Pembayaran ──────────────────────────────────────────────────
    public function payments()
    {
        $methods = collect();
        if (Schema::hasTable('payment_methods')) {
            $methods = PaymentMethod::where('user_id', Auth::id())
                ->orderByDesc('is_default')
                ->latest()
                ->get();
        }
        return view('account.payments', compact('methods'));
    }

    public function storePayment(Request $request)
    {
        if (! Schema::hasTable('payment_methods')) {
            return back()->with('error', 'Tabel payment_methods belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $validated = $request->validate([
            'type'           => 'required|in:E-Wallet,Kartu Debit / Kredit,Virtual Account,QRIS',
            'provider'       => 'required|string|max:50',
            'label'          => 'required|string|max:80',
            'account_number' => 'required|string|max:60',
            'is_default'     => 'nullable|boolean',
        ], [
            'provider.required'       => 'Pilih penyedia pembayaran.',
            'label.required'          => 'Nama pemilik / label wajib diisi.',
            'account_number.required' => 'Nomor akun / kartu wajib diisi.',
        ]);

        $hasAny = PaymentMethod::where('user_id', Auth::id())->exists();
        $makeDefault = $request->boolean('is_default') || ! $hasAny;

        if ($makeDefault) {
            PaymentMethod::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        PaymentMethod::create([
            'user_id'        => Auth::id(),
            'type'           => $validated['type'],
            'provider'       => trim($validated['provider']),
            'label'          => trim($validated['label']),
            'account_number' => trim($validated['account_number']),
            'is_default'     => $makeDefault,
        ]);

        return back()->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function defaultPayment(int $id)
    {
        if (Schema::hasTable('payment_methods')) {
            $method = PaymentMethod::where('id', $id)->where('user_id', Auth::id())->first();
            if ($method) {
                PaymentMethod::where('user_id', Auth::id())->update(['is_default' => false]);
                $method->update(['is_default' => true]);
                return back()->with('success', "{$method->provider} dijadikan metode pembayaran utama.");
            }
        }
        return back()->with('error', 'Metode pembayaran tidak ditemukan.');
    }

    public function destroyPayment(int $id)
    {
        if (Schema::hasTable('payment_methods')) {
            $method = PaymentMethod::where('id', $id)->where('user_id', Auth::id())->first();
            if ($method) {
                $wasDefault = $method->is_default;
                $method->delete();
                if ($wasDefault) {
                    $next = PaymentMethod::where('user_id', Auth::id())->first();
                    if ($next) {
                        $next->update(['is_default' => true]);
                    }
                }
                return back()->with('success', 'Metode pembayaran dihapus.');
            }
        }
        return back()->with('error', 'Metode pembayaran tidak ditemukan.');
    }

    // ── 6. Kendaraan ──────────────────────────────────────────────────────────
    public function vehicles()
    {
        $vehicles = collect();
        if (Schema::hasTable('vehicles')) {
            $vehicles = Vehicle::where('user_id', Auth::id())
                ->orderByDesc('is_default')
                ->latest()
                ->get();
        }
        return view('account.vehicles', compact('vehicles'));
    }

    public function storeVehicle(Request $request)
    {
        if (! Schema::hasTable('vehicles')) {
            return back()->with('error', 'Tabel vehicles belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $validated = $request->validate([
            'plate_number' => 'required|string|max:30',
            'vehicle_type' => 'required|in:Mobil,SUV / MPV,Motor',
            'brand_model'  => 'nullable|string|max:80',
            'color'        => 'nullable|string|max:40',
            'is_default'   => 'nullable|boolean',
        ], [
            'plate_number.required' => 'Nomor polisi wajib diisi.',
        ]);

        $hasAny = Vehicle::where('user_id', Auth::id())->exists();
        $makeDefault = $request->boolean('is_default') || ! $hasAny;

        if ($makeDefault) {
            Vehicle::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        Vehicle::create([
            'user_id'      => Auth::id(),
            'plate_number' => strtoupper(trim($validated['plate_number'])),
            'vehicle_type' => $validated['vehicle_type'],
            'brand_model'  => $validated['brand_model'] ? trim($validated['brand_model']) : null,
            'color'        => $validated['color'] ? trim($validated['color']) : null,
            'is_default'   => $makeDefault,
        ]);

        return back()->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function defaultVehicle(int $id)
    {
        if (Schema::hasTable('vehicles')) {
            $v = Vehicle::where('id', $id)->where('user_id', Auth::id())->first();
            if ($v) {
                Vehicle::where('user_id', Auth::id())->update(['is_default' => false]);
                $v->update(['is_default' => true]);
                return back()->with('success', "Kendaraan {$v->plate_number} dijadikan kendaraan utama.");
            }
        }
        return back()->with('error', 'Kendaraan tidak ditemukan.');
    }

    public function destroyVehicle(int $id)
    {
        if (Schema::hasTable('vehicles')) {
            $v = Vehicle::where('id', $id)->where('user_id', Auth::id())->first();
            if ($v) {
                $wasDefault = $v->is_default;
                $v->delete();
                if ($wasDefault) {
                    $next = Vehicle::where('user_id', Auth::id())->first();
                    if ($next) {
                        $next->update(['is_default' => true]);
                    }
                }
                return back()->with('success', 'Kendaraan berhasil dihapus.');
            }
        }
        return back()->with('error', 'Kendaraan tidak ditemukan.');
    }
}
