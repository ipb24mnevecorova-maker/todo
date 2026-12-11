<x-layout>
    <x-slot:title>Rediģet uzdevumu</x-slot:title>
    <h1>Rediģet uzdevumu</h1>
    <form action="/todos/{{ $todo->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>
            <input name="content" value="{{ $todo->content }}" />
            @error("content")
                <p>{{ $message }}</p>
            @enderror
        </label>
        @error("content")
            <p>{{ $message }}</p>
        @enderror
        <label>
            Izpildīts:
            <input name="completed" type="hidden" value="0">
            <input name="completed" type="checkbox" value="1" {{ old("completed", $todo->completed) ? 'checked' : '' }}>   
        </label>
        @error("completed")
            <p>{{ $message }}</p>
        @enderror
        <button>Saglabāt</button>
    </form>
</x-layout>