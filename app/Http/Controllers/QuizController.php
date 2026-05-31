<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Choice;


class QuizController extends Controller
{
    public function show($id){
        $quiz=Quiz::with('questions.choices')->findOrFail($id);
        return view('quiz' , compact('quiz'));
    }
    public function submit(Request $request){
        $answers = $request->answers ?? [];
        $score = 0;
        foreach($answers as $questionId => $choiceId){
        $choice = Choice::find($choiceId);
          if($choice && $choice->is_correct){
            $score++;
           }
        }
        $quiz = Quiz::find($request->quiz_id);
        return view('result' , compact('quiz','score'));
    }
      
}
