<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Картотека автомагазина</h1>
            @if(auth()->check() && auth()->user()->role === 'employee')
                <a href="{{ route('cars.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Добавить авто</a>
            @endif
        </div>

        <!-- Поиск по марке -->
        <form method="GET" action="{{ route('cars.index') }}" class="mb-6 flex gap-2">
            <input type="text" name="brand" value="{{ request('brand') }}" placeholder="Поиск по марке..." class="border rounded px-3 py-2">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Найти</button>
        </form>

        <!-- Сетка автомобилей -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($cars as $car)
                <div class="bg-white p-5 rounded shadow border">
                    <h2 class="text-xl font-bold">{{ $car->brand }} {{ $car->model }}</h2>
                    <p class="text-gray-600">Объем двигателя: {{ $car->engine_volume }} л.</p>
                    <p class="text-gray-600">Дата выпуска: {{ $car->release_date }}</p>
                    <p class="text-gray-600">Цвет: {{ $car->color }}</p>
                    <p class="text-lg font-semibold mt-2">{{ number_format($car->price, 0, ',', ' ') }} ₽</p>
                    <p class="mt-2">Статус:
                        <span class="font-bold {{ $car->status === 'available' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $car->status === 'available' ? 'В наличии' : ($car->status === 'reserved' ? 'Зарезервирован' : 'Продан') }}
                        </span>
                    </p>

                    <!-- Кнопка брони для клиента -->
                    @auth
                        @if(auth()->user()->role === 'client' && $car->status === 'available')
                            <form action="{{ route('cars.reserve', $car) }}" method="POST" class="mt-4">
                                @csrf
                                <input type="text" name="phone" placeholder="Ваш телефон" required class="border rounded px-2 py-1 w-full mb-2">
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-full">Зарезервировать</button>
                            </form>
                        @endif

                        <!-- Кнопки управления для работника -->
                        @if(auth()->user()->role === 'employee')
                            <div class="mt-4 flex gap-2">
                                <a href="{{ route('cars.edit', $car) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Редактировать</a>
                                <form action="{{ route('cars.destroy', $car) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Удалить</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
