<?php

namespace App\Livewire;
use App\Models\Pets;
use App\Models\Medicines;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class PetsIndex extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $pet_id;
    public $showModal = false;
    public $showPetDetailModal = false;
    public $showPetEditModal = false;
    public $selectedPetId;
    public $pet_image;
    public $pet_name;
    public $type;
    public $kind;
    public $birth_date;
    public $sex;
    public $weight;
    public $old_pet_image;
    public $editWork = false;

    // コンポーネント初期化時に先頭ペットを自動選択
    public function mount()
    {
        $firstPet = Pets::where('user_id', auth()->id())->first();

        if ($firstPet) {
            $this->selectedPetId = $firstPet->pet_id;
        }
        $this->dispatch('pet_id',$this->selectedPetId);
    }

    // ペット一覧の描画処理
    public function render()
    {
        $query=Pets::query();
        $query->where('user_id',auth()->id())->withCount('medicines')->get();
        $pets=$query->paginate(4);
        return view('livewire.pets',compact('pets'));
    }

    // モーダル画面を開く処理
    public function openModal()
    {
        $this->showModal = true;
    }

    // モーダル画面を閉じる処理
    public function closeModal()
    {
        $this->showModal = false;
    }

    // ペット登録画面のバリデーション＆サブミット処理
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
        $this->resetExcept('selectedPetId');
    }

    // ペットカードの切り替え時に選択したpet情報を取得
    public function onSelected($petId){
        $this->selectedPetId = $petId;
        $this->dispatch('pet_id',$this->selectedPetId);
    }

    // 選択したペットの詳細モーダルを表示
    public function showPetDetail($petId){
        $this->selectedPetId = $petId;
        $pet = Pets::find($petId);
        $this->pet_id = $pet->pet_id;
        $this->old_pet_image = $pet->file_path;
        $this->pet_name = $pet->pet_name;
        $this->type = $pet->type;
        $this->kind = $pet->kind;
        $this->birth_date = $pet->birth_date;
        $this->sex = $pet->sex;
        $this->weight = $pet->weight;
        $this->showPetDetailModal = true;
    }
    // 選択したペットの詳細モーダルを閉じる
    public function closePetDetail(){
        $this->showPetDetailModal = false;
    }

    // 選択したペットの編集モーダルを表示
    public function showPetEdit($petId){
        $this->showPetDetailModal = false;
        $this->editWork = true;

        $pet = Pets::find($petId);
        $this->pet_id = $pet->pet_id;
        $this->old_pet_image = $pet->file_path;
        $this->pet_name = $pet->pet_name;
        $this->type = $pet->type;
        $this->kind = $pet->kind;
        $this->birth_date = $pet->birth_date->toDateString();
        $this->sex = $pet->sex;
        $this->weight = $pet->weight;
        $this->showModal = true;
    }

    // 選択したペットの更新処理
    public function updatePet($petId){
        $user_id = auth()->id();
        $this->validate([
            'pet_name' => 'required',
            'type' => 'required',
            'kind' => 'required',
            'birth_date' => 'required',
            'sex' => 'required',
            'weight' => 'required',
        ]);
        if($this->pet_image){
            $image = $this->pet_image->store('public/pets');
            Pets::where('pet_id',$petId)->update([
                'user_id' => $user_id,
                'file_path' => $image,
                'pet_name' => $this->pet_name,
                'type' => $this->type,
                'kind' => $this->kind,
                'birth_date' => $this->birth_date,
                'sex' => $this->sex,
                'weight' => $this->weight,
            ]);
        }else{
            Pets::where('pet_id',$petId)->update([
                'user_id' => $user_id,
                'pet_name' => $this->pet_name,
                'type' => $this->type,
                'kind' => $this->kind,
                'birth_date' => $this->birth_date,
                'sex' => $this->sex,
                'weight' => $this->weight,
            ]);
        }
        $this->resetExcept('selectedPetId');
    }

    // 選択したペットと関連する投薬記録の削除
    public function deletePetAndMedicines($petId){
        $pet = Pets::find($petId);
        Storage::delete($pet->file_path);
        $pet->delete();
        $this->selectedPetId = "";
        $this->dispatch('pet_id',$this->selectedPetId);
    }
}
