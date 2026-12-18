<?php

namespace App\Http\Livewire\Admin\Superuser\Pelanggan;

use App\User;
use App\Story;
use App\File;
use Livewire\Component;

class Detailcerita extends Component
{
    public $application = 'Visual Story Assistant', $title = 'Detail Cerita', $data;

    public $nama, $deskripsi, $file, $unique_id, $user;

    public $category_filemanager, $file_id, $choose;

    public function mount($id,$slug)
    {
        $this->user      = User::where('unique_id',$id)->first();
        $this->unique_id = $id;

        if($this->user) {

            $this->data = Story::where('user_id',$this->user->id)
                          ->where('slug',$slug)
                          ->first();

            $this->nama      = $this->data->nama;
            $this->deskripsi = $this->data->deskripsi;

        }
    }

    public function render()
    {
        return view('livewire.admin.superuser.pelanggan.detailcerita',
        [
            'files' => File::where('user_id',$this->user->id)
                         ->orderBy('id', 'desc')
                         ->get(),
            'file_get' => File::find($this->file_id),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function filemanager($type, $choose)
    {
        $this->category_filemanager = $type;
        $this->choose               = $choose;
    }

    public function pilih_file($id)
    {
        $this->file_id = $id;
    }

    public function show()
    {
        Story::updateOrCreate(
            ['id' => $this->data->id],
            [
                'file_id' => $this->file_id,
            ]
        );
    }
}
