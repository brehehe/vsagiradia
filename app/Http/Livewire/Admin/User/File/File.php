<?php

namespace App\Http\Livewire\Admin\User\File;

use App\File as CRUD;
use App\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Redirect;
use Image;

class File extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';

    // Public System
    public $perPage = 10, $application = 'History Digital', $title = 'File Manager', $tabs = 'filemanager';
    // Public CRUD
    public $file = [], $data_id, $category = 'Photo';
    // Public Detail
    public $nama, $nama_file, $ekstensi, $width, $height, $ukuran, $tanggal;
    public $unique_id, $user_id;

    public function mount($unique)
    {
        $this->unique_id = $unique;
        $this->user_id   = User::where('unique_id',$unique)->first()->id;
    }

    public function render()
    {
        return view('livewire.admin.user.file.file',
        [
            'files' => CRUD::where('user_id',$this->user_id)
                         ->orderBy('id', 'desc')
                         ->get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function resetInputFields()
    {
        $this->reset(['data_id','nama','nama_file','ekstensi','tanggal','ukuran','width','height']);
    }

    public function changetabs($tabs)
    {
        $this->tabs = $tabs;

        $this->resetInputFields();
    }

    public function updatedCategory()
    {
        $this->resetInputFields();
    }

    public function detail($id)
    {
        $this->resetInputFields();

        $data = CRUD::find($id);

        $this->data_id    = $id;
        $this->nama       = $data['nama'];
        $this->nama_file  = $data['file'];
        $this->ekstensi   = $data['ekstensi'];
        $this->tanggal    = $data['created_at'];

        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

        for ($i = 0; $data['ukuran'] > 1024; $i++) {
            $data['ukuran'] /= 1024;
        }

        $this->ukuran = round($data['ukuran'], 2) . ' ' . $units[$i];

        if($data->tipe == 'photo') {
        
            $image        = Storage::path("$data->file");
            $this->width  = Image::make($image)->width();
            $this->height = Image::make($image)->height();

        }

    }

    public function updatedNama()
    {
        CRUD::updateOrCreate(
            ['id' => $this->data_id],
            [
                'nama' => $this->nama,
            ]
        );
    }

    public function upload()
    {
        $this->validate([
            'file.*' => 'required',
        ]);

        foreach($this->file as $file) {

            $filepath = $file->store('upload/'.$this->unique_id);
            $full     = $file->getClientOriginalName();
            $name     = pathinfo($full, PATHINFO_FILENAME);

            CRUD::create([
                'user_id'  => $this->user_id,
                'tipe'     => $file->guessExtension() == 'mp4' ? 'video' : 'photo',
                'nama'     => $name,
                'file'     => $filepath,
                'ekstensi' => $file->guessExtension(),
                'ukuran'   => $file->getSize(),
            ]);

        }

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "File Telah Ter-Upload !"
        ]);

        $this->reset('file');
        $this->changetabs('filemanager');
    }

    public function trash()
    {
        $data = CRUD::find($this->data_id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "File Telah Dipindah Ke Sampah !"
        ]);

        $this->reset(['data_id','nama','nama_file','ekstensi','tanggal','ukuran','width','height']);
    }
}

