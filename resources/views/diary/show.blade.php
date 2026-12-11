<x-layout>
  <x-slot:title>
    {{ $diary->title }}
  </x-slot:title>
  <h1>{{ $diary->title }}</h1>
  <form action="/diary/{{ $diary->id }}" method="post">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</x-layout>