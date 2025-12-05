<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class NumberGameController extends Controller
{
    protected function generateQuestionNumbers($level)
    {
        $numbers = [
            '0' => ['word'=>'zéro','img'=>'0.png','audio'=>'0.mp3'],
            '1' => ['word'=>'un','img'=>'1.png','audio'=>'1.mp3'],
            '2' => ['word'=>'deux','img'=>'2.png','audio'=>'2.mp3'],
            '3' => ['word'=>'trois','img'=>'3.png','audio'=>'3.mp3'],
            '4' => ['word'=>'quatre','img'=>'4.png','audio'=>'4.mp3'],
            '5' => ['word'=>'cinq','img'=>'5.png','audio'=>'5.mp3'],
            '6' => ['word'=>'six','img'=>'6.png','audio'=>'6.mp3'],
            '7' => ['word'=>'sept','img'=>'7.png','audio'=>'7.mp3'],
            '8' => ['word'=>'huit','img'=>'8.png','audio'=>'8.mp3'],
            '9' => ['word'=>'neuf','img'=>'9.png','audio'=>'9.mp3'],
            '10'=> ['word'=>'dix','img'=>'10.png','audio'=>'10.mp3']
        ];

        $keys = array_keys($numbers);
        $correct = $keys[array_rand($keys)];

        // Generate options
        $options = [$correct];
        while(count($options)<4){
            $r = $keys[array_rand($keys)];
            if(!in_array($r,$options)) $options[] = $r;
        }
        shuffle($options);

        // Easy
        if($level == 'سهل'){
            return [
                'type'=>'easy',
                'question'=>"اختر الرقم الصحيح:",
                'img'=>$numbers[$correct]['img'],
                'audio'=>$numbers[$correct]['audio'],
                'correct'=>$correct,
                'options'=>$options
            ];
        }

        // Medium
        if($level == 'متوسط'){
            return [
                'type'=>'medium',
                'question'=>"استمع للصوت واختر العدد:",
                'img'=>null,
                'audio'=>$numbers[$correct]['audio'],
                'correct'=>$correct,
                'options'=>$options
            ];
        }

        // Hard
        return [
            'type'=>'hard',
            'question'=>"اكتب الرقم الصحيح:",
            'img'=>$numbers[$correct]['img'],
            'audio'=>$numbers[$correct]['audio'],
            'correct'=>$correct,
            'options'=>[]
        ];
    }


    public function play($childId, $level='سهل')
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'numbers','level'=>$level],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $q = $this->generateQuestionNumbers($level);

        return view('games.numbers.play', compact('child','game','level'))
                ->with('questionData',$q);
    }


    public function check(Request $request)
    {
        $child = Child::findOrFail($request->child_id);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'numbers','level'=>$request->level],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $isCorrect = ($request->answer == $request->correct);

        $game->question_index++;
        if($isCorrect) $game->score++;

        $answers = $game->answers ?? [];
        $answers[] = [
            'qi'=>$game->question_index,
            'answer'=>$request->answer,
            'correct'=>$request->correct,
            'is_correct'=>$isCorrect,
            'time'=>now()
        ];

        $game->answers = $answers;
        $game->save();

        // Level upgrade
        $levels = ['سهل','متوسط','صعب'];
        $next_level = null;

        if($game->score >= 10){
            $i = array_search($game->level, $levels);
            if($i !== false && $i < count($levels)-1){
                $next_level = $levels[$i+1];

                Game::updateOrCreate(
                    ['child_id'=>$child->id,'game_type'=>'numbers','level'=>$next_level],
                    ['score'=>0,'question_index'=>0,'answers'=>[]]
                );
            }
        }

        $q = $this->generateQuestionNumbers($next_level ?? $game->level);

        return response()->json([
            'status'=>$isCorrect?'correct':'wrong',
            'score'=>$game->score,
            'next_level'=>$next_level,
            'next_question'=>$q
        ]);
    }
}
