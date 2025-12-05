<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class TransportGameController extends Controller
{
    protected function generateTransportQuestion($level)
    {
       $transports = [
    ['name' => 'Voiture',        'img' => 'car.png',        'audio' => 'car.mp3'],
    ['name' => 'Bus',            'img' => 'bus.png',        'audio' => 'bus.mp3'],
    ['name' => 'Vélo',           'img' => 'bike.png',       'audio' => 'bike.mp3'],
    ['name' => 'Avion',          'img' => 'plane.png',      'audio' => 'plane.mp3'],
    ['name' => 'Train',          'img' => 'train.png',      'audio' => 'train.mp3'],

    // Ajouts
    ['name' => 'Moto',           'img' => 'motorcycle.png', 'audio' => 'motorcycle.mp3'],
    ['name' => 'Camion',         'img' => 'truck.png',      'audio' => 'truck.mp3'],
    ['name' => 'Taxi',           'img' => 'taxi.png',       'audio' => 'taxi.mp3'],
    ['name' => 'Bateau',         'img' => 'boat.png',       'audio' => 'boat.mp3'],
    ['name' => 'Hélicoptère',    'img' => 'helicopter.png', 'audio' => 'helicopter.mp3'],
    ['name' => 'Trotinette',     'img' => 'scooter.png',    'audio' => 'scooter.mp3'],
    ['name' => 'Caravane',       'img' => 'caravan.png',    'audio' => 'caravan.mp3'],
    ['name' => 'Brouette',       'img' => 'wheelbarrow.png','audio' => 'wheelbarrow.mp3'],
    ['name' => 'Ambulance',      'img' => 'ambulance.png',  'audio' => 'ambulance.mp3'],
    ['name' => 'Police',         'img' => 'police.png',     'audio' => 'police.mp3'],
   
// ['name' => 'Métro',          'img' => 'metro.png',      'audio' => 'metro.mp3'],
// ['name' => 'Tramway',        'img' => 'tram.png',       'audio' => 'tram.mp3'],
 // ['name' => 'Pompier',        'img' => 'firetruck.png',  'audio' => 'firetruck.mp3'],
];


        $correct = $transports[array_rand($transports)];

        if($level == 'سهل') {
            // صورة + اختيارات
            $options = [$correct];
            while(count($options)<4){
                $fake = $transports[array_rand($transports)];
                if(!in_array($fake,$options)) $options[] = $fake;
            }
            shuffle($options);

            return [
                'mode'=>'easy',
                'question'=>"Choisis le bon moyen de transport :",
                'img'=>asset("assets/transport/".$correct['img']),
                'audio'=>null,
                'correct'=>$correct['name'],
                'options'=>array_column($options,'name')
            ];
        }

        if($level == 'متوسط') {
            // صوت + اختيارات
            $options = [$correct];
            while(count($options)<4){
                $fake = $transports[array_rand($transports)];
                if(!in_array($fake,$options)) $options[] = $fake;
            }
            shuffle($options);

            return [
                'mode'=>'medium',
                'question'=>"Écoute le son et choisis le bon moyen de transport :",
                'img'=>null,
                'audio'=>asset("assets/audio/transport/".$correct['audio']),
                'correct'=>$correct['name'],
                'options'=>array_column($options,'name')
            ];
        }

        // جيد: صورة فقط + كتابة الاسم
        return [
            'mode'=>'hard',
            'question'=>"Écris le nom du moyen de transport :",
            'img'=>asset("assets/transport/".$correct['img']),
            'audio'=>null,
            'correct'=>$correct['name'],
            'options'=>[]
        ];
    }

    public function play($childId, $level='سهل')
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'transport','level'=>$level],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $q = $this->generateTransportQuestion($level);

        return view('games.transport.play', compact('child','game','level'))->with('questionData',$q);
    }

  public function check(Request $request)
{
    $child = Child::findOrFail($request->child_id);

    $game = Game::where('child_id',$child->id)
                ->where('game_type','transport')
                ->where('level',$request->level)
                ->first();

    // ✔️ تصحيح يقبل majuscule/minuscule
    $correct = mb_strtolower(trim($request->answer)) == mb_strtolower(trim($request->correct));

    $game->question_index++;
    if($correct) $game->score++;

    $answers = $game->answers ?? [];
    $answers[] = [
        'qi'=>$game->question_index,
        'answer'=>$request->answer,
        'correct'=>$request->correct,
        'is_correct'=>$correct,
        'time'=>now()
    ];

    $game->answers = $answers;
    $game->save();

    // حساب المستوى التالي
    $next_level = null;
    $levels = ['سهل','متوسط','جيد'];

    if($game->score >= 10){
        $currentIndex = array_search($game->level,$levels);
        if($currentIndex !== false && $currentIndex < count($levels)-1){
            $next_level = $levels[$currentIndex+1];

            Game::updateOrCreate(
                ['child_id'=>$child->id,'level'=>$next_level,'game_type'=>'transport'],
                ['score'=>0,'question_index'=>0,'answers'=>[]]
            );
        }
    }

    $q = $this->generateTransportQuestion($next_level ?? $game->level);

    return response()->json([
        'status'=>$correct ? 'correct' : 'wrong',
        'score'=>$game->score,
        'next_question'=>$q,
        'next_level'=>$next_level
    ]);
}

    // إعادة اللعبة للمستوى الأول ومسح كل البيانات
public function resetGame($childId)
{
    $child = Child::findOrFail($childId);

    // حذف جميع سجلات لعبة المواصلات لهذا الطفل
    Game::where('child_id', $child->id)
        ->where('game_type', 'transport')
        ->delete();

    // إنشاء سجل جديد للمستوى الأول (سهل)
    $game = Game::create([
        'child_id' => $child->id,
        'game_type' => 'transport',
        'level' => 'سهل',
        'score' => 0,
        'question_index' => 0,
        'answers' => []
    ]);

    // توجيه الطفل مباشرة للصفحة مع رسالة نجاح
    return redirect()->route('transport.play', ['childId' => $child->id, 'level' => 'سهل'])
                     ->with('message', 'تم إعادة ضبط لعبة المواصلات إلى المستوى الأول!');
}

}
