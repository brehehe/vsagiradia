<?php

namespace App\Http\Livewire\Main\Upload;

use App\Upload as Uploads;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class Upload extends Component
{
    use WithFileUploads;
    public $file, $keterangan;

    public function render()
    {
        return view('livewire.main.upload.upload',
        [
            'uploads' => Uploads::where('user_id',Auth::user()->id)
                         ->orderBy('id', 'desc')
                         ->get(),
        ])
        ->extends('layouts.main.app')
        ->section('content');
    }

    protected $messages = [
        'file.required' => 'Please Upload Your File !',
        'file.mimes' => 'File Must Be In Zip Format !',
    ];

    public function store()
    {
        $this->validate([
            'file'       => 'required|mimes:zip',
            'keterangan' => 'nullable',
        ]);

        $file = $this->file;

        $filepath = $file->store('upload/'.Auth::user()->unique_id);
        $fullname = $file->getClientOriginalName();
        $nama     = pathinfo($fullname, PATHINFO_FILENAME);

        Uploads::create([
            'user_id'    => Auth::user()->id,
            'nama'       => $nama,
            'file'       => $filepath,
            'ekstensi'   => $file->guessExtension(),
            'ukuran'     => $file->getSize(),
            'keterangan' => $this->keterangan,
            'status'     => 0,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "File Uploaded !"
        ]);

        $this->reset('file','keterangan');
    }
}
