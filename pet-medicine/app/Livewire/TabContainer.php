<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Pets;

class TabContainer extends Component
{

    public $receivedPetId;
    protected $listeners = ['pet_id' => 'handleChildEvent'];

    #[On('pet_id')] // 'pet_id' イベントをリッスン
    public function handleChildEvent($pet_id)
    {
        //dd($pet_id);
        if($pet_id != ""){
            $this->receivedPetId = $pet_id; // ペット一覧で受け取ったpet情報をプロパティに格納
        }else{
            $this->receivedPetId = "";
        }
        $this->dispatch('$refresh');
    }

    // 投薬記録タブにpet情報をdispatch
    public function sendPetId($receivedPetId){
        $this->dispatch('pet_id',$receivedPetId);
    }

    public function render()
    {
        return view('livewire.tab-container',[$this->receivedPetId]);
    }
}
