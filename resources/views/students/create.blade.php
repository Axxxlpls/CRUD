@extends('layouts.app')
@section('title','Nuevo estudiante')
@section('content')
<h1 class="text-xl font-bold mb-4">Nuevo estudiante</h1>
<form action="{{ route('students.store') }}" method="POST" class="bg-white shadow rounded p-4 space-y-4">
  @csrf
  <div>
    <label class="block text-sm font-medium mb-1">Nombre</label>
    <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Correo</label>
    <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Semestre</label>
    <input type="number" name="semester" min="1" max="12" value="{{ old('semester') }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Carrera</label>
    <select name="career_id" class="w-full border rounded px-3 py-2">
      <option value="">-- Selecciona --</option>
      @foreach ($careers as $c)
        <option value="{{ $c->id }}" @selected(old('career_id')==$c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="flex gap-2">
    <a href="{{ route('students.index') }}" class="px-3 py-2 rounded border">Cancelar</a>
    <button class="px-3 py-2 rounded bg-blue-600 text-white">Guardar</button>
  </div>
</form>
@endsection
