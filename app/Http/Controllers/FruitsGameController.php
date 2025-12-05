<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class FruitsGameController extends Controller
{
    protected function generateFruitQuestion($level = 'سهل')
    {
        $fruits = [
            ['name' => 'pomme', 'img' => 'apple.png', 'audio' => 'apple.mp3'],
            ['name' => 'banane', 'img' => 'banana.png', 'audio' => 'banana.mp3'],
            ['name' => 'orange', 'img' => 'orange.png', 'audio' => 'orange.mp3'],
            ['name' => 'raisin', 'img' => 'grapes.png', 'audio' => 'grapes.mp3'],
            ['name' => 'pastèque', 'img' => 'watermelon.png', 'audio' => 'watermelon.mp3'],
            ['name' => 'fraise', 'img' => 'strawberry.png', 'audio' => 'strawberry.mp3'],
            ['name' => 'poire', 'img' => 'pear.png', 'audio' => 'pear.mp3'],
            ['name' => 'citron', 'img' => 'lemon.png', 'audio' => 'lemon.mp3'],
            ['name' => 'nangue', 'img' => 'mango.png', 'audio' => 'mango.mp3'],
            ['name' => 'ananas', 'img' => 'pineapple.png', 'audio' => 'pineapple.mp3'],
            ['name' => 'cerise', 'img' => 'cherry.png', 'audio' => 'cherry.mp3'],
            ['name' => 'kiwi', 'img' => 'kiwi.png', 'audio' => 'kiwi.mp3'],
            ['name' => 'pêche', 'img' => 'peach.png', 'audio' => 'peach.mp3'],
            ['name' => 'prune', 'img' => 'plum.png', 'audio' => 'plum.mp3'],
            ['name' => 'framboise', 'img' => 'raspberry.png', 'audio' => 'raspberry.mp3'],
        ];

        $correct = $fruits[array_rand($fruits)];

        $options = [];

        if ($level !== 'جيد') {
            $options = [$correct];

            while (count($options) < 4) {
                $fake = $fruits[array_rand($fruits)];

                if (!in_array($fake['name'], array_column($options, 'name'))) {
                    $options[] = $fake;
                }
            }
            shuffle($options);
        }

        return [
            'question' => $level === 'جيد' ? "اكتب اسم الفاكهة:" : "اختر الفاكهة الصحيحة:",
            'correct'  => $correct['name'],
            'img'      => asset("assets/fruits/" . $correct['img']),
            'audio'    => asset("assets/audio/fruits/" . $correct['audio']),
            'options'  => array_column($options, 'name')
        ];
    }

    public function play($childId, $level = null)
    {
        $child = Child::findOrFail($childId);

        $lastGame = Game::where('child_id', $child->id)
                        ->where('game_type', 'fruits')
                        ->latest('updated_at')
                        ->first();

        $level = $level ?? ($lastGame->level ?? 'سهل');

        $game = Game::firstOrCreate(
            ['child_id' => $child->id, 'game_type' => 'fruits', 'level' => $level],
            ['score' => 0, 'question_index' => 0, 'answers' => []]
        );

        $q = $this->generateFruitQuestion($level);

        return view('games.fruits.play', compact('child', 'game', 'level'))
                ->with('questionData', $q);
    }

    public function check(Request $request)
    {
        $child = Child::findOrFail($request->child_id);

        $game = Game::where('child_id', $child->id)
                    ->where('game_type', 'fruits')
                    ->where('level', $request->level)
                    ->first();

        $correct = $request->answer == $request->correct;

        if ($correct) $game->score++;
        $game->question_index++;

        $answers = $game->answers ?? [];
        $answers[] = [
            'qi' => $game->question_index,
            'answer' => $request->answer,
            'correct' => $request->correct,
            'is_correct' => $correct,
            'time' => now()
        ];

        $game->answers = $answers;
        $game->save();

        $levels = ['سهل', 'متوسط', 'جيد'];
        $nextLevel = null;

        if ($game->score >= 10) {
            $i = array_search($game->level, $levels);
            if ($i !== false && $i < count($levels) - 1) {
                $nextLevel = $levels[$i + 1];

                Game::firstOrCreate(
                    ['child_id' => $child->id, 'game_type' => 'fruits', 'level' => $nextLevel],
                    ['score' => 0, 'question_index' => 0, 'answers' => []]
                );
            }
        }

        $questionLevel = $nextLevel ?? $game->level;

        return response()->json([
            'status'        => $correct ? 'correct' : 'wrong',
            'score'         => $game->score,
            'next_level'    => $nextLevel,
            'next_question' => $this->generateFruitQuestion($questionLevel)
        ]);
    }
    // إعادة اللعبة للمستوى الأول ومسح كل البيانات
public function resetGame($childId)
{
    $child = Child::findOrFail($childId);

    // حذف جميع سجلات لعبة الفواكه لهذا الطفل
    Game::where('child_id', $child->id)
        ->where('game_type', 'fruits')
        ->delete();

    // إنشاء سجل جديد للمستوى الأول (سهل)
    $game = Game::create([
        'child_id' => $child->id,
        'game_type' => 'fruits',
        'level' => 'سهل',
        'score' => 0,
        'question_index' => 0,
        'answers' => []
    ]);

    // توجيه الطفل مباشرة للصفحة مع رسالة نجاح
    return redirect()->route('fruits.play', ['childId' => $child->id, 'level' => 'سهل'])
                     ->with('message', 'تم إعادة ضبط لعبة الفواكه إلى المستوى الأول!');
}

}
