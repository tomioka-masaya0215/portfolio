<?php

namespace App\Livewire;
use App\Models\Pets;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PetsIndex extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $showModal = false;
    public $pet_image;
    public $pet_name;
    public $type;
    public $kind;
    public $birth_date;
    public $sex;
    public $weight;

    // 初期表示
    public function render()
    {
        $query=Pets::query();
        $query->where('user_id',auth()->id());
        $pets=$query->paginate(4);
        return view('livewire.pets',compact('pets'));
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
            'pet_image' => 'image|max:2048',
            'pet_name' => 'required',
            'type' => 'required',
            'kind' => 'required',
            'birth_date' => 'required',
            'sex' => 'required',
            'weight' => 'required',
        ]);
        $image = $this->pet_image->store('public/pets');
        $user_id = auth()->id();
        Pets::create([
            'user_id' => $user_id,
            'file_path' => $image,
            'pet_name' => $this->pet_name,
            'type' => $this->type,
            'kind' => $this->kind,
            'birth_date' => $this->birth_date,
            'sex' => $this->sex,
            'weight' => $this->weight,
        ]);
        $this->reset();
    }
}
