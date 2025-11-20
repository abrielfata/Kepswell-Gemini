<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Manager') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Laporan Live Session</h3>
                    
                    @if($sessions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Host</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Akun TikTok</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">GMV Laporan</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Screenshot</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($sessions as $session)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">#{{ $session->id }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $session->host->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $session->asset->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">
                                                Rp {{ number_format($session->host_reported_gmv ?? 0, 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $session->status === 'REPORTED' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    {{ $session->status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($session->screenshot_path)
                                                    <a href="{{ Storage::url($session->screenshot_path) }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                                                        Lihat Screenshot
                                                    </a>
                                                @else
                                                    <span class="text-gray-400">Tidak ada</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $session->created_at->format('d M Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            {{ $sessions->links() }}
                        </div>
                    @else
                        <p class="text-gray-500">Belum ada laporan live session. Data akan muncul otomatis saat Host mengirim screenshot via Telegram Bot.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>