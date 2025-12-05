<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class AnimalsGameController extends Controller
{
    // توليد سؤال حسب المستوى
    protected function generateAnimalQuestion($level)
    {
        $animals = [
            ['name' => 'Lion', 'img' => 'lion.png', 'audio' => 'lion.mp3'],
            ['name' => 'Éléphant', 'img' => 'elephant.png', 'audio' => 'elephant.mp3'],
            ['name' => 'Chat', 'img' => 'cat.png', 'audio' => 'cat.mp3'],
            ['name' => 'Chien', 'img' => 'dog.png', 'audio' => 'dog.mp3'],
            ['name' => 'Cheval', 'img' => 'horse.png', 'audio' => 'horse.mp3'],
            ['name' => 'Camel', 'img' => 'camel.png', 'audio' => 'camel.mp3'],
            ['name' => 'Tigre', 'img' => 'tiger.png', 'audio' => 'tiger.mp3'],
            ['name' => 'Singe', 'img' => 'monkey.png', 'audio' => 'monkey.mp3'],
            ['name' => 'Girafe', 'img' => 'giraffe.png', 'audio' => 'giraffe.mp3'],
            ['name' => 'Zèbre', 'img' => 'zebra.png', 'audio' => 'zebra.mp3'],
            ['name' => 'Ours', 'img' => 'bear.png', 'audio' => 'bear.mp3'],
            ['name' => 'Renard', 'img' => 'fox.png', 'audio' => 'fox.mp3'],
            ['name' => 'Loup', 'img' => 'wolf.png', 'audio' => 'wolf.mp3'],
            ['name' => 'Crocodile', 'img' => 'crocodile.png', 'audio' => 'crocodile.mp3'],
            ['name' => 'Panda', 'img' => 'panda.png', 'audio' => 'panda.mp3'],
            ['name' => 'Koala', 'img' => 'koala.png', 'audio' => 'koala.mp3'],
            ['name' => 'Lapin', 'img' => 'rabbit.png', 'audio' => 'rabbit.mp3'],
            ['name' => 'Vache', 'img' => 'cow.png', 'audio' => 'cow.mp3'],
            ['name' => 'Mouton', 'img' => 'sheep.png', 'audio' => 'sheep.mp3'],
            ['name' => 'Chèvre', 'img' => 'goat.png', 'audio' => 'goat.mp3'],
            ['name' => 'Âne', 'img' => 'donkey.png', 'audio' => 'donkey.mp3'],
        ];

        $correct = $animals[array_rand($animals)];

        $options = [$correct];
        while (count($options) < 4) {
            $fake = $animals[array_rand($animals)];
            if (!in_array($fake['name'], array_column($options, 'name'))) $options[] = $fake;
        }
        shuffle($options);

        if ($level == 'سهل') {
            return [
                'mode' => 'easy',
                'question' => "اختار الحيوان الصحيح:",
                'img' => $correct['img'],
                'audio' => $correct['audio'],
                'correct' => $correct['name'],
                'options' => array_column($options, 'name')
            ];
        }

        if ($level == 'متوسط') {
            return [
                'mode' => 'medium',
                'question' => "استمع للصوت واختر الحيوان الصحيح:",
                'img' => null,
                'audio' => $correct['audio'],
                'correct' => $correct['name'],
                'options' => array_column($options, 'name')
            ];
        }

        // hard: صورة + كتابة الاسم + صوت
        return [
            'mode' => 'hard',
            'question' => "اكتب اسم الحيوان:",
            'img' => $correct['img'],
            'audio' => $correct['audio'],
            'correct' => $correct['name'],
            'options' => []
        ];
    }

    // بدء اللعبة أو متابعة المستوى الأخير
    public function play($childId, $level = null)
    {
        $child = Child::findOrFail($childId);

        // آخر مستوى للطفل
        $lastGame = Game::where('child_id', $childId)
                        ->where('game_type', 'animals')
                        ->latest('updated_at')
                        ->first();

        // إذا ما عطا level فالـ URL، نستخدم آخر مستوى أو سهل افتراضي
        $level = $level ?? ($lastGame->level ?? 'سهل');

        // إنشاء سجل اللعبة إذا ما كانش موجود
        $game = Game::firstOrCreate(
            ['child_id' => $child->id, 'game_type' => 'animals', 'level' => $level],
            ['score' => 0, 'question_index' => 0, 'answers' => []]
        );

        $q = $this->generateAnimalQuestion($level);

        return view('games.animals.play', compact('child', 'game', 'level'))
            ->with('questionData', $q);
    }

    // التحقق من الإجابة وتحديث النقاط والمستوى
    public function check(Request $request)
    {
        $child = Child::findOrFail($request->child_id);

        $game = Game::where('child_id', $child->id)
                    ->where('game_type', 'animals')
                    ->where('level', $request->level)
                    ->first();

        $correct = $request->answer == $request->correct;

        $game->question_index++;
        if ($correct) $game->score++;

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

        // حساب المستوى التالي
        $levels = ['سهل', 'متوسط', 'جيد'];
        $next_level = null;

        if ($game->score >= 10) {  // نقاط للتقدم
            $currentIndex = array_search($game->level, $levels);
            if ($currentIndex !== false && $currentIndex < count($levels) - 1) {
                $next_level = $levels[$currentIndex + 1];

                // إنشاء سجل للمستوى الجديد إذا ما كانش موجود
                Game::firstOrCreate(
                    ['child_id' => $child->id, 'level' => $next_level, 'game_type' => 'animals'],
                    ['score' => 0, 'question_index' => 0, 'answers' => []]
                );
            }
        }

        $q = $this->generateAnimalQuestion($next_level ?? $game->level);

        return response()->json([
            'status' => $correct ? 'correct' : 'wrong',
            'score' => $game->score,
            'correct_answer' => $request->correct,
            'next_question' => $q,
            'next_level' => $next_level
        ]);
    }
    // إعادة ضبط اللعبة للمستوى الأول ومسح البيانات
public function resetGame($childId)
{
    $child = Child::findOrFail($childId);

    // حذف كل سجلات الألعاب للحيوان لهذا الطفل
    Game::where('child_id', $child->id)
        ->where('game_type', 'animals')
        ->delete();

    // إنشاء سجل جديد للمستوى الأول (سهل)
    $game = Game::create([
        'child_id' => $child->id,
        'game_type' => 'animals',
        'level' => 'سهل',
        'score' => 0,
        'question_index' => 0,
        'answers' => []
    ]);

    // توليد سؤال جديد للمستوى السهل
    $q = $this->generateAnimalQuestion('سهل');

    return redirect()->route('animals.play', ['childId' => $child->id, 'level' => 'سهل'])
                     ->with('message', 'اللعبة تم إعادة ضبطها بنجاح!');
}

}
