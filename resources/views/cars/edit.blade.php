<x-app-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-6">Редактировать автомобиль</h1>

        <form action="{{ route('cars.update', $car) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium">Марка</label>
                <input type="text" name="brand" value="{{ old('brand', $car->brand) }}" required class="w-full border rounded px-3 py-2" placeholder="Например, Toyota">
            </div>

            <div>
                <label class="block font-medium">Модель</label>
                <input type="text" name="model" value="{{ old('model', $car->model) }}" required class="w-full border rounded px-3 py-2" placeholder="Например, Camry">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">Объем двигателя (л)</label>
                    <input type="number" step="0.1" name="engine_volume" value="{{ old('engine_volume', $car->engine_volume) }}" required class="w-full border rounded px-3 py-2" placeholder="2.5">
                </div>
                <div>
                    <label class="block font-medium">Дата выпуска</label>
                    <input type="date" name="release_date" value="{{ old('release_date', $car->release_date) }}" required class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">Цвет</label>
                    <input type="text" name="color" value="{{ old('color', $car->color) }}" required class="w-full border rounded px-3 py-2" placeholder="Черный">
                </div>
                <div>
                    <label class="block font-medium">Цена (₽)</label>
                    <input type="number" name="price" value="{{ old('price', $car->price) }}" required class="w-full border rounded px-3 py-2" placeholder="2500000">
                </div>
            </div>

            <div>
                <label class="block font-medium">Статус</label>
                <select name="status" required class="w-full border rounded px-3 py-2">
                    <option value="available" @selected(old('status', $car->status) === 'available')>В наличии</option>
                    <option value="reserved" @selected(old('status', $car->status) === 'reserved')>Забронирован</option>
                    <option value="sold" @selected(old('status', $car->status) === 'sold')>Продан</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Описание</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2" placeholder="Дополнительные сведения...">{{ old('description', $car->description) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded">Обновить</button>
                <a href="{{ route('cars.index') }}" class="bg-gray-300 text-gray-800 px-5 py-2 rounded">Отмена</a>
            </div>
        </form>
    </div>
</x-app-layout>
