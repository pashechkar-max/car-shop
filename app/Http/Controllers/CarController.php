<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;


class CarController extends Controller
{
    // Главная страница картотеки (доступна всем)
    public function index(Request $request)
    {
        $query = Car::query();
        // Простой поиск по марке
        if ($request->filled('brand')) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }
        $cars = $query->orderBy('created_at', 'desc')->get();
        return view('cars.index', compact('cars'));
    }

    // Форма добавления авто (только работник)
    public function create()
    {
        abort_if(auth()->user()->role !== 'employee', 403);
        return view('cars.create');
    }

    // Сохранение нового авто в БД
    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'employee', 403);
        $data = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'engine_volume' => 'required|numeric|min:0.5|max:10',
            'release_date' => 'required|date',
            'color' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);
        Car::create($data);
        return redirect()->route('cars.index')->with('success', 'Автомобиль добавлен в картотеку!');
    }

    // Форма редактирования (только работник)
    public function edit(Car $car)
    {
        abort_if(auth()->user()->role !== 'employee', 403);
        return view('cars.edit', compact('car'));
    }

    // Обновление данных авто
    public function update(Request $request, Car $car)
    {
        abort_if(auth()->user()->role !== 'employee', 403);
        $data = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'engine_volume' => 'required|numeric',
            'release_date' => 'required|date',
            'color' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|in:available,reserved,sold',
            'description' => 'nullable|string',
        ]);
        $car->update($data);
        return redirect()->route('cars.index')->with('success', 'Данные автомобиля обновлены!');
    }

    // Удаление авто
    public function destroy(Car $car)
    {
        abort_if(auth()->user()->role !== 'employee', 403);
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Автомобиль удален из базы.');
    }
}
