<div x-data="{ showModal: @entangle('showModal') }" @open-edit-modal.window="
        $wire.call('openModal', $event.detail.id)
    ">
    <div x-show="showModal" x-transition x-cloak class="fixed inset-0 z-50 px-3 md:px-0 overflow-y-auto">
        <!-- Overlay -->
        <div class="fixed inset-0 bg-[#111827] opacity-50 z-40"></div>

        <div class="flex items-start md:items-center justify-center min-h-full py-10 relative z-50">
            <div class="bg-[#FFFDF3] rounded-lg p-4 max-w-[300px] 2xl:max-w-[417px] mx-auto w-full text-center">
                <p class="text-lg font-bold mb-4 py-2 border-b border-[#E7E7E7]">Update App Variable</p>
                <form wire:submit.prevent="save">
                    <div class="form-item text-left mb-4">
                        <x-label for="title" value="Title" required="true" />
                        <x-input type="text" id="title" name="title" wire:model="title"
                            class="text-base font-normal" placeholder="Enter App Label" />
                        <x-error field="title" />
                    </div>
                    <div class="form-item text-left mb-4">
                        <x-label for="value" value="Value" required="true" />
                        <x-input type="text" id="value" name="value" wire:model="value"
                            class="text-base font-normal" placeholder="Enter App Version" />
                        <x-error field="value" />
                    </div>
                    <div class="form-item text-left mb-4">
                        <x-label for="description" value="Description" required="true" />
                        <x-input type="text" id="description" name="description" wire:model="description"
                            class="text-base font-normal" placeholder="Enter App Version" />
                        <x-error field="description" />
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
