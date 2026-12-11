<x-layout>
  <x-slot:title>
    {{ $todo->content }}
  </x-slot:title>
  <h1>{{ $todo->content }}</h1>
  <form action="/todos/{{ $todo->id }}" method="post">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
  </form>
</x-layout>