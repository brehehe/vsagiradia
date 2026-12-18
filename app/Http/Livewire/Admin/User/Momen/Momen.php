<?php

namespace App\Http\Livewire\Admin\User\Momen;

use App\Moment;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Redirect;

class Momen extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    // Public System
    public $perPage = 10, $search, $data_id, $application = 'History Digital', $title = 'Momen';
    // Public Modal
    public $modal, $modal_class, $modal_icon, $form;
    // Public CRUD
    public $nama;

    // System

    public function render()
    {
        return view('livewire.main.momen.momen',
        [
            'moments' => Moment::where('user_id',Auth::user()->id)
                         ->orderBy('id', 'desc')
                         ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    protected $messages = [
        'nama.unique' => 'Terdapat Nama Yang Sama !',
    ];

    public function modal($modal)
    {
        if($modal == 'tambah') {

            $this->modal       = 'Tambah';
            $this->modal_class = 'success';
            $this->modal_icon  = 'plus';
            $this->form        = 'store';

        }
    }

    public function resetInputFields()
    {
        $this->reset(['modal','modal_class','modal_icon','form','nama']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    // Form

    public function form($type)
    {
        $type == 'store' ? $form = 'Ditambahkan' : $form = 'Diperbarui';

        $this->validate([
            'nama' => 'required|unique:moments,nama,NULL,id,user_id,'.Auth::user()->id,
        ]);

        Moment::updateOrCreate(
            ['id' => $this->data_id],
            [
                'user_id' => Auth::user()->id,
                'slug'    => Str::slug($this->nama,'-'),
                'nama'    => $this->nama,
            ]
        );

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Momen Telah $form !"
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
    }
}
