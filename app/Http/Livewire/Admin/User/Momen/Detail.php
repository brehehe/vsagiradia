<?php

namespace App\Http\Livewire\Admin\User\Momen;

use App\File;
use App\Moment;
use App\Story;
use App\Substory;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Redirect;

class Detail extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    // Public System
    public $perPage = 10, $result, $search, $data_id, $application = 'History Digital';
    // Public Modal
    public $modal, $modal_class, $modal_icon, $modal_type, $form;
    // Public CRUD
    public $slug, $nama, $tipe, $file = [], $category_filemanager = 'Photo';
    // Story
    public $story_id, $deskripsi, $tabs = 'filemanager', $photo_id, $video_id;

    // ------ SYSTEM -----

    public function mount($slug)
    {
        $this->slug   = $slug;
        $this->result = Moment::where('user_id',Auth::user()->id)
                        ->where('slug',$slug)
                        ->first();
    }

    public function render()
    {
        return view('livewire.main.momen.detail',
        [
            'stories'  => Story::where('moment_id',$this->result->id)
                          ->orderBy('id', 'asc')
                          ->get(),
            'substory' => Substory::where('story_id',$this->story_id)
                          ->get(),
            'files'    => File::where('user_id',Auth::user()->id)
                          ->orderBy('id', 'desc')
                          ->get(),
            // 'photo'    => Photo::find($this->photo_id),
            // 'video'    => Video::find($this->video_id),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function modal($type,$modal)
    {
        $this->modal_type = $type;

        if($modal == 'tambah') {

            $this->modal       = 'Tambah';
            $this->modal_class = 'success';
            $this->modal_icon  = 'plus';
            $this->form        = 'store';

        } elseif(is_numeric($modal)) {

            $this->modal       = 'Edit';
            $this->modal_class = 'warning';
            $this->modal_icon  = 'pencil-alt';

            if($type == 'filemanager') {

                $this->story_id = $modal;
                $this->form     = 'upload';

            } else {

                $this->form     = 'update';

                $data           = Story::findOrFail($modal);
                $this->nama     = $data['nama'];
                $this->tipe     = $data['tipe'];
                $this->story_id = $modal;

                if($data->tipe == 'cerita') {

                    $item = Substory::where('story_id',$modal)->first();
                    if($item) $this->deskripsi = $item['deskripsi'];

                }
            }
        }
    }

    public function resetInputFields()
    {
        $this->reset(['modal','modal_class','modal_icon','form','nama','tipe','story_id']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    // -------- FORM --------

    public function form($crud, $type)
    {
        $type == 'store' ? $form = 'Ditambahkan' : $form = 'Diperbarui';

        if($crud == 'cerita') {

            $this->validate([
                'nama' => 'required',
                'tipe' => 'required',
            ]);

            Story::updateOrCreate(
                ['id' => $this->story_id],
                [
                    'moment_id' => $this->result->id,
                    'nama'      => $this->nama,
                    'tipe'      => $this->tipe,
                ]
            );

            $check = Story::find($this->story_id);

            if($check) {

                if($check->tipe == 'cerita') {

                    $this->validate([
                        'deskripsi' => 'required',
                    ]);

                    $item = Substory::where('story_id',$this->story_id)->first();

                    Substory::updateOrCreate(
                        ['id' => $item != null ? $item->id : $item],
                        [
                            'story_id'  => $this->story_id,
                            'deskripsi' => $this->deskripsi,
                        ]
                    );

                }
                    
            }
   
        }

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Cerita Telah $form !"
        ]);

        $this->resetInputFields();
        $this->emit('Popup');
            
    }

    // --- File Manager ---

    public function pilih($type, $id)
    {
        if($type == 'photo') {

            $this->photo_id = $id;

        } elseif($type == 'video') {

            $this->video_id = $id;            

        }
        
    }

    public function upload()
    {
        $this->validate([
            'file.*' => 'required',
        ]);

        foreach($this->file as $file) {

            $filepath = $file->store('upload/'.Auth::user()->unique_id);
            $full     = $file->getClientOriginalName();
            $name     = pathinfo($full, PATHINFO_FILENAME);

            File::create([
                'user_id'  => Auth::user()->id,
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

        $this->resetInputFields();
        $this->changetabs('filemanager');
    }

    public function changetabs($tabs)
    {
        $this->tabs = $tabs;
    }

    public function show()
    {
        Substory::create([
            'story_id' => $this->story_id,
            'photo_id' => Photo::find($this->photo_id)->id,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "File Telah Ter-Upload !"
        ]);

        $this->resetInputFields();
        $this->emit('filemanager');
    }

    // --- DELETE ---

    public function delete($type,$id)
    {
        if($type == 'story') {

            $data = Story::find($id);
            Substory::where('story_id',$id)->delete();

            $data->delete();

        } elseif($type == 'substory') {

            $data = Substory::find($id);
            $data->delete();

        }

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000, 
            'type'    => 'success', 
            'message' => "Data Telah Dihapus !"
        ]);
    }
}
