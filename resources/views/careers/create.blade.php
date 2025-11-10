@extends('layouts.app')
@section('title','Nueva carrera')
@section('content')
<h1 class="text-xl font-bold mb-4">Nueva carrera</h1>
<form action="{{ route('careers.store') }}" method="POST" class="bg-white shadow rounded p-4 space-y-4">
  @csrf
  <div>
    <label class="block text-sm font-medium mb-1">Nombre</label>
    <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div class="flex gap-2">
    <a href="{{ route('careers.index') }}" class="px-3 py-2 rounded border">Cancelar</a>
    <button class="px-3 py-2 rounded bg-blue-600 text-white">Guardar</button>
  </div>
</form>
@endsection
