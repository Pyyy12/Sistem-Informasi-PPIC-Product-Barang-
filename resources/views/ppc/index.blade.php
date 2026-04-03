<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PPC Monitoring Pabrik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Production Plan Monitoring</h1>
        
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Target</th>
                        <th class="p-4">Aktual</th>
                        <th class="p-4">Progress</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plans as $plan)
                    <border-b>
                        <td class="p-4">{{ $plan->plan_date }}</td>
                        <td class="p-4 font-semibold">{{ $plan->product->name }}</td>
                        <td class="p-4">{{ $plan->target_qty }}</td>
                        <td class="p-4">{{ $plan->actual_qty }}</td>
                        <td class="p-4">
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ $plan->efficiency }}%"></div>
                            </div>
                            <small>{{ number_format($plan->efficiency, 2) }}%</small>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs {{ $plan->status == 'Completed' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                {{ $plan->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>