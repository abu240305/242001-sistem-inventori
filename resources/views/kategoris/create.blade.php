<x-app-layout>
    <x-slot name="header">
        <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase">Tambah Kategori</h1>
    </x-slot>

    <div class="max-w-2xl nb-card p-6">
        <form method="POST" action="{{ route('kategoris.store') }}">
            @csrf
            @include('kategoris._form')
        </form>
    </div>
</x-app-layout>
