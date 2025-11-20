<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Upload Laporan (Manual Cadangan)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Info:</strong> Gunakan Telegram Bot untuk laporan otomatis! Halaman ini hanya untuk cadangan jika bot sedang down.
                                </p>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold mb-4">Upload Screenshot GMV</h3>
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('host.upload.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="screenshot">
                                Screenshot GMV
                            </label>
                            <input type="file" name="screenshot" id="screenshot" accept="image/*" required
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Upload Laporan
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 p-4 bg-gray-50 rounded">
                        <h4 class="font-semibold mb-2">Cara Menggunakan Telegram Bot:</h4>
                        <ol class="list-decimal list-inside text-sm text-gray-600 space-y-1">
                            <li>Buka Telegram dan cari bot: <strong>@YourBotName</strong></li>
                            <li>Kirim screenshot GMV langsung ke chat bot</li>
                            <li>Bot akan membaca angka GMV secara otomatis menggunakan AI</li>
                            <li>Laporan langsung masuk ke Dashboard Manager!</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>