<?php

namespace App\Http\Livewire\Auth;

use App\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $registered = 0;

    protected $messages = [
        'name.required' => 'Harap isi Nama / Username !',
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
        return view('livewire.auth.register')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function register()
    {
        $this->validate([
            'name'      => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => 'required'
        ]);

        User::create([
            'unique_id' => Str::random(45),
            'name'      => $this->name,
            'email'     => $this->email,
            'role'      => 'admin',
            'no_telp'   => '089616796226',
            'password'  => Hash::make($this->password)
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 1500, 'type' => 'success', 'message' => "Akun Anda Telah Terdaftar!"
            ]);
        $this->registered = 1;
    }
}
