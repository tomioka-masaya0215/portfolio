<div x-data="{ activeTab: 'PetsIndex' }" class="mx-auto px-6">
        <!-- tabリストエリア -->
        <div role="tablist" aria-orientation="horizontal" data-slot="tabs-list"
        class="mt-2 bg-muted border text-muted-foreground px-1 h-12 items-center justify-center rounded-2xl grid w-full grid-cols-2 mb-6"
        tabindex="0" data-orientation="horizontal" style="outline: none;">
          <button
            x-on:click="activeTab = 'PetsIndex'"
            :class="activeTab === 'PetsIndex' ? 'bg-white text-black' : 'bg-muted text-black'"
            class="w-full py-2 font-bold text-center rounded-2xl"
            role="tab"
            aria-controls="PetsIndex"
            :aria-selected="activeTab === 'PetsIndex'">
            マイペット一覧
          </button>
          @if($receivedPetId != "")
          <button
            x-on:click="activeTab = 'MedicinesIndex'"
            :class="activeTab === 'MedicinesIndex' ? 'bg-white text-black' : 'bg-muted text-black'"
            class="w-full py-2 font-bold text-center rounded-2xl"
            role="tab"
            aria-controls="MedicinesIndex"
            :aria-selected="activeTab === 'MedicinesIndex'" wire:click="sendPetId({{$receivedPetId}})">
            投薬記録
          </button>
          @endif
        </div>
        <!-- tabパネルエリア -->
        <div role="tabpanel" class="mt-4" id="petsIndex" x-show="activeTab === 'PetsIndex'">
          @livewire('PetsIndex')
        </div>
        <div role="tabpanel" class="mt-4" id="medicinesIndex" x-show="activeTab === 'MedicinesIndex'">
          @livewire('MedicinesIndex', ['receivedPetIdFromParent' => $receivedPetId])
        </div>
</div>
