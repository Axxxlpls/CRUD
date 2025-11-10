@extends('layouts.app')
@section('title','Editar estudiante')
@section('content')
<h1 class="text-xl font-bold mb-4">Editar estudiante</h1>
<form action="{{ route('students.update',$student) }}" method="POST" class="bg-white shadow rounded p-4 space-y-4">
  @csrf @method('PUT')
  <div>
    <label class="block text-sm font-medium mb-1">Nombre</label>
    <input type="text" name="name" value="{{ old('name',$student->name) }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Correo</label>
    <input type="email" name="email" value="{{ old('email',$student->email) }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Semestre</label>
    <input type="number" name="semester" min="1" max="12" value="{{ old('semester',$student->semester) }}" class="w-full border rounded px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Carrera</label>
    <select name="career_id" class="w-full border rounded px-3 py-2">
      @foreach ($careers as $c)
        <option value="{{ $c->id }}" @selected(old('career_id',$student->career_id)==$c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="flex gap-2">
    <a href="{{ route('students.index') }}" class="px-3 py-2 rounded border">Cancelar</a>
    <button class="px-3 py-2 rounded bg-blue-600 text-white">Actualizar</button>
  </div>
</form>
@endsection
