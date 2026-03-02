<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\News;

use Livewire\Component;
use App\Models\news;

use Livewire\WithFileUploads;

class Store extends Component
{
    use WithFileUploads;

    public $image;
    public $title;
    public $description;
    public $openModal = false;

   protected $rules =[
        'image' => 'nullable|image|max:250|mimes:png,jpg,jpeg',
        'title' => 'required|string|max:360',
        'description' => 'required|string'
   ];

    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

   public function openModalPopUpBox(){
    $this->resetErrorBag();
    $this->openModal = true;
   }

   public function store()
   {
    $validatedData = $this->validate();


    // images store public in authority. The 'public' parent folder of 'authority'.
    $image = $this->image ? $this->image->store('news', 'public') : 'news/no-image.png';
            news::create([
                'image' => $image,
                'title' => $this->title,
                'description' => $this->description
            ]);


    $this->emit('saved');
    session()->flash('success', 'Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }


    public function render()
    {
        return view('livewire.admin.front-end.others.news.store');
    }
}
