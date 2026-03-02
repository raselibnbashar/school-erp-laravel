<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\News;

use Livewire\Component;

class Newsmain extends Component
{
    public function render()
    {
        return view('livewire.admin.front-end.others.news.newsmain')->layout('layouts.app');
    }
}
