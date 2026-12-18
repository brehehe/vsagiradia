<?php

namespace App\Http\Livewire\Main\Gallery;

use Livewire\Component;

class Gallery extends Component
{
    public function render()
    {
        return view('livewire.main.gallery.gallery')
        ->extends('layouts.main.app')
        ->section('content');
    }
}
