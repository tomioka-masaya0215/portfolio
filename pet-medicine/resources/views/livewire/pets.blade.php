<div>
    <button wire:click="openModal" type="button" class="w-full py-2 font-bold text-center border bg-black text-white rounded-2xl hover:bg-blue-700">
        ＋ ペットを追加
    </button>

    <div class="mt-4 justify-center items-center grid grid-cols-1 md:grid-cols-2 p-8 border text-gray-600 font-bold rounded-2xl">
        <!-- ペット表示 -->
        @if($pets->count()===0)
        <p>ペットが登録されていません。ペットを追加から登録しましょう。</p>
        @endif
        @foreach($pets as $pet)
        <div wire:click="onSelected({{$pet->pet_id}})"
            class="p-4 transition-all hover:shadow-lg cursor-pointer rounded-xl border mx-2 mb-4
            @if($selectedPetId === $pet->pet_id)
            ring-4 ring-blue-500 bg-blue-50 border-blue-500
            @else
            bg-white
            @endif">
            <div class="hidden">
                {{$pet->pet_id}}
              </div>
              <div class="flex p-2">
                <img class="w-12 h-12 rounded-full" src="{{ Storage::url($pet->file_path) }}">
                <h1 class="p-4 text-lg font-semibold text-black">
                    {{$pet->pet_name}}
                </h1>
                <!-- 選択中バッジ -->
                @if($selectedPetId === $pet->pet_id)
                <span class="mt-4 h-6 bg-blue-500 text-white text-xs px-2 py-1 rounded flex-shrink-0">
                    選択中
                </span>
                @endif
                <div class="ml-auto">
                    <button wire:click="showPetDetail({{ $pet->pet_id }})" class="mt-4 h-6 bg-green-600 text-white text-xs px-2 py-1 rounded flex-shrink-0">詳細</button>
                </div>
            </div>
            <hr class="w-full">
            <p class="p-2 mt-2 text-sm">
                {{$pet->kind}}
            </p>
            <div class="p-2 text-sm font-semibold">
                <p>
                    {{$pet->sex}} ・ {{$pet->weight}}kg
                </p>
            </div>
            <!-- withCount で取得した件数を表示 -->
            <div class="p-2 flex items-center gap-4 text-sm text-gray-500">
                <!-- 年齢を表示 -->
                <div class="flex items-center gap-1">
                    <span>🗓️</span>
                    <span>{{ \Carbon\Carbon::parse($pet->birth_date)->age }}歳</span>
                </div>
                <div class="flex items-center gap-1">
                    <span>💊</span>
                    <span>{{ $pet->medicines_count }}件の投薬記録</span>
                </div>
                <button wire:click="deletePetAndMedicines({{ $pet->pet_id }})" wire:confirm="本当に削除してよろしいですか？関連する投薬記録も削除されます。" class="ml-auto h-6 bg-red-600 text-white text-xs px-2 py-1 rounded flex-shrink-0">削除</button>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mb-4">
        {{$pets->links()}}
    </div>

    <!-- ボタン押下時に登録モーダルを表示 -->
    @if($showModal)
        <div class="fixed z-10 inset-0 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- モーダル表示時に背景をグレーアウト -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        @if($editWork)
                            <h3 class="text-lg leading-6 font-bold text-gray-900">ペット編集画面</h3>
                        @else
                            <h3 class="text-lg leading-6 font-bold text-gray-900">ペット登録画面</h3>
                        @endif
                        <div class="mt-2">
                            <form method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="pet_image" class="font-semibold mt-2">ペットの写真</label>
                                        <x-input-error :messages="$errors->get('pet_image')" class="mt-2" />
                                        @if($pet_image)
                                            <img src="{{ $pet_image->temporaryUrl() }}" alt="" class="w-48">
                                        @else
                                            @if($old_pet_image)
                                                <img src="{{ Storage::url($old_pet_image) }}" alt="" class="w-48">
                                            @endif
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
                                        <input type="date" wire:model="birth_date" name="birth_date" class="w-auto py-2 border border-gray-300 rounded-md" id="birth_date" value="{{ old('birth_date') }}">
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
                        @if($editWork)
                        <button wire:click="updatePet({{$pet_id}})" type="button" class="mx-2 mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-blue-500 text-base font-medium text-white">
                            更新
                        </button>
                        @else
                        <button wire:click="submitModal" type="button" class="mx-2 mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-blue-500 text-base font-medium text-white">
                            登録
                        </button>
                        @endif
                        <button wire:click="closeModal" type="button" class="mx-2 mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700">
                            閉じる
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($showPetDetailModal)
        <div class="fixed z-10 inset-0 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- モーダル表示時に背景をグレーアウト -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900">
                            ペット詳細画面
                        </h3>
                        <div class="mt-2">
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="pet_image" class="font-semibold mt-2">ペットの写真</label>
                                        @if($pet_image)
                                        <img src="{{ Storage::url($pet_image) }}" alt="" class="w-48">
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="pet_name" class="font-semibold mt-2">ペットの名前</label>
                                        <p>{{$pet_name}}</p>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="type" class="font-semibold mt-2">種類</label>
                                        <p>{{$type}}</p>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="kind" class="font-semibold mt-2">品種</label>
                                        <p>{{$kind}}</p>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="birth_date" class="font-semibold mt-2">生年月日</label>
                                        <p>{{$birth_date->format('Y年m月d日')}}</p>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="sex" class="font-semibold mt-2">性別</label>
                                        <p>{{$sex}}</p>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="weight" class="font-semibold mt-2">体重</label>
                                        <p>{{$weight}}kg</p>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 sm:flex sm:flex-row-reverse grid-cols-2">
                        <button wire:click="showPetEdit({{$pet_id}})" type="button" class="mx-2 mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-blue-500 text-base font-medium text-white">
                            編集
                        </button>
                        <button wire:click="closePetDetail" type="button" class="mx-2 mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700">
                            閉じる
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
