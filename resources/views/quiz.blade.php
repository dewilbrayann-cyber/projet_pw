<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="/quiz.css"> 
</head>
<body>
    <form action="{{route('quiz.submit')}}" method="POST">
        @csrf  
        <input type="hidden"name="quiz_id" value="{{$quiz->id}}">
       @if($quiz && $quiz->questions)
        @foreach($quiz->questions as $question)
        <h3>{{$question ->question_text}}</h3>
        @foreach($question->choices as $choice)
        <label for="text">
            <input type="radio"
             name="answers[{{ $question->id }}]"
              value="{{$choice->id}}">
              {{$choice->choice_text}}
        </label>
        @endforeach
        @endforeach
       @endif
        <button type="submit">Valider</button>

    </form>
</body>
</html>