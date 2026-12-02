<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Список заявок') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <a href="{{ route('reports.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-500 text-white rounded">Создать заявку</a>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Номер автомобиля</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Описание</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата создания</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($reports as $report)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $report->number }}</td>
                                    <td class="px-6 py-4">{{ $report->description }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $report->created_at }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $report->status->name ?? 'Не заполнено' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('reports.edit', $report->id) }}" class="text-blue-600 hover:text-blue-900">Редактировать</a>
                                        <form method="POST" action="{{ route('reports.destroy', $report->id) }}" class="inline-block ml-2">
                                            @method('delete')
                                            @csrf
                                            <input type="submit" value="Удалить" class="text-red-600 hover:text-red-900 cursor-pointer">
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        <span class="font-semibold">Сортировка по дате создания: </span>
                        <a href="{{ route('reports.index', ['sort' => 'desc', 'status' => request('status')]) }}" class="text-blue-600 hover:text-blue-900">Сначала новые</a>
                        <a href="{{ route('reports.index', ['sort' => 'asc', 'status' => request('status')]) }}" class="text-blue-600 hover:text-blue-900 ml-2">Сначала старые</a>
                    </div>

                    <div class="mt-4">
                        <p class="font-semibold">Фильтрация по статусу заявки</p>
                        <ul class="flex space-x-4 mt-2">
                            @foreach($statuses as $status)
                                <li>
                                    <a href="{{ route('reports.index', ['sort' => request('sort'), 'status' => $status->id]) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ $status->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-4">
                        {{ $reports->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>