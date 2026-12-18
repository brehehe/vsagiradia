<?php

namespace App\Http\Livewire\Main\Stories;

use Livewire\Component;

class All extends Component
{
    public function render()
    {
        return view('livewire.main.stories.all')
        ->extends('layouts.main.app')
        ->section('content');
    }
}
