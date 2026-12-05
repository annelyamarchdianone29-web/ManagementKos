<x-layout title="Tambah Penghuni">

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('penghuni.store') }}">
        <h1 class="h3 mb-3">Tambah Data Penghuni</h1>
        @csrf
        @include('penghuni._form', ['penghuni' => null])
    </form>
</x-layout>