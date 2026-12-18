<?php

namespace App\Http\Livewire\Example;

// use App\Database as CRUD;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Redirect;

class contoh_2 extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    // Public System
    public $perPage = 10, $search, $type;
    // Public Modal
    public $modal, $modal_class, $modal_icon, $form;
    // Public CRUD
    public $name;

    protected $messages = [
        'nama.required' => 'Harap isi Nama Panggilan !',
        'file.required' => 'Harap Upload File !',
    ];

    public function mount($type)
    {
        $this->type = $type;
    }

    public function render()
    {
        return view('livewire.admin.admin.admin',
        [
            // 'crud' => CRUD::search($this->search)
            //           ->orderBy('id', 'desc')
            //           ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function changelink($type)
    {
        $this->type = $type;
    }

    public function resetInputFields()
    {
        $this->reset(['modal','modal_class','modal_icon','form']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function modal($modal)
    {
        if($modal == 'Tambah') {

            $this->modal       = $modal;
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

        }
    }

    public function form($type)
    {
        $type == 'store' ? $form = 'Ditambahkan' : $form = 'Diperbarui';

        $this->validate([
            'nama' => 'required',
            'file' => 'nullable',
        ]);

        if($this->file) $filepath = $this->file->store('upload');

        CRUD::updateOrCreate(
            ['id' => $this->data_id],
            [
                'nama' => $this->nama,
                'file' => $this->file != null ? File::delete(public_path('storage/'.CRUD::find($this->data_id)->file)) && $filepath : $filepath,
            ]
        );

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Database Telah $form !"
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete($id)
    {
        $data = CRUD::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Database Telah Dihapus !"
        ]);
    }
}
