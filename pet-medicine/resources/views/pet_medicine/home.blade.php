<x-app-layout>
  <x-slot name="header">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        ペットお薬手帳
      </h2>
      <h1 class="text-sm text-gray-600 leading-tight">
        大切なマイペットの投薬記録を管理しましょう
      </h1>
  </x-slot>

  <body>
  <div x-data="{ activeTab: 'buttonA' }" class="mx-auto px-6">
    <!-- tabリストエリア -->
    <div role="tablist" aria-orientation="horizontal" data-slot="tabs-list"
    class="mt-2 bg-muted border text-muted-foreground px-1 h-12 items-center justify-center rounded-2xl grid w-full grid-cols-2 mb-6"
    tabindex="0" data-orientation="horizontal" style="outline: none;">
      <button
        x-on:click="activeTab = 'buttonA'"
        :class="activeTab === 'buttonA' ? 'bg-white text-black' : 'bg-muted text-black'"
        class="w-full py-2 font-bold text-center rounded-2xl"
        role="tab"
        aria-controls="buttonA"
        :aria-selected="activeTab === 'buttonA'">
        マイペット一覧
      </button>
      <button
        x-on:click="activeTab = 'buttonB'"
        :class="activeTab === 'buttonB' ? 'bg-white text-black' : 'bg-muted text-black'"
        class="w-full py-2 font-bold text-center rounded-2xl"
        role="tab"
        aria-controls="buttonB"
        :aria-selected="activeTab === 'buttonB'">
        投薬記録
      </button>
    </div>

    <!-- tabパネルエリア -->
    <div role="tabpanel" class="mt-4" id="buttonA" x-show="activeTab === 'buttonA'">
      @livewire('PetsIndex')
    </div>
    <div role="tabpanel" class="mt-4" id="buttonB" x-show="activeTab === 'buttonB'">
      @livewire('MedicinesIndex')
    </div>
  </div>
  </body>
</x-app-layout>