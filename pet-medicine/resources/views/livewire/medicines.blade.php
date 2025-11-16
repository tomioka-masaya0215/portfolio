<div>
    <button wire:click="openModal" type="button" class="w-full py-2 font-bold text-center border bg-black text-white rounded-2xl hover:bg-blue-700">
        ＋　投薬記録を追加
    </button>
    <div class="mt-2 flex justify-center items-center p-8 border text-gray-400 font-bold rounded-2xl">
        @if(true)
        <p>投薬記録が登録されていません。投薬記録を追加しましょう。</p>
        @endif
    </div>

    <!-- ボタン押下時に登録モーダルを表示 -->
    @if($showModal)
        <div class="fixed z-10 inset-0 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900">
                            投薬記録登録画面
                        </h3>
                        <div class="mt-2">
                            <form method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="medicine_name" class="font-semibold mt-2">薬名</label>
                                        <x-input-error :messages="$errors->get('medicine_name')" class="mt-1" />
                                        <input type="text" wire:model="medicine_name" name="medicine_name" class="w-auto py-2 border border-gray-300 rounded-md" id="medicine_name" value="{{old('medicine_name')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="hospital_name" class="font-semibold mt-2">動物病院名</label>
                                        <x-input-error :messages="$errors->get('hospital_name')" class="mt-1" />
                                        <input type="text" wire:model="hospital_name" name="hospital_name" class="w-auto py-2 border border-gray-300 rounded-md" id="hospital_name" value="{{old('hospital_name')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="dose" class="font-semibold mt-2">用量</label>
                                        <x-input-error :messages="$errors->get('dose')" class="mt-1" />
                                        <input type="text" wire:model="dose" name="dose" class="w-auto py-2 border border-gray-300 rounded-md" id="dose" value="{{old('dose')}}" placeholder="例:1錠">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="dosing_freq" class="font-semibold mt-1">服用頻度</label>
                                        <x-input-error :messages="$errors->get('dosing_freq')" class="mt-1" />
                                        <select name="dosing_freq" wire:model="dosing_freq" class="w-auto py-2 border border-gray-300 rounded-md">
                                            <option value="1日1回" selected>1日1回</option>
                                            <option value="1日2回">1日2回</option>
                                            <option value="1日3回">1日3回</option>
                                            <option value="2日に1回">2日に1回</option>
                                            <option value="週に1回">週に1回</option>
                                            <option value="その他">その他</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="usage" class="font-semibold mt-1">用法</label>
                                        <x-input-error :messages="$errors->get('usage')" class="mt-1" />
                                        <select name="usage" wire:model="usage" class="w-auto py-2 border border-gray-300 rounded-md">
                                            <option value="朝食後" selected>朝食後</option>
                                            <option value="昼食後">昼食後</option>
                                            <option value="夕食後">夕食後</option>
                                            <option value="朝・夕食後">朝・夕食後</option>
                                            <option value="毎食後">毎食後</option>
                                            <option value="食前">食前</option>
                                            <option value="食間">食間</option>
                                            <option value="就寝前">就寝前</option>
                                            <option value="その他">その他</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="medic_start_date" class="font-semibold mt-1">服用開始日</label>
                                        <x-input-error :messages="$errors->get('medic_start_date')" class="mt-2" />
                                        <input type="date" wire:model="medic_start_date" name="medic_start_date" class="w-auto py-2 border border-gray-300 rounded-md" id="medic_start_date" value="{{old('medic_start_date')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="medic_end_date" class="font-semibold mt-1">服用終了日</label>
                                        <x-input-error :messages="$errors->get('medic_end_date')" class="mt-2" />
                                        <input type="date" wire:model="medic_end_date" name="medic_end_date" class="w-auto py-2 border border-gray-300 rounded-md" id="medic_end_date" value="{{old('medic_end_date')}}">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="memo" class="font-semibold mt-1">メモ</label>
                                        <x-input-error :messages="$errors->get('memo')" class="mt-2" />
                                        <textarea name="memo" id="memo" cols="3" rows="3" wire:model="memo" class="w-auto py-2 border border-gray-300 rounded-md" placeholder="獣医師の指示や副作用などの注意事項">{{old('memo')}}</textarea>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <div class="w-full flex flex-col">
                                        <label for="medicine_image" class="font-semibold mt-1">お薬の写真（処方箋など）</label>
                                        <x-input-error :messages="$errors->get('medicine_image')" class="mt-2" />
                                        @if($medicine_image)
                                        <img src="{{ $medicine_image->temporaryUrl() }}" alt="" class="w-48">
                                        @endif
                                        <input type="file" wire:model="medicine_image" data-slot="input" name="medicine_image" class="w-auto py-2 px-3 border border-gray-300 rounded-md" id="medicine_image" value="{{old('medicine_image')}}">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse grid-cols-2">
                        <button wire:click="submitModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-blue-500 text-base font-medium text-white">
                            登録
                        </button>
                        <button wire:click="closeModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700">
                            閉じる
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
