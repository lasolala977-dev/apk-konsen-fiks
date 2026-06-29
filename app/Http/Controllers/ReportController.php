<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Reservation;

class ReportController extends Controller
{
    /**
     * Tampilkan laporan daftar mobil untuk dicetak
     */
    public function exportCarsPdf()
    {
        // Ambil semua data mobil
        $cars = Car::orderBy('brand')->orderBy('model')->get();

        // Tampilkan view HTML
        return view('admin.reports.cars_pdf', compact('cars'));
    }

    /**
     * Tampilkan laporan reservasi untuk dicetak
     */
    public function exportReservationsPdf(Request $request)
    {
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
        ]);

        // Ambil data reservasi beserta relasinya
        $reservationsQuery = Reservation::with(['user', 'car'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('month')) {
            $reservationsQuery->whereMonth('start_date', (int) $validated['month']);
        }

        if ($request->filled('year')) {
            $reservationsQuery->whereYear('start_date', (int) $validated['year']);
        }

        $reservations = $reservationsQuery->get();

        // Tampilkan view HTML
        return view('admin.reports.reservations_pdf', compact('reservations'));
    }
}
