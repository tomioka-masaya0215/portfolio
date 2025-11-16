<div>
    <button wire:click="openModal" type="button" class="w-full py-2 font-bold text-center border bg-black text-white rounded-2xl hover:bg-blue-700">
        ＋ ペットを追加
    </button>
    
    <div class="mt-4 justify-center grid grid-cols-2 items-center p-8 border text-gray-400 font-bold rounded-2xl">
        <!-- ペット表示 -->
        @if($pets->count()===0)
        <p>ペットが登録されていません。ペットを追加から登録しましょう。</p>
        @endif
        @foreach($pets as $pet)
        <div class="mx-2 mt-2 mb-2 p-4 bg-white rounded-2xl">
            <div class="flex">
                <img class="w-14 h-12 rounded-full" src="{{ Storage::url($pet->file_path) }}">
                <h1 class="p-4 text-lg font-semibold">
                    <a href="" class="text-blue-600">
                        {{$pet->pet_name}}
                    </a>
                </h1>
            </div>
            <hr class="w-full">
            <p class="mt-4 p-4">
                {{$pet->kind}}
            </p>
            <div class="p-4 text-sm font-semibold">
                <p>
                    {{$pet->sex}} / {{$pet->weight}}kg
                </p>
            </div>
        </div>
        @endforeach
        <div class="mb-4">
            {{$pets->links()}}
        </div>
    </div>

    <!-- ボタン押下時に登録モーダルを表示 -->
    @if($showModal)
        <div class="fixed z-10 inset-0 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900">
                            ペット登録画面
                        </h3>
                        <div class="mt-2">
                            <form method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="pet_image" class="font-semibold mt-2">ペットの写真</label>
                                        <x-input-error :messages="$errors->get('pet_image')" class="mt-2" />
                                        @if($pet_image)
                                        <img src="{{ $pet_image->temporaryUrl() }}" alt="" class="w-48">
                                        @endif
                                        <input type="file" wire:model="pet_image" data-slot="input" name="pet_image" class="w-auto py-2 px-3 border border-gray-300 rounded-md" id="pet_image" value="{{old('pet_image')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="pet_name" class="font-semibold mt-2">ペットの名前</label>
                                        <x-input-error :messages="$errors->get('pet_name')" class="mt-2" />
                                        <input type="text" wire:model="pet_name" name="pet_name" class="w-auto py-2 border border-gray-300 rounded-md" id="pet_name" value="{{old('pet_name')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="type" class="font-semibold mt-2">種類</label>
                                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                                        <select name="type" wire:model="type" class="w-auto py-2 border border-gray-300 rounded-md">
                                            <option value="犬" selected>犬</option>
                                            <option value="猫">猫</option>
                                            <option value="うさぎ">うさぎ</option>
                                            <option value="鳥">鳥</option>
                                            <option value="その他">その他</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="kind" class="font-semibold mt-2">品種</label>
                                        <x-input-error :messages="$errors->get('kind')" class="mt-2" />
                                        <input type="text" wire:model="kind" name="kind" class="w-auto py-2 border border-gray-300 rounded-md" id="kind" value="{{old('kind')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="birth_date" class="font-semibold mt-2">生年月日</label>
                                        <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
                                        <input type="date" wire:model="birth_date" name="birth_date" class="w-auto py-2 border border-gray-300 rounded-md" id="birth_date" value="{{old('birth_date')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="sex" class="font-semibold mt-2">性別</label>
                                        <x-input-error :messages="$errors->get('sex')" class="mt-2" />
                                        <select name="sex" wire:model="sex" class="w-auto py-2 border border-gray-300 rounded-md">
                                            <option value="オス" selected>オス</option>
                                            <option value="メス">メス</option>
                                            <option value="不明">不明</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="weight" class="font-semibold mt-2">体重</label>
                                        <x-input-error :messages="$errors->get('weight')" class="mt-2" />
                                        <input type="number" wire:model="weight" name="weight" class="w-auto py-2 border border-gray-300 rounded-md" id="weight" value="{{old('weight')}}">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 sm:flex sm:flex-row-reverse grid-cols-2">
                        <button wire:click="submitModal" type="button" class="mx-2 mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-blue-500 text-base font-medium text-white">
                            登録
                        </button>
                        <button wire:click="closeModal" type="button" class="mx-2 mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700">
                            閉じる
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
