<?php

namespace App\Http\Livewire\Front\Home\SecContent;

use App\Models\FastFacts;
use App\Models\Notyse;
use App\Models\news;
use Livewire\Component;

class Contentmain extends Component
{

 public $test;

    public function mount()
    {
        $this->slider = FastFacts::orderBy('id', true ? 'desc' : 'asc')->get();
        $this->notice = Notyse::orderBy('id', true ? 'desc' : 'asc')->get();
        $this->news = news::orderBy('id', true ? 'desc' : 'asc')->get();
    }


    public function render()
    {
        return view('livewire.front.home.sec-content.contentmain');
    }
}
