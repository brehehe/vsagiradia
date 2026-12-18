<?php

namespace App\Http\Livewire\Main\Contact;

use Livewire\Component;

class Contact extends Component
{
    public function render()
    {
        return view('livewire.main.contact.contact')
        ->extends('layouts.main.app')
        ->section('content');
    }
}
