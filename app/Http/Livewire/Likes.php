<?php

namespace App\Http\Livewire;

use App\Models\Comments;
use App\Models\Likes as ModelsLikes;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Likes extends Component
{
    public $c_id, $u_id;
    public $tl = 0, $td = 0;

    public function mount($id)
    {
        $this->c_id = $id;
        $this->u_id = Comments::find($id)->user_id;
        $this->checknumbers();
    }

    public function like()
    {
        if($this->check() && $this->checkrepeats())
        {
            ModelsLikes::create([
                'user_id' => auth()->user()->id,
                'comment_id' => $this->c_id,
                'likes' => 1
            ]);
            $this->checknumbers();
        }
        return;
    }

    public function dislike()
    {
        if($this->check() && $this->checkrepeats())
        {
            ModelsLikes::create([
                'user_id' => auth()->user()->id,
                'comment_id' => $this->c_id,
                'dislikes' => 1
            ]);
            $this->checknumbers();
        }
        return;
    }

    public function render()
    {
        return view('livewire.likes');
    }

    public function check() : bool
    {
        return ($this->u_id != auth()->user()->id) ? true : false;
    }

    public function checkrepeats() : bool
    {
        $b = ModelsLikes::where('user_id', auth()->user()->id)->where('comment_id', $this->c_id)->get();
        (count($b) == 0) ? $bool = true : $bool = false;
        return $bool;
    }

    public function checknumbers()
    {
        $a = DB::select('SELECT COUNT(likes) as total FROM likes WHERE comment_id = '. $this->c_id);
        $b = DB::select('SELECT COUNT(dislikes) as total FROM likes WHERE comment_id = '. $this->c_id);

        $this->tl = $a[0]->total;
        $this->td = $b[0]->total;

    }
}
