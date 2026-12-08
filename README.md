# CIS

Sistema Laravel da FFLCH/USP usando o tema [fflch/laravel-comet-theme](https://github.com/fflch/laravel-comet-theme) e login via [senhaunica-socialite](https://github.com/uspdev/senhaunica-socialite).

## Desenvolvimento com Docker

No `/etc/hosts` do seu computador, adicione (necessário para o senhaunica-faker):

    127.0.0.1 auth.local

Depois:

    cp .env.example .env
    docker compose up -d --build
    docker compose exec cis composer install
    docker compose exec cis php artisan key:generate
    docker compose exec cis php artisan migrate

Serviços:

| Serviço          | URL                     |
|------------------|-------------------------|
| Aplicação        | http://localhost:8000   |
| phpMyAdmin       | http://localhost:8081   |
| Mailpit          | http://localhost:8025   |
| Selenium (VNC)   | http://localhost:7900   |
| Senhaunica-faker | http://auth.local:3141  |

Testes de navegador (Dusk):

    docker compose exec cis php artisan dusk

## Layout

As views estendem `layouts.app`, que estende `laravel-comet-theme::master`:

```blade
@extends('layouts.app')

@section('content')
    ...
@endsection
```
