<?php

namespace App\Http\Livewire\Admin\User\Dashboard;

use App\Moment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Redirect;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.user.dashboard.dashboard',
        [
            'moments' => Moment::where('user_id',Auth::user()->id)
                         ->orderBy('id', 'desc')
                         ->get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
