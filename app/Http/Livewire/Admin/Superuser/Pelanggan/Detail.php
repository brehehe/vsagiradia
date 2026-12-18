<?php

namespace App\Http\Livewire\Admin\Superuser\Pelanggan;

use App\User as CRUD;
use App\Upload;
use Livewire\Component;
use Livewire\WithFileUploads;

class Detail extends Component
{
    use WithFileUploads;
    public $application = 'Visual Story Assistant', $title = 'Detail Pelanggan', $data;
    public $name, $email, $pw, $no_telp, $created_at;

    public function mount($id)
    {
        $this->data       = CRUD::where('unique_id',$id)->first();
        $this->name       = $this->data->name;
        $this->email      = $this->data->email;
        $this->pw         = $this->data->pw;
        $this->no_telp    = $this->data->no_telp;
        $this->created_at = $this->data->created_at;
    }

    public function render()
    {
        return view('livewire.admin.superuser.pelanggan.detail',
        [
            'uploads' => Upload::where('user_id',$this->data->id)
                         ->orderBy('id', 'desc')
                         ->get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
