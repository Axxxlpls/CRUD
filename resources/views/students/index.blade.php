@extends('layouts.app')
@section('title','Estudiantes')
@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-bold">Estudiantes</h1>
  <a href="{{ route('students.create') }}" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Nuevo</a>
</div>

<div class="bg-white shadow rounded overflow-hidden">
  <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-4 py-2 text-left text-sm font-semibold">Nombre</th>
        <th class="px-4 py-2 text-left text-sm font-semibold">Correo</th>
        <th class="px-4 py-2 text-left text-sm font-semibold">Semestre</th>
        <th class="px-4 py-2 text-left text-sm font-semibold">Carrera</th>
        <th class="px-4 py-2 text-right text-sm font-semibold">Acciones</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      @forelse ($students as $s)
      <tr>
        <td class="px-4 py-2">{{ $s->name }}</td>
        <td class="px-4 py-2">{{ $s->email }}</td>
        <td class="px-4 py-2">{{ $s->semester }}</td>
        <td class="px-4 py-2">{{ $s->career?->name }}</td>
        <td class="px-4 py-2 text-right space-x-2">
          <a href="{{ route('students.edit',$s) }}" class="text-blue-600 text-sm">Editar</a>
          <form action="{{ route('students.destroy',$s) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar estudiante?');">
            @csrf @method('DELETE')
            <button class="text-red-600 text-sm">Eliminar</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Sin registros.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $students->links() }}</div>
@endsection
