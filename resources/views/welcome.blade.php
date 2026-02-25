@extends('layouts.app')
@section('content')

<div class="jumbotron p-5 mb-4 bg-light rounded-3">
    <div class="container py-5">
        <div class="logo_laravel">
            <svg
  width="300"
  height="70"
  viewBox="0 0 300 70"
  xmlns="http://www.w3.org/2000/svg"
>
  <rect x="0" y="10" width="6" height="40" fill="#0d6efd" />
  <text
    x="20"
    y="45"
    font-family="Montserrat, Arial, sans-serif"
    font-size="36"
    font-weight="600"
    fill="#212529"
  >
    Dario <tspan font-weight="300">Miceli</tspan>
  </text>
</svg>

        </div>
        <h1 class="display-5 fw-bold">
            Dario Miceli Web Developer<i class="bi bi-box"></i>
        </h1>

        <p class="col-md-8 fs-4">
            Questo spazio racconta ciò che costruisco, progetto dopo progetto.
            È un luogo in cui tecnica e creatività si incontrano, dove ogni lavoro nasce da un’idea e prende forma attraverso codice, ricerca e passione.
            Un percorso in continua evoluzione, aperto a nuove sfide.
        </p>
        <a href="{{ route('projects.index') }}" class="btn btn-primary btn-lg" type="button">Vai ai progetti</a>
    </div>
</div>

<div class="content">
    <div class="container">
        <p>Sito portfolio creato da Dario Miceli con Laravel e Bootstrap</p>
    </div>
</div>
@endsection