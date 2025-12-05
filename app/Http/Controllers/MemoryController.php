<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Game;

class MemoryController extends Controller
{
    // توليد 10 أزواج = 20 بطاقة
    protected function generatePairs()
    {
        // تأكد أن عندك 10 صور مضحكة في /assets/memory/
        $items = [
            ['name'=>'Lion','img'=>'lion.png'],
            ['name'=>'Car','img'=>'car.png'],
            ['name'=>'Apple','img'=>'apple.png'],
            ['name'=>'Ball','img'=>'ball.png'],
            ['name'=>'Cat','img'=>'cat.png'],
            ['name'=>'Sun','img'=>'sun.png'],
            ['name'=>'Fish','img'=>'fish.png'],
            ['name'=>'Tree','img'=>'tree.png'],
            ['name'=>'Dog','img'=>'dog.png'],
            ['name'=>'Star','img'=>'star.png'],
        ];

        // كل عنصر مرتين → أزواج
        $cards = [];
        foreach ($items as $item) {
            $cards[] = $item;
            $cards[] = $item;
        }

        shuffle($cards);
        return $cards;
    }

    // عرض اللعبة
    public function play($childId)
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id, 'game_type'=>'memory', 'level'=>'واحد'],
            ['score'=>0, 'question_index'=>0, 'answers'=>[]]
        );

        $cards = $this->generatePairs();

        return view('games.memory.play', compact('child','game','cards'));
    }

    // حفظ النتيجة
    public function finish(Request $request)
    {
        $child = Child::findOrFail($request->child_id);

        $game = Game::firstOrCreate(
            ['child_id'=>$child->id,'game_type'=>'memory','level'=>'واحد'],
            ['score'=>0,'question_index'=>0,'answers'=>[]]
        );

        $game->score = $request->score;
        $game->save();

        return response()->json([
            'message' => 'Score saved'
        ]);
    }
}
