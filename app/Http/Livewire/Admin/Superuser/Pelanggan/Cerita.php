<?php

namespace App\Http\Livewire\Admin\Superuser\Pelanggan;

use App\User;
use App\File;
use App\Story;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class Cerita extends Component
{
    public $user;
    public $perPage = 10, $application = 'Visual Story Assistant', $title = 'Cerita', $data;
    public $option = 'default';
    public $nama;
    public $data_id, $search;

    public function mount($id)
    {
        $this->user = User::where('unique_id',$id)->first();
    }

    public function render()
    {
        return view('livewire.admin.superuser.pelanggan.cerita',
        [
            'stories' => Story::search($this->search)
                         ->where('user_id',$this->user->id)
                         ->orderBy('id', 'desc')
                         ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function option($type)
    {
        $this->option = $type;
    }

    public function form()
    {
        $this->validate([
            'nama'      => 'required',
        ]);

        Story::updateOrCreate(
            ['id' => $this->data_id],
            [
                'user_id' => $this->user->id,
                'slug'    => Str::slug($this->nama, '-'),
                'nama'    => $this->nama,
            ]
        );

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Cerita Telah Ditambahkan !"
        ]);

        $this->reset(['nama']);
    }
}
