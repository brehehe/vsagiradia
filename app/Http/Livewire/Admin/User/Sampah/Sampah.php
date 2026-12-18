<?php

namespace App\Http\Livewire\Admin\User\Sampah;

use App\File;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Sampah extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    // Public System
    public $perPage = 10, $result, $search, $data_id, $application = 'History Digital', $title = 'Sampah';

    public function render()
    {
        return view('livewire.main.sampah.sampah',
        [
            'files'    => File::onlyTrashed()
                          ->where('user_id',Auth::user()->id)
                          ->orderBy('id', 'desc')
                          ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
