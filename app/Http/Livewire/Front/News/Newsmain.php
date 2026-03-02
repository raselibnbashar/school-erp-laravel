<?php

namespace App\Http\Livewire\Front\News;

use Livewire\Component;
use App\Models\news;
class Newsmain extends Component
{

    public function mount()
    {
        $this->data = news::orderBy('id', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.front.news.newsmain')->layout('layouts.front');
    }
}
