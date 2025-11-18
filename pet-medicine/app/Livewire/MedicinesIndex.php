<?php

namespace App\Livewire;

use App\Models\Medicines;
use App\Models\Pets;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Storage;


class MedicinesIndex extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $receivedPetIdFromParent;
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
    public $pet_image;
    public $pet_name;
    public $type;
    public $kind;

    protected $listeners = ['pet_id' => 'mount'];

    // 初期表示
    public function render()
    {

        // 検索条件を指定
        $conditions = [
            ['medicines.user_id', auth()->id()],
            ['medicines.pet_id', $this->pet_id]
        ];
        // 投薬記録タブに取得結果を10件ずつ
        $medicines = Medicines::where($conditions)->paginate(10);
        // 選択中のペット情報表示用
        $pet = Pets::find($this->pet_id);

        return view('livewire.medicines',compact('medicines','pet'));
    }

    #[On('pet_id')]
    public function mount($receivedPetIdFromParent)
    {
        $this->pet_id = $receivedPetIdFromParent;
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }
    public function submitModal()
    {
        $this->validate([
            'pet_id' => 'required',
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
        Medicines::create([
            'user_id' => $user_id,
            'pet_id' => $this->pet_id,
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
        $this->resetExcept('pet_id');
    }

    // 選択した投薬記録の詳細モーダルを表示
    public function showMedicineDetail($medicineId){
        //$medicineId;
        $this->showModal = true;
        //Pets::
    }

    // 選択した投薬記録の削除
    public function deleteMedicine($medicineId){
        $medicine = Medicines::find($medicineId);
        Storage::delete($medicine->file_path);
        $medicine->delete();
    }
}
