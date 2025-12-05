<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Game;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    public function start($childId, $level = "سهل")
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            [
                'child_id' => $child->id,
                'game_type' => 'family',
                'level' => $level
            ],
            [
                'score' => 0,
                'question_index' => 0,
                'answers' => []
            ]
        );

        $q = $this->generateFamilyQuestion($level);

        return view('games.family.play', compact('child', 'game', 'level'))
                ->with("questionData", $q);
    }

   public function check(Request $r)
{
    $correct = $r->correct;
    $answer  = $r->answer;
    $child_id = $r->child_id;
    $level = $r->level;

    $game = Game::where("child_id", $child_id)
                ->where("game_type", "family")
                ->where("level", $level)
                ->first();

    if (!$game)
        return ["status"=>"error","message"=>"Game not found"];

    // 🔥 تحويل الحروف لتصبح insensitive للcapital letters
    $user = mb_strtolower(trim($answer), 'UTF-8');
    $correct = mb_strtolower(trim($correct), 'UTF-8');

    if ($user === $correct) {
        $game->score++;
        $game->save();

        $next = null;

        if ($game->score >= 10) {
            if ($level == "سهل") $next = "متوسط";
            else if ($level == "متوسط") $next = "جيد";
            else $next = "جيد";
        }

        return ["status"=>"correct", "next_level"=>$next];
    }

    return ["status"=>"wrong"];
}


    public function generateFamilyQuestion($level)
    {
        $questions = [
            ["ar"=>"أب", "fr"=>"Père"],
            ["ar"=>"أم", "fr"=>"Mère"],
            ["ar"=>"أخ", "fr"=>"Frère"],
            ["ar"=>"أخت", "fr"=>"Soeur"],
            ["ar"=>"جد", "fr"=>"Grand père"],
            ["ar"=>"جدة", "fr"=>"Grand mère"],
            ["ar"=>"ابن", "fr"=>"Fils"],
            ["ar"=>"ابنة", "fr"=>"Fille"],
            ["ar"=>"عائلة", "fr"=>"Famille"],
            ["ar"=>"طفل", "fr"=>"Enfant"],
        ];

        $q = $questions[array_rand($questions)];

        // مستوى سهل
        if ($level == "سهل") {
            $options = [$q['ar'], "عم", "خالة", "زوج"];
            shuffle($options);

            return [
                "question" => "كيف تقول '{$q['fr']}' بالعربية؟",
                "tts" => $q['fr'],
                "correct" => $q['ar'],
                "options" => $options
            ];
        }

        // مستوى متوسط
        if ($level == "متوسط") {
            $options = [$q['ar'], "ابن", "جدة", "أم"];
            shuffle($options);

            return [
                "question" => "استمع واختر الترجمة الصحيحة:",
                "tts" => $q['fr'],
                "correct" => $q['ar'],
                "options" => $options
            ];
        }

        // مستوى جيد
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
            ->where('game_type', 'family')
            ->delete();

        Game::create([
            'child_id' => $child->id,
            'game_type' => 'family',
            'level' => 'سهل',
            'score' => 0,
            'question_index' => 0,
            'answers' => []
        ]);

        return redirect()->route('family.start', [
            'childId' => $child->id,
            'level' => 'سهل'
        ])->with("message", "تم البدء من جديد!");
    }
}
