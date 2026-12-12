<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Список всех машин.
     */
    public function index()
    {
        return response()->json(Car::all());
    }

    /**
     * Создание новой машины.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $car = Car::create($validated);

        return response()->json($car, 201);
    }

    /**
     * Информация о машине.
     */
    public function show(Car $car)
    {
        return response()->json($car);
    }

    /**
     * Обновление машины.
     */
    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $car->update($validated);

        return response()->json($car);
    }

    /**
     * Удаление машины.
     */
    public function destroy(Car $car)
    {
        $car->delete();

        return response()->noContent();
    }
}
