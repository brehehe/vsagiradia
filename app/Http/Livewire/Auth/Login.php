<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email;
    public $password;

    protected $messages = [
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'password.required' => 'Harap isi Password !',
    ];

    public function mount()
    {
        if(auth()->user()) {

            if (auth()->user()->role == 'admin') {

                return redirect('/superuser');

            } else {

                return redirect('/');

            }

        }
    }

    public function render()
    {
        return view('livewire.auth.login')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function login()
    {
        $this->validate([
            'email'     => 'required|email',
            'password'  => 'required'
        ]);

        if (Auth::attempt(['email' => $this->email, 'password'=> $this->password])) {

            if(auth()->user()->role == 'admin') {

                return redirect('/superuser');

            } else {

                return redirect('/');

            }

        } else {

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Alamat Email atau Password Anda salah!"
            ]);
        }
    }
}
