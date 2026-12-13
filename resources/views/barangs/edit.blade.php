<x-app-layout>
    <x-slot name="header">
        <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase">Edit Barang</h1>
    </x-slot>

    <div class="max-w-2xl nb-card p-6">
        <form method="POST" action="{{ route('barangs.update', $barang) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('barangs._form')
        </form>
    </div>
</x-app-layout>
