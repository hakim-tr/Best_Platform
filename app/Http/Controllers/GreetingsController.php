<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Game;
use Illuminate\Http\Request;

class GreetingsController extends Controller
{
    /**
     * Start the greetings game for a child
     */
   public function start($childId, $level = "سهل")
    {
        // جلب بيانات الطفل
        $child = Child::findOrFail($childId);

        // جلب أو إنشاء اللعبة إذا لم تكن موجودة
        $game = Game::firstOrCreate(
            [
                'child_id' => $child->id,
                'game_type' => 'greetings',
                'level' => $level
            ],
            [
                'score' => 0,
                'question_index' => 0,
                'answers' => []
            ]
        );

        // توليد سؤال عشوائي حسب المستوى
        $q = $this->generateGreetingsQuestion($level);

        // عرض الـ view مع كل البيانات
        return view('games.greetings.play', compact('child', 'game', 'level'))
                ->with("questionData", $q);
    }

    /**
     * Check the answer submitted by the child
     */
    public function check(Request $r)
    {
        $correct = $r->correct;
        $answer = $r->answer;
        $child_id = $r->child_id;
        $level = $r->level;

        $game = Game::where("child_id", $child_id)
                    ->where("game_type", "greetings")
                    ->where("level", $level)
                    ->first();

        if (!$game) {
            return ['status' => "error", "message" => "Game not found"];
        }

        if ($answer == $correct) {
            $game->score++;
            $game->save();

            $next = null;
            if ($game->score >= 10) {
                if ($level == "سهل") $next = "متوسط";
                else if ($level == "متوسط") $next = "جيد";
                else $next = "جيد";
            }

            return ['status' => "correct", "next_level" => $next];
        }

        return ['status' => "wrong"];
    }

    /**
     * Generate a random greetings question based on level
     */
   public function generateGreetingsQuestion($level)
{
    $questions = [
        ["ar" => "مرحبا", "fr" => "Bonjour"],
        ["ar" => "مساء الخير", "fr" => "Bonsoir"],
        ["ar" => "إلى اللقاء", "fr" => "Au revoir"],
        ["ar" => "كيف حالك؟", "fr" => "Comment ça va ?"],
        ["ar" => "تشرفت بمعرفتك", "fr" => "Enchanté(e) !"],
        ["ar" => "ما اسمك؟", "fr" => "Comment tu t'appelles ?"],
        ["ar" => "نهارك سعيد", "fr" => "Bonne journée !"],
        ["ar" => "أراك لاحقا", "fr" => "À bientôt !"],
        ["ar" => "ليس بخير", "fr" => "Ça va mal ?"],
        ["ar" => "مرحبا بالجميع", "fr" => "Bonjour tout le monde"],
    ];

    $q = $questions[array_rand($questions)];

    if ($level == "سهل") {
        return [
            "question" => "كيف تقول '{$q['fr']}'؟",
            "tts" => $q['fr'],
            "correct" => $q['ar'],
            "options" => [$q['ar'], "وداعا", "نعم", "شكرا"]
        ];
    } elseif ($level == "متوسط") {
        return [
            "question" => "استمع للصوت واختر التحية الصحيحة:",
            "tts" => $q['fr'],
            "correct" => $q['ar'],
            "options" => [$q['ar'], "وداعا", "نعم", "شكرا"]
        ];
    } else { // جيد
        return [
            "question" => "اكتب الترجمة الفرنسية لهذه الكلمة: '{$q['ar']}'",
            "tts" => null,
            "correct" => $q['fr'],
            "options" => [] // لا خيارات، كتابة فقط
        ];
    }
}

    public function resetGame($childId)
{
    $child = Child::findOrFail($childId);

    // حذف جميع سجلات لعبة التحيات لهذا الطفل
    Game::where('child_id', $child->id)
        ->where('game_type', 'greetings')
        ->delete();

    // إنشاء سجل جديد للمستوى الأول (سهل)
    $game = Game::create([
        'child_id' => $child->id,
        'game_type' => 'greetings',
        'level' => 'سهل',
        'score' => 0,
        'question_index' => 0,
        'answers' => []
    ]);

    // توجيه الطفل مباشرة للصفحة مع رسالة نجاح
    return redirect()->route('greetings.start', ['childId' => $child->id, 'level' => 'سهل'])
                     ->with('message', 'تم إعادة ضبط لعبة التحيات إلى المستوى الأول!');
}

}
