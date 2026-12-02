<x-app-layout>
    <div style="max-width: 1000px; margin: 30px auto; padding: 20px;">
        <h1 style="text-align: center; margin-bottom: 25px;">Административная панель</h1>

        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f5f5f5;">
                    <th style="padding: 10px;">ФИО</th>
                    <th style="padding: 10px;">Текст заявления</th>
                    <th style="padding: 10px;">Номер автомобиля</th>
                    <th style="padding: 10px;">Статус</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td style="padding: 10px;">
                            {{ $report->user->middlename ?? '' }}
                            {{ $report->user->name ?? '' }}
                            {{ $report->user->lastname ?? '' }}   
                        </td>

                        <td style="padding: 10px;">{{ $report->description }}</td>

                        <td style="padding: 10px;">{{ $report->number }}</td>

                        <td style="padding: 10px;">
                            <form class="status-form"
                                  action="{{ route('reports.status.update', $report->id) }}"
                                  method="POST">
                                @csrf
                                @method('patch')

                                <select name="status_id" id="status_id"
                                    @if ($report->status_id !== 1) disabled @endif
                                    style="padding: 5px;">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->id }}"
                                            {{ $status->id === $report->status_id ? 'selected' : '' }}>
                                            {{ $status->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px; text-align: center;">
            {{ $reports->links() }}
        </div>
    </div>
</x-app-layout>