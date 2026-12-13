<x-app-layout>
    <x-slot name="header">
        <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase">Tambah Barang</h1>
    </x-slot>

    <div class="max-w-2xl nb-card p-6">
        <form method="POST" action="{{ route('barangs.store') }}" enctype="multipart/form-data">
            @csrf
            @include('barangs._form', ['barang' => null])
        </form>
    </div>
</x-app-layout>
