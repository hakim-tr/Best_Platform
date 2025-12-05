<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Game;
use Illuminate\Http\Request;

class FlowersController extends Controller
{
    public function start($childId, $level="سهل")
    {
        $child = Child::findOrFail($childId);

        $game = Game::firstOrCreate(
            [
                'child_id'=>$child->id,
                'game_type'=>'flowers',
                'level'=>$level
            ],
            [
                'score'=>0,
                'question_index'=>0,
                'answers'=>[]
            ]
        );

        $q = $this->generateFlowersQuestion($level);

        return view("games.flowers.play", compact("child","game","level"))
                ->with("questionData",$q);
    }

    public function check(Request $r)
    {
        $game = Game::where('child_id',$r->child_id)
                    ->where('game_type','flowers')
                    ->where('level',$r->level)
                    ->first();

        if(!$game) return ["status"=>"error"];

       if (mb_strtolower($r->answer) == mb_strtolower($r->correct)) {

            $game->score++;
            $game->save();

            $next = null;
            if($game->score >= 7){
                $next = $r->level=="سهل" ? "متوسط" :
                       ($r->level=="متوسط" ? "جيد" : "جيد");
            }

            return ["status"=>"correct","next_level"=>$next];
        }

        return ["status"=>"wrong"];
    }

    public function reset($childId)
    {
        Game::where('child_id',$childId)
            ->where('game_type','flowers')->delete();

        Game::create([
            'child_id'=>$childId,
            'game_type'=>'flowers',
            'level'=>'سهل',
            'score'=>0
        ]);

        return redirect()->route('flowers.start',[$childId,'سهل']);
    }
public function generateFlowersQuestion($level)
{
    $items = [
        ["ar"=>"شجرة","fr"=>"Arbre","img"=>asset('assets//images/flowers/arbre.png')],
        ["ar"=>"وردة","fr"=>"Fleur","img"=>asset('assets//images/flowers/fleur.png')],
        ["ar"=>"زهرة","fr"=>"Rose","img"=>asset('assets//images/flowers/rose.png')],
        ["ar"=>"غابة","fr"=>"Forêt","img"=>asset('assets//images/flowers/foret.png')],
        ["ar"=>"عشب","fr"=>"Herbe","img"=>asset('assets//images/flowers/herbe.png')],
        ["ar"=>"ورقة","fr"=>"Feuille","img"=>asset('assets//images/flowers/feuille.png')],
        ["ar"=>"نخلة","fr"=>"Palmier","img"=>asset('assets//images/flowers/palmier.png')],
        ["ar"=>"صنوبر","fr"=>"Pin","img"=>asset('assets//images/flowers/pin.png')],
        ["ar"=>"بلوط","fr"=>"Chêne","img"=>asset('assets//images/flowers/chene.png')],
        ["ar"=>"ساق النبات","fr"=>"Tige","img"=>asset('assets//images/flowers/tige.png')],
        ["ar"=>"جذر","fr"=>"Racine","img"=>asset('assets//images/flowers/racine.png')],
        ["ar"=>"بذرة","fr"=>"Graine","img"=>asset('assets//images/flowers/graine.png')],
        ["ar"=>"براعم","fr"=>"Bourgeon","img"=>asset('assets//images/flowers/bourgeon.png')],
        ["ar"=>"زهرة عباد الشمس","fr"=>"Tournesol","img"=>asset('assets//images/flowers/tournesol.png')],
        ["ar"=>"خزامى","fr"=>"Lavande","img"=>asset('assets//images/flowers/lavande.png')],
        ["ar"=>"اقحوان","fr"=>"Marguerite","img"=>asset('assets//images/flowers/marguerite.png')],
        ["ar"=>"رمانة / ثمرة الرمان","fr"=>"Grenade","img"=>asset('assets//images/flowers/grenade.png')],
        ["ar"=>"ساق الشجرة","fr"=>"Tronc","img"=>asset('assets//images/flowers/tronc.png')],
        ["ar"=>"شجرة الفاكهة","fr"=>"Arbre fruitier","img"=>asset('assets//images/flowers/arbre_fruitier.png')],
    ];

    $q = $items[array_rand($items)];

    $questionData = [
        "image" => $q['img'], // نرسل الصورة
        "correct" => $level=="صعب" ? $q['fr'] : $q['ar'],
    ];

    if($level=="سهل"){
        $options = [$q['ar'], "شجرة","غابة","وردة"];
        shuffle($options);
        $questionData["question"] = "كيف تقول '{$q['fr']}' بالعربية؟";
        $questionData["tts"] = $q['fr'];
        $questionData["options"] = $options;
    } elseif($level=="متوسط"){
        $options = [$q['ar'], "عشب","ورقة","غابة"];
        shuffle($options);
     $questionData["question"] = "كيف تقول '{$q['fr']}' بالعربية؟";
        $questionData["tts"] = $q['fr'];
        $questionData["options"] = $options;
    } else {
        
        $questionData["question"] = "اكتب الترجمة الفرنسية لكلمة: '{$q['ar']}'";
        $questionData["tts"] = null;
        $questionData["options"] = [];
    }

    return $questionData;
}

}
