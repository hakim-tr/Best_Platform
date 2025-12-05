<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Game;
use Illuminate\Http\Request;

class WeekController extends Controller
{
    public function start($childId, $level = "سهل")
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            [
                'child_id' => $child->id,
                'game_type' => 'week',
                'level' => $level
            ],
            [
                'score' => 0,
                'question_index' => 0,
                'answers' => []
            ]
        );

        $q = $this->generateWeekQuestion($level);

        return view('games.week.play', compact('child', 'game', 'level'))
                ->with("questionData", $q);
    }

    public function check(Request $r)
    {
        $game = Game::where('child_id', $r->child_id)
                    ->where('game_type', 'week')
                    ->where('level', $r->level)
                    ->first();

        if(!$game) return ["status"=>"error","message"=>"Game not found"];

        if($r->answer == $r->correct){
            $game->score++;
            $game->save();

            $next = null;
            if($game->score >= 7){
                $next = $r->level == "سهل" ? "متوسط" : ($r->level=="متوسط" ? "جيد" : "جيد");
            }

            return ["status"=>"correct","next_level"=>$next];
        }

        return ["status"=>"wrong"];
    }

    public function generateWeekQuestion($level)
    {
        $days = [
            ["ar"=>"الاثنين","fr"=>"Lundi"],
            ["ar"=>"الثلاثاء","fr"=>"Mardi"],
            ["ar"=>"الأربعاء","fr"=>"Mercredi"],
            ["ar"=>"الخميس","fr"=>"Jeudi"],
            ["ar"=>"الجمعة","fr"=>"Vendredi"],
            ["ar"=>"السبت","fr"=>"Samedi"],
            ["ar"=>"الأحد","fr"=>"Dimanche"],
        ];

        $q = $days[array_rand($days)];

        if($level=="سهل"){
            $options = [$q['ar'], "الأحد","الخميس","الجمعة"];
            shuffle($options);
            return [
                "question" => "كيف تقول '{$q['fr']}' بالعربية؟",
                "tts" => $q['fr'],
                "correct" => $q['ar'],
                "options" => $options
            ];
        }
        if($level=="متوسط"){
            $options = [$q['ar'], "الاثنين","السبت","الأحد"];
            shuffle($options);
            return [
                "question" => "استمع واختر الترجمة الصحيحة:",
                "tts" => $q['fr'],
                "correct" => $q['ar'],
                "options" => $options
            ];
        }

        // جيد
        return [
            "question" => "اكتب الترجمة الفرنسية لهذه الكلمة: '{$q['ar']}'",
            "tts" => null,
            "correct" => $q['fr'],
            "options" => []
        ];
    }

    public function resetGame($childId)
    {
        $child = Child::findOrFail($childId);

        Game::where('child_id', $child->id)
            ->where('game_type','week')
            ->delete();

        Game::create([
            'child_id'=>$child->id,
            'game_type'=>'week',
            'level'=>'سهل',
            'score'=>0,
            'question_index'=>0,
            'answers'=>[]
        ]);

        return redirect()->route('week.start',['childId'=>$child->id,'level'=>'سهل'])
                         ->with("message","تم البدء من جديد!");
    }
}
