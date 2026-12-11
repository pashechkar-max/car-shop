<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Список заявок (клиент видит свои, работник - все)
    public function index()
    {
        if (auth()->user()->role === 'employee') {
            $reservations = Reservation::with(['user', 'car'])->latest()->get();
        } else {
            $reservations = Reservation::with('car')->where('user_id', auth()->id())->latest()->get();
        }
        return view('reservations.index', compact('reservations'));
    }

    // Клиент отправляет заявку на резерв
    public function store(Request $request, Car $car)
    {
        if ($car->status !== 'available') {
            return back()->with('error', 'Этот автомобиль уже зарезервирован или продан.');
        }

        $request->validate(['phone' => 'required|string|max:20']);

        Reservation::create([
            'user_id' => auth()->id(),
            'car_id' => $car->id,
            'phone' => $request->phone,
        ]);

        // Меняем статус машины на "Зарезервировано"
        $car->update(['status' => 'reserved']);

        return redirect()->route('reservations.index')->with('success', 'Заявка на бронирование отправлена!');
    }

    // Работник меняет статус заявки (подтвердить / отклонить)
    public function updateStatus(Request $request, Reservation $reservation)
    {
        abort_if(auth()->user()->role !== 'employee', 403);

        $status = $request->input('status'); // 'approved' или 'rejected'
        $reservation->update(['status' => $status]);

        // Если заявка отклонена — возвращаем авто в свободную продажу
        if ($status === 'rejected') {
            $reservation->car->update(['status' => 'available']);
        }

        return back()->with('success', 'Статус заявки обновлен.');
    }
}

