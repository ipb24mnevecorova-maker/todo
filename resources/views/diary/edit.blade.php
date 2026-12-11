<x-layout>
    <x-slot:title>Rediģet ierakstu</x-slot:title>
    <h1>Rediģet ierakstu</h1>
    <form action="/diary/{{ $diary->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>
            <input name="title" value="{{ $diary->title }}" />
            
        </label>
            @error("title")
                <p>{{ $message }}</p>
            @enderror
        <label>
            <input name="body" value="{{ $diary->body }}" />
            
        </label>
            @error("body")
                <p>{{ $message }}</p>
            @enderror
        <label>
            <input name="date" type="date" value="{{ $diary->date }}" />
        </label>
        @error("date")
            <p>{{ $message }}</p>
        @enderror
        <button>Saglabāt</button>
    </form>
</x-layout>