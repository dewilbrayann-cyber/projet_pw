<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultat</title>
    <link rel="stylesheet" href="/result.css">
</head>
<body>
    <h1>Resultat du Quiz</h1>
    <p>vous avez obtenu : <strong> {{$score}} </strong>bonne(s) r&eacute;ponse</p>
    @if($quiz)
    <p>Quiz : {{$quiz->titre}}</p>
    @endif
</body>
</html>