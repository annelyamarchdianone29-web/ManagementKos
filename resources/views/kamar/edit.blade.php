<x-layout title="Edit Kamar">

    <form method="POST" action="{{ route('kamar.update', $kamar) }}">
        <h1 class="h3 mb-3">Edit</h1>
        @csrf
        @method('PUT')
        @include('kamar._form', ['kamar' => $kamar])
    </form>
</x-layout>