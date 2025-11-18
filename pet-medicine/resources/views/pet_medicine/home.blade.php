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
    @livewire('TabContainer')
  </body>
</x-app-layout>