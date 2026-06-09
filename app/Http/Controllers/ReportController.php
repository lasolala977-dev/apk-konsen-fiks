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
    public function exportReservationsPdf()
    {
        // Ambil data reservasi beserta relasinya
        $reservations = Reservation::with(['user', 'car'])
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        // Tampilkan view HTML
        return view('admin.reports.reservations_pdf', compact('reservations'));
    }
}
