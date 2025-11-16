<?php

namespace App\Livewire;

use App\Models\Medicines;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;


class MedicinesIndex extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $showModal = false;
    public $medicine_image;
    public $medicine_name;
    public $hospital_name;
    public $dose;
    public $dosing_freq;
    public $usage;
    public $medic_start_date;
    public $medic_end_date;
    public $memo;
    public $pet_id;

    // 初期表示
    public function render()
    {
        return view('livewire.medicines');
    }
    public function openModal()
    {
        $this->reset();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset();
        $this->showModal = false;
    }
    public function submitModal()
    {
        $this->validate([
            'medicine_image' => 'image|max:2048',
            'medicine_name' => 'required',
            'hospital_name' => 'required',
            'dose' => 'required',
            'dosing_freq' => 'required',
            'usage' => 'required',
            'medic_start_date' => 'required',
            'medic_end_date' => 'required',
            'memo' => 'required',
        ]);
        $image = $this->medicine_image->store('public/medicines');
        $user_id = auth()->id();
        $pet_id = 3;//dummy
        Medicines::create([
            'user_id' => $user_id,
            'pet_id' => $pet_id,
            'file_path' => $image,
            'medicine_name' => $this->medicine_name,
            'hospital_name' => $this->hospital_name,
            'dose' => $this->dose,
            'dosing_freq' => $this->dosing_freq,
            'usage' => $this->usage,
            'medic_start_date' => $this->medic_start_date,
            'medic_end_date' => $this->medic_end_date,
            'memo' => $this->memo,
        ]);
        $this->reset();
    }
}
