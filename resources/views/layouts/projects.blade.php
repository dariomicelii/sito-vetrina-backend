<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <svg
  width="150"
  height="40"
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

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="/">Home</a>
                    <a class="nav-link" href="/projects">Progetti</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h1>
            @yield('title')
        </h1>
    </div>
    @yield('content')
</body>
</html>