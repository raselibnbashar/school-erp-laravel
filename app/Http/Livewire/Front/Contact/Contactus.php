<?php

namespace App\Http\Livewire\Front\Contact;

use Livewire\Component;

class Contactus extends Component
{
    public function render()
    {
        return view('livewire.front.contact.contactus')->layout('layouts.front');
    }
}
