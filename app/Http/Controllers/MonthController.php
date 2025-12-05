<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Game;
use Illuminate\Http\Request;

class MonthController extends Controller
{
    public function start($childId, $level = "سهل")
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            [
                'child_id' => $child->id,
                'game_type' => 'months',
                'level' => $level
            ],
            [
                'score' => 0,
                'question_index' => 0,
                'answers' => []
            ]
        );

        $q = $this->generateMonthQuestion($level);

        return view('games.months.play', compact('child','game','level'))
               ->with('questionData', $q);
    }

    public function check(Request $r)
    {
        $correct = $r->correct;
        $answer  = $r->answer;
        $child_id = $r->child_id;
        $level = $r->level;

        $game = Game::where("child_id", $child_id)
                    ->where("game_type", "months")
                    ->where("level", $level)
                    ->first();

        if (!$game)
            return ["status"=>"error","message"=>"Game not found"];

        if ($answer == $correct) {
            $game->score++;
            $game->save();

            $next = null;

            if ($game->score >= 12) {
                if ($level=="سهل") $next="متوسط";
                else if ($level=="متوسط") $next="جيد";
                else $next="جيد";
            }

            return ["status"=>"correct", "next_level"=>$next];
        }

        return ["status"=>"wrong"];
    }

    public function generateMonthQuestion($level)
    {
        $months = [
            ["ar"=>"يناير","fr"=>"Janvier"],
            ["ar"=>"فبراير","fr"=>"Février"],
            ["ar"=>"مارس","fr"=>"Mars"],
            ["ar"=>"أبريل","fr"=>"Avril"],
            ["ar"=>"مايو","fr"=>"Mai"],
            ["ar"=>"يونيو","fr"=>"Juin"],
            ["ar"=>"يوليو","fr"=>"Juillet"],
            ["ar"=>"أغسطس","fr"=>"Août"],
            ["ar"=>"سبتمبر","fr"=>"Septembre"],
            ["ar"=>"أكتوبر","fr"=>"Octobre"],
            ["ar"=>"نوفمبر","fr"=>"Novembre"],
            ["ar"=>"ديسمبر","fr"=>"Décembre"],
        ];

        $q = $months[array_rand($months)];

        if ($level == "سهل" || $level=="متوسط") {
            $options = [$q['ar']];
            while(count($options)<4){
                $rand = $months[array_rand($months)]['ar'];
                if(!in_array($rand,$options)) $options[]=$rand;
            }
            shuffle($options);

            return [
                "question" => "استمع واختر الشهر الصحيح بالعربية:",
                "tts" => $q['fr'],
                "correct" => $q['ar'],
                "options" => $options
            ];
        }

        // مستوى جيد: كتابة الإجابة بالفرنسية
        return [
            "question" => "اكتب الترجمة الفرنسية لهذا الشهر: '{$q['ar']}'",
            "tts" => null,
            "correct" => $q['fr'],
            "options" => []
        ];
    }

    public function reset($childId)
    {
        $child = Child::findOrFail($childId);

        Game::where('child_id', $child->id)
            ->where('game_type','months')
            ->delete();

        Game::create([
            'child_id' => $child->id,
            'game_type' => 'months',
            'level' => 'سهل',
            'score' => 0,
            'question_index' => 0,
            'answers' => []
        ]);

        return redirect()->route('months.start', ['child'=>$child->id])
               ->with('message','تم البدء من جديد!');
    }
}
