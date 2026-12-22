<!-- <x-hiba>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Etudes</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h1>Gestion des Etudes</h1>
    <h2>Liste des Etudiants</h2>

    <div class="students">
        @foreach($students as $name)
            <div class="student">
                <h3>{{ $name['name'] }}</h3>
                <p>Note : {{ $name['note'] }}/20</p>

                @if($name['note'] >= 10)
                    <p class="admis">Admis</p>
                @else
                    <p class="non-admis">Non admis</p>
                @endif
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
</x-hiba> -->
