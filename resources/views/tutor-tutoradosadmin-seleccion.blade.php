@extends('components.layouts.layout')

@section('title', 'Inicio')

@section('content')
    @foreach ($Tutor as $tutor)
        <livewire:tarjeta-tutorado :responsable=" $tutor->nombres . ' ' . $tutor->apellidoPaterno . ' ' . $tutor->apellidoMaterno " :carrera="$tutor->especialidad" :estado="$tutor->estado" :grupo="$tutor->grupo->letra ?? 'N/A'" />
    @endforeach


@endsection