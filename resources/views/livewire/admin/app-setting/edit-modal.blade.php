<div x-data="{ showModal: @entangle('showModal') }" @open-edit-modal.window="
        $wire.call('openModal', $event.detail.id)
    ">
    <div x-show="showModal" x-transition x-cloak class="fixed inset-0 z-50 px-3 md:px-0 overflow-y-auto">
        <!-- Overlay -->
        <div class="fixed inset-0 bg-[#111827] opacity-50 z-40"></div>

        <div class="flex items-start md:items-center justify-center min-h-full py-10 relative z-50">
            <div class="bg-[#FFFDF3] rounded-lg p-4 max-w-[300px] 2xl:max-w-[417px] mx-auto w-full text-center">
                <p class="text-lg font-bold mb-4 py-2 border-b border-[#E7E7E7]">Update App Setting</p>
                <form wire:submit.prevent="save">
                    <div class="form-item text-left mb-4">
                        <x-label for="app_label" value="App Label" required="true" />
                        <x-input type="text" id="app_label" name="app_label" wire:model="app_label"
                            class="text-base font-normal" placeholder="Enter App Label" />
                        <x-error field="app_label" />
                    </div>
                    <div class="form-item text-left mb-4">
                        <x-label for="app_version" value="App Version" required="true" />
                        <x-input type="text" id="app_version" name="app_version" wire:model="app_version"
                            class="text-base font-normal" placeholder="Enter App Version" />
                        <x-error field="app_version" />
                    </div>
                    <div class="form-item text-left mb-4">
                        <x-label for="app_force_update" value="App Force Update" />
                        <label class="inline-flex items-center me-5 cursor-pointer">
                            <input type="checkbox" value="" class="sr-only peer" wire:model="force_updates">
                            <div
                                class="relative w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-yellow-300 dark:peer-focus:ring-yellow-800 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-yellow-400 dark:peer-checked:bg-yellow-400">
                            </div>
                        </label>
                    </div>
                    <div class="form-item text-left mb-4">
                        <x-label for="app_maintainance_update" value="App Maintenance Mode" />
                        <label class="inline-flex items-center me-5 cursor-pointer">
                            <input type="checkbox" value="" class="sr-only peer" wire:model="maintenance_mode">
                            <div
                                class="relative w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-yellow-300 dark:peer-focus:ring-yellow-800 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-yellow-400 dark:peer-checked:bg-yellow-400">
                            </div>
                        </label>
                    </div>
                    <div class="grid grid-cols-2 md:gap-x-4 max-[767px]:gap-x-2">
                        <x-button type="button" wire:click="$set('showModal', false)" @click="$dispatch('close-popup')" wire:loading.attr="disabled"
                            class="bg-white border border-[#CFCFCF] font-medium text-sm lg:text-base py-2 px-4 lg:py-3.5 lg:px-6 rounded-xl cursor-pointer whitespace-nowrap">Cancel
                        </x-button>
                        <x-button wire:loading.attr="disabled"
                            class="bg-[#FFCD05] border border-[#FFCD05] font-medium text-sm lg:text-base py-2 px-4 lg:py-3.5 lg:px-6 rounded-xl whitespace-nowrap">Update
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
