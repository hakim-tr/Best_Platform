<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class AlphabetGameController extends Controller
{
    protected function generateQuestionAlphabet($level)
    {
        $letters = [
            'A'=>['word'=>'Avion','img'=>'a.png','audio'=>'a.mp3'],
            'B'=>['word'=>'Bateau','img'=>'b.png','audio'=>'b.mp3'],
            'C'=>['word'=>'Chat','img'=>'c.png','audio'=>'c.mp3'],
            'D'=>['word'=>'Dauphin','img'=>'d.png','audio'=>'d.mp3'],
            'E'=>['word'=>'Éléphant','img'=>'e.png','audio'=>'e.mp3'],
            'F'=>['word'=>'Fleur','img'=>'f.png','audio'=>'f.mp3'],
            'G'=>['word'=>'Guitare','img'=>'g.png','audio'=>'g.mp3'],
            'H'=>['word'=>'Hibou','img'=>'h.png','audio'=>'h.mp3'],
            'I'=>['word'=>'Igloo','img'=>'i.png','audio'=>'i.mp3'],
            'J'=>['word'=>'Jardin','img'=>'j.png','audio'=>'j.mp3'],
            'K'=>['word'=>'Koala','img'=>'k.png','audio'=>'k.mp3'],
            'L'=>['word'=>'Lion','img'=>'l.png','audio'=>'l.mp3'],
            'M'=>['word'=>'Maison','img'=>'m.png','audio'=>'m.mp3'],
            'N'=>['word'=>'Nuage','img'=>'n.png','audio'=>'n.mp3'],
            'O'=>['word'=>'Oiseau','img'=>'o.png','audio'=>'o.mp3'],
            'P'=>['word'=>'Papillon','img'=>'p.png','audio'=>'p.mp3'],
            'Q'=>['word'=>'Quille','img'=>'q.png','audio'=>'q.mp3'],
            'R'=>['word'=>'Renard','img'=>'r.png','audio'=>'r.mp3'],
            'S'=>['word'=>'Soleil','img'=>'s.png','audio'=>'s.mp3'],
            'T'=>['word'=>'Tigre','img'=>'t.png','audio'=>'t.mp3'],
            'U'=>['word'=>'Uniforme','img'=>'u.png','audio'=>'u.mp3'],
            'V'=>['word'=>'Vélo','img'=>'v.png','audio'=>'v.mp3'],
            'W'=>['word'=>'Wagon','img'=>'w.png','audio'=>'w.mp3'],
            'X'=>['word'=>'Xylophone','img'=>'x.png','audio'=>'x.mp3'],
            'Y'=>['word'=>'Yaourt','img'=>'y.png','audio'=>'y.mp3'],
            'Z'=>['word'=>'Zèbre','img'=>'z.png','audio'=>'z.mp3'],
        ];

        $keys = array_keys($letters);
        $correct = $keys[array_rand($keys)];

        $options = [$correct];
        while(count($options)<4){
            $rand = $keys[array_rand($keys)];
            if(!in_array($rand,$options)) $options[]=$rand;
        }
        shuffle($options);

        // سهل: صورة + صوت + خيارات
        if($level=='سهل'){
            return [
                'type'=>'easy',
                'question'=>"اختار الحرف الصحيح:",
                'img'=>$letters[$correct]['img'],
                'audio'=>$letters[$correct]['audio'],
                'correct'=>$correct,
                'options'=>$options
            ];
        }

        // متوسط: صوت + خيارات
        if($level=='متوسط'){
            return [
                'type'=>'medium',
                'question'=>"استمع للصوت واختر الحرف الصحيح:",
                'img'=>null,
                'audio'=>$letters[$correct]['audio'],
                'correct'=>$correct,
                'options'=>$options
            ];
        }

        // صعب: صورة + صوت + كتابة
        return [
            'type'=>'hard',
            'question'=>"اكتب الحرف الصحيح:",
            'img'=>$letters[$correct]['img'],
            'audio'=>$letters[$correct]['audio'],
            'correct'=>$correct,
            'options'=>[]
        ];
    }

    public function play($childId, $level='سهل')
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'alphabet','level'=>$level],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $questionData = $this->generateQuestionAlphabet($level);

        return view('alphabet.play', compact('child','game','level'))
               ->with('questionData',$questionData);
    }

    public function check(Request $request)
    {
        $child = Child::findOrFail($request->child_id);
        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'alphabet','level'=>$request->level],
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

        // ترقي المستوى بعد 10 نقاط
        $levels=['سهل','متوسط','جيد'];
        $next_level=null;
        if($game->score>=10){
            $idx = array_search($game->level,$levels);
            if($idx!==false && $idx<count($levels)-1){
                $next_level=$levels[$idx+1];
                Game::updateOrCreate(
                    ['child_id'=>$child->id,'level'=>$next_level,'game_type'=>'alphabet'],
                    ['score'=>0,'question_index'=>0,'answers'=>[]]
                );
            }
        }

        $q = $this->generateQuestionAlphabet($next_level ?? $game->level);

        return response()->json([
            'status'=>$isCorrect?'correct':'wrong',
            'score'=>$game->score,
            'next_level'=>$next_level,
            'next_question'=>$q
        ]);
    }
    public function resetGame($childId)
{
    $child = Child::findOrFail($childId);

    // حذف كل سجلات لعبة الأبجدية لهذا الطفل
    Game::where('child_id', $child->id)
        ->where('game_type', 'alphabet')
        ->delete();

    // إنشاء سجل جديد للمستوى الأول (سهل)
    $game = Game::create([
        'child_id' => $child->id,
        'game_type' => 'alphabet',
        'level' => 'سهل',
        'score' => 0,
        'question_index' => 0,
        'answers' => []
    ]);

    // إعادة التوجيه مباشرة للصفحة مع سؤال جديد
    return redirect()->route('alphabet.play', ['childId' => $child->id, 'level' => 'سهل'])
                     ->with('message', 'تم إعادة ضبط لعبة الأبجدية إلى المستوى الأول!');
}

}
