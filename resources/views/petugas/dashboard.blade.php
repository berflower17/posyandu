<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Petugas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-500">Jumlah Balita</p>
                        <p class="mt-2 text-3xl font-bold text-green-700">120</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-500">Ibu Hamil</p>
                        <p class="mt-2 text-3xl font-bold text-green-700">45</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-500">Jadwal Aktif</p>
                        <p class="mt-2 text-3xl font-bold text-green-700">4</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
