<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class MathGameController extends Controller
{
    // توليد سؤال حسب المستوى بلا نتائج سالبة
    protected function generateMathQuestion($level)
    {
        $operators = [];
        $min = 0; $max = 10;

        switch ($level) {
            case 'سهل':
                $operators = ['+','-'];
                $min = 0; $max = 10;
                break;
            case 'متوسط':
                $operators = ['+','-','*'];
                $min = 0; $max = 20;
                break;
            case 'جيد':
                $operators = ['+','-','*','/'];
                $min = 1; $max = 50;
                break;
        }

        $op = $operators[array_rand($operators)];

        // توليد a,b بحيث النتيجة ما تكونش سالبة
        do {
            $a = rand($min,$max);
            $b = rand($min,$max);
            if ($op=='-') {
                $result = $a - $b;
            } elseif ($op=='+') {
                $result = $a + $b;
            } elseif ($op=='*') {
                $result = $a * $b;
            } else { // /
                $b = rand(1,$max); // division by zero
                $result = round($a / $b, 2);
            }
        } while($result < 0); // إعادة حتى النتيجة موجبة

        // خيارات الإجابة
        $options = [$result];
        while(count($options) < 4) {
            $fake = $result + rand(0,5); // ديما إيجابي
            if(!in_array($fake,$options)) $options[] = $fake;
        }

        shuffle($options);

        return [
            'question' => "ما نتيجة العملية: $a $op $b ؟",
            'correct' => $result,
            'options' => $options
        ];
    }

    // صفحة اللعب
    public function play($childId, $level='سهل')
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id, 'game_type'=>'math', 'level'=>$level],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $q = $this->generateMathQuestion($level);

        return view('math.play', compact('child','game','level'))->with('questionData',$q);
    }

    // التحقق من الإجابة
    public function check(Request $request)
    {
        $request->validate([
            'child_id' => 'required|integer',
            'level'    => 'required|string',
            'answer'   => 'required',
            'correct'  => 'required',
        ]);

        $child = Child::find($request->child_id);
        if (!$child) return response()->json(['error' => 'Child not found'], 404);

        $game = Game::where('child_id', $child->id)
                    ->where('level', $request->level)
                    ->where('game_type', 'math')
                    ->first();

        if (!$game) return response()->json(['error' => 'Game not found'], 404);

        $correct = floatval($request->answer) == floatval($request->correct);

        $game->question_index += 1;
        if ($correct) $game->score += 1;

        $answers = $game->answers ?? [];
        $answers[] = [
            'qi'        => $game->question_index,
            'answer'    => $request->answer,
            'correct'   => $request->correct,
            'is_correct'=> $correct,
            'time'      => now()->toDateTimeString()
        ];
        $game->answers = $answers;
        $game->save();

        $next_level = null;
        $levels = ['سهل', 'متوسط', 'جيد'];
        if ($game->score >= 25) {
            $currentIndex = array_search($game->level, $levels);
            if ($currentIndex !== false && $currentIndex < count($levels) - 1) {
                $next_level = $levels[$currentIndex + 1];
                Game::updateOrCreate(
                    ['child_id' => $child->id, 'level' => $next_level, 'game_type' => 'math'],
                    ['score' => 0, 'question_index' => 0, 'answers' => []]
                );
            }
        }

        $useLevel = $next_level ?? $game->level;
        $q = $this->generateMathQuestion($useLevel);

        return response()->json([
            'status'        => $correct ? 'correct' : 'wrong',
            'score'         => $game->score,
            'question_index'=> $game->question_index,
            'next_level'    => $next_level,
            'next_question' => $q
        ]);
    }
    // إعادة اللعبة للمستوى الأول ومسح كل البيانات
public function resetGame($childId)
{
    $child = Child::findOrFail($childId);

    // حذف جميع سجلات لعبة الرياضيات لهذا الطفل
    Game::where('child_id', $child->id)
        ->where('game_type', 'math')
        ->delete();

    // إنشاء سجل جديد للمستوى الأول (سهل)
    $game = Game::create([
        'child_id' => $child->id,
        'game_type' => 'math',
        'level' => 'سهل',
        'score' => 0,
        'question_index' => 0,
        'answers' => []
    ]);

    // توجيه الطفل مباشرة للصفحة مع رسالة نجاح
    return redirect()->route('math.play', ['childId' => $child->id, 'level' => 'سهل'])
                     ->with('message', 'تم إعادة ضبط لعبة الرياضيات إلى المستوى الأول!');
}

}
