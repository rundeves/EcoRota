@extends('layouts.app')

@section('title', 'Offline')
@section('page_title', 'Sem ligação')
@section('page_subtitle', 'O sistema está offline no momento')

@section('content')
    <div class="app-card p-4 text-center">
        <i class='bx bx-wifi-off' style="font-size:48px;"></i>
        <h5 class="mt-2">Sem Internet</h5>
        <p class="text-secondary mb-0">
            Verifica a tua ligação e tenta novamente.
        </p>
    </div>
@endsection
