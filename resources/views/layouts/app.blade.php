@extends('laravel-comet-theme::master')

@section('title')
    @hasSection('page-title') @yield('page-title') - @endif {{ config('app.name') }}
@endsection

@section('styles')
    @parent
    <link rel="stylesheet" href="{{ asset('css/cis.css') }}">
@endsection

@section('header')
    <header class="cis-header cis-logos">
        <a href="{{ url('/') }}" class="cis-logo-fflch" title="Página inicial">
            <img src="{{ asset('img/logo_fflch.png') }}" alt="FFLCH - Faculdade de Filosofia, Letras e Ciências Humanas">
        </a>
        <a href="{{ url('/') }}" class="cis-nomes">
            <span class="cis-unidade">Faculdade de Filosofia, Letras e Ciências Humanas</span>
            <span class="cis-sistema">cis FFLCH</span>
        </a>
        <a href="https://www.usp.br" class="cis-logo-usp" target="_blank" rel="noopener" title="Universidade de São Paulo">
            <img src="{{ asset('img/usp.png') }}" alt="Logo da Universidade de São Paulo">
        </a>
    </header>
@endsection

@section('right-top-menu')
    <div class="col-auto cis-header">
        @auth
            <i class="fas fa-user"></i> {{ auth()->user()->name }} |
            <form method="POST" action="{{ url('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link p-0 font-weight-bold align-baseline">Sair</button>
            </form>
        @else
            Não autenticado |
            <a href="{{ url('login') }}" class="font-weight-bold"><i class="fas fa-sign-in-alt"></i> Entrar</a>
        @endauth
    </div>
@endsection

@section('menu-itens')
    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}"><i class="fas fa-home"></i> Início</a></li>
@endsection

@section('footer')
    <a href="http://sti.fflch.usp.br/">&copy; {{ date('Y') }} FFLCH STI</a>
@endsection
