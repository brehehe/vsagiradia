<?php

namespace App\Http\Livewire\Main\Main;

use Livewire\Component;

class Main extends Component
{
    public function render()
    {
        return view('livewire.main.main.main')
        ->extends('layouts.main.app')
        ->section('content');
    }
}
