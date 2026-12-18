<?php

namespace App\Http\Livewire\Admin;

use App\File;
use Livewire\Component;

class Navigation extends Component
{
    public function render()
    {
        return view('livewire.admin.navigation',
        [
            'files'    => File::get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
