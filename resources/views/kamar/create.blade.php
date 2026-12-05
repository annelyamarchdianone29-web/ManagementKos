<x-layout title="Tambah Kamar">

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('kamar.store') }}">
        <h1 class="h3 mb-3">Tambah Data Kamar</h1>
        @csrf
        @include('kamar._form', ['kamar' => null])
    </form>
</x-layout>