<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kependudukan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand" href="#">Kependudukan</a>

        <div class="d-flex align-items-center ms-auto">

            <ul class="navbar-nav me-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('agama.index') }}">Agama</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kependudukan.index') }}">Kependudukan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pekerjaan.index') }}">Pekerjaan</a>
                </li>
            </ul>

            <span class="text-white me-3">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>

        </div>

    </div>
</nav>

<div class="content">
    <div class="container mt-4">
        <h2 class="mb-4 text-center">Sistem Manajemen Data Kependudukan</h2>