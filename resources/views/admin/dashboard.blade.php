@extends('layouts.admin-layout')

@section('title', 'Dashboard - Administración')
@section('page-title', 'Dashboard Administrativo')

@section('content')
<div class="page-header">
    <h1>Bienvenido al Sistema Administrativo</h1>
    <p>Colegio San Simón de Ayacucho - Gestión Académica</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total de Profesores</h3>
        <div class="number">{{ $totalProfesores }}</div>
    </div>
    <div class="stat-card">
        <h3>Total de Estudiantes</h3>
        <div class="number">{{ $totalEstudiantes }}</div>
    </div>
    <div class="stat-card">
        <h3>Total de Tutores</h3>
        <div class="number">{{ $totalTutores }}</div>
    </div>
    <div class="stat-card">
        <h3>Total de Usuarios</h3>
        <div class="number">{{ $totalUsuarios }}</div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2>Acciones Rápidas</h2>
    </div>
    <div style="padding: 20px;">
        <p style="margin-bottom: 15px; color: #7f8c8d;">Selecciona una opción para gestionar el sistema:</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <a href="{{ route('admin.profesores') }}" class="btn-primary" style="text-align: center; padding: 15px;">Gestionar Profesores</a>
            <a href="{{ route('admin.estudiantes') }}" class="btn-primary" style="text-align: center; padding: 15px;">Gestionar Estudiantes</a>
            <a href="{{ route('admin.tutores') }}" class="btn-primary" style="text-align: center; padding: 15px;">Gestionar Tutores</a>
        </div>
    </div>
</div>
@endsection
