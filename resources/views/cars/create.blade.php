<x-app-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-6">Добавить автомобиль в картотеку</h1>

        <form action="{{ route('cars.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Марка</label>
                <input type="text" name="brand" required class="w-full border rounded px-3 py-2" placeholder="Например, Toyota">
            </div>

            <div>
                <label class="block font-medium">Модель</label>
                <input type="text" name="model" required class="w-full border rounded px-3 py-2" placeholder="Например, Camry">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">Объем двигателя (л)</label>
                    <input type="number" step="0.1" name="engine_volume" required class="w-full border rounded px-3 py-2" placeholder="2.5">
                </div>
                <div>
                    <label class="block font-medium">Дата выпуска</label>
                    <input type="date" name="release_date" required class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">Цвет</label>
                    <input type="text" name="color" required class="w-full border rounded px-3 py-2" placeholder="Черный">
                </div>
                <div>
                    <label class="block font-medium">Цена (₽)</label>
                    <input type="number" name="price" required class="w-full border rounded px-3 py-2" placeholder="2500000">
                </div>
            </div>

            <div>
                <label class="block font-medium">Описание</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2" placeholder="Дополнительные сведения..."></textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded">Сохранить</button>
                <a href="{{ route('cars.index') }}" class="bg-gray-300 text-gray-800 px-5 py-2 rounded">Отмена</a>
            </div>
        </form>
    </div>
</x-app-layout>
