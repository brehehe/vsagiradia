<?php

namespace App\Http\Livewire\Admin\Superuser\Pelanggan;

use App\User as CRUD;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Redirect;

class Pelanggan extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    // Public System
    public $perPage = 10, $search, $data_id, $application = 'Visual Story Assistant', $title = 'Pelanggan';
    // Public Modal
    public $modal, $modal_class, $modal_icon, $form;
    // Public CRUD
    public $name, $no_telp, $status, $email, $password;

    public function render()
    {
        return view('livewire.admin.superuser.pelanggan.pelanggan',
        [
            'users' => CRUD::search($this->search)
                       ->withTrashed()
                       ->where('role','user')
                       ->orderBy('id', 'desc')
                       ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function modal($modal)
    {
        if($modal == 'tambah') {

            $this->modal       = 'Tambah';
            $this->modal_class = 'success';
            $this->modal_icon  = 'plus';
            $this->form        = 'store';

        } elseif(is_numeric($modal)) {

            $this->modal       = 'Edit';
            $this->modal_class = 'warning';
            $this->modal_icon  = 'pencil-alt';
            $this->form        = 'update';

            $data              = CRUD::findOrFail($modal);
            $this->data_id     = $data['id'];
            $this->name        = $data['name'];
            $this->email       = $data['email'];
            $this->no_telp     = $data['no_telp'];
            $this->status      = $data['status'];

        }
    }

    public function resetInputFields()
    {
        $this->reset(['modal','modal_class','modal_icon','form']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function form($type)
    {
        $type == 'store' ? $form = 'Ditambahkan' : $form = 'Diperbarui';

        $this->validate([
            'name'      => 'required',
            'email'     => "required|email|unique:users,email,$this->data_id",
            'password'  => $type == 'store' ? 'required' : 'nullable',
            'no_telp'   => 'required',
        ]);

        CRUD::updateOrCreate(
            ['id' => $this->data_id],
            [
                'unique_id' => Str::random(45),
                'role'      => 'user',
                'email'     => $this->email,
                'name'      => $this->name,
                'no_telp'   => $this->no_telp,
                'password'  => Hash::make($this->password),
            ]
        );

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Pelanggan Telah $form !"
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete($type,$id)
    {
        $data = CRUD::withTrashed()->find($id);

        if($type == 'soft') {

            $data->delete();

            $message = 'Dinonaktifkan';

        } elseif($type == 'restore') {

            $data->restore();
            $message = 'Diaktifkan';

        } elseif($type == 'force') {

            $data->forceDelete();
            $message = 'Dihapus';

        }

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Pelanggan Telah $message !"
        ]);
    }
}
