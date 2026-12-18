<?php

namespace App\Http\Livewire\Main\Components;

use App\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Header extends Component
{
    public $auth;

    public function mount()
    {
        $this->auth = User::find(Auth()->user()->id);
    }

    public function render()
    {
        return view('livewire.main.components.header');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
