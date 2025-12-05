<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class ColorShapeGameController extends Controller
{
    protected function generateQuestionColors($level)
    {
        $colors = [
            'rouge' => ['fr'=>'rouge','img'=>'rouge.png','audio'=>'rouge.mp3'],
            'bleu' => ['fr'=>'bleu','img'=>'bleu.png','audio'=>'bleu.mp3'],
            'jaune'=> ['fr'=>'jaune','img'=>'jaune.png','audio'=>'jaune.mp3'],
            'vert'=> ['fr'=>'vert','img'=>'vert.png','audio'=>'vert.mp3'],
            'orange'=> ['fr'=>'orange','img'=>'orange.png','audio'=>'orange.mp3'],
            'violet'=> ['fr'=>'violet','img'=>'violet.png','audio'=>'violet.mp3'],
            'noir'=> ['fr'=>'noir','img'=>'noir.png','audio'=>'noir.mp3'],
            'blanc'=> ['fr'=>'blanc','img'=>'blanc.png','audio'=>'blanc.mp3'],
            'gris'=> ['fr'=>'gris','img'=>'gris.png','audio'=>'gris.mp3'],
            'marron'=> ['fr'=>'marron','img'=>'marron.png','audio'=>'marron.mp3'],
            'rose'=> ['fr'=>'rose','img'=>'rose.png','audio'=>'rose.mp3'],
            'cyan'=> ['fr'=>'cyan','img'=>'cyan.png','audio'=>'cyan.mp3'],
        ];

        $keys = array_keys($colors);
        $correct = $keys[array_rand($keys)];

        $options = [$correct];
        while(count($options) < 4){
            $r = $keys[array_rand($keys)];
            if(!in_array($r, $options)) $options[] = $r;
        }
        shuffle($options);

        if($level == 'سهل'){
            return [
                'type'=>'easy',
                'question'=>"اختر اللون الصحيح:",
                'img'=>$colors[$correct]['img'],
                'audio'=>$colors[$correct]['audio'],
                'correct'=>$correct,
                'options'=>$options
            ];
        }

        if($level == 'متوسط'){
            return [
                'type'=>'medium',
                'question'=>"استمع للصوت واختر اللون:",
                'img'=>null,
                'audio'=>$colors[$correct]['audio'],
                'correct'=>$correct,
                'options'=>$options
            ];
        }

        return [
            'type'=>'hard',
            'question'=>"اكتب اسم اللون:",
            'img'=>$colors[$correct]['img'],
            'audio'=>$colors[$correct]['audio'],
            'correct'=>$correct,
            'options'=>[]
        ];
    }

    public function play($childId, $level='سهل')
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'colors','level'=>$level],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $q = $this->generateQuestionColors($level);

        return view('colorshapes.play', compact('child','game','level'))
                ->with('questionData',$q);
    }

    public function check(Request $request)
    {
        $child = Child::findOrFail($request->child_id);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'colors','level'=>$request->level],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $isCorrect = $request->answer === $request->correct;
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

        $levels=['سهل','متوسط','جيد'];
        $next_level=null;

        if($game->score >= 10){
            $i = array_search($game->level, $levels);
            if($i !== false && $i < count($levels)-1){
                $next_level = $levels[$i+1];
                Game::updateOrCreate(
                    ['child_id'=>$child->id,'game_type'=>'colors','level'=>$next_level],
                    ['score'=>0,'question_index'=>0,'answers'=>[]]
                );
            }
        }

        $q = $this->generateQuestionColors($next_level ?? $game->level);

        return response()->json([
            'status'=>$isCorrect?'correct':'wrong',
            'score'=>$game->score,
            'next_level'=>$next_level,
            'next_question'=>$q
        ]);
    }
    // إعادة اللعبة للمستوى الأول ومسح كل البيانات
public function resetGame($childId)
{
    $child = Child::findOrFail($childId);

    // حذف جميع سجلات اللعبة الخاصة بالألوان لهذا الطفل
    Game::where('child_id', $child->id)
        ->where('game_type', 'colors')
        ->delete();

    // إنشاء سجل جديد للمستوى الأول (سهل)
    $game = Game::create([
        'child_id' => $child->id,
        'game_type' => 'colors',
        'level' => 'سهل',
        'score' => 0,
        'question_index' => 0,
        'answers' => []
    ]);

    // توجيه الطفل مباشرة للصفحة مع رسالة نجاح
    return redirect()->route('colors.play', ['childId' => $child->id, 'level' => 'سهل'])
                     ->with('message', 'تم إعادة ضبط اللعبة إلى المستوى الأول!');
}

}
