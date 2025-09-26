<div class="pt-4 pb-6 px-6 h-[calc(100%-100.8px)]">
    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'My Profile', 'url' => route('admin.profile')],
        ['label' => 'Edit Profile', 'url' => null],
    ]" />

    <div class="rounded-xl bg-white border border-[#E7E7E7] h-[calc(100%-40px)] flex flex-col">
        <form wire:submit.prevent="updateProfile" x-data x-cloak>
        <div class="flex items-center justify-between py-4 px-6 border-b border-[#E7E7E7]">
            <h1 class="text-sm lg:text-lg font-bold">Edit Profile</h1>
            <x-button  wire:loading.attr="disabled"
                        wire:target="profile_picture"
                class="bg-[#FFCD05] font-medium text-sm lg:text-base py-2 px-6 lg:py-3.5 lg:px-14 rounded-xl block cursor-pointer">Save
            </x-button>
        </div>
        <div class="px-6 sm:px-6 w-full flex-grow overflow-auto">
            <div class="pt-6 py-[30px] border-b border-[#E7E7E7]" x-cloak
                    x-data="{ uploading: false }"
                    x-on:livewire-upload-start="uploading = true"
                    x-on:livewire-upload-finish="uploading = false"
                    x-on:livewire-upload-error="uploading = false">
                <div class="flex flex-col lg:flex-row items-center lg:items-start">
                    <div class="mr-0 md:mr-9 flex flex-col items-center mb-3 lg:mb-0">
                        <div class="w-[120px] h-[120px] rounded-full overflow-hidden mb-2"
                            :class="{ 'uploading-state': uploading }">
                            <img src="{{ $this->profile_preview }}" alt="Profile Preview"
                                class="w-full h-full object-cover" />
                        </div>

                        <div class="flex items-center space-x-4">
                            <input type="file" id="imageUpload"
                                 accept="{{ config('media-library.allowed_extensions_html') }}"
                                class="hidden" x-ref="fileInput" wire:model="profile_picture" />
                            <label for="imageUpload" class="bg-white font-medium text-sm xl:text-base py-2 px-4 xl:px-6 border border-[#CFCFCF] rounded-xl block cursor-pointer leading-[normal]">
                                    Upload Photo
                                </label>
                        </div>
                        <x-error field="profile_picture" />
                    </div>
                    <div class="space-y-4 w-full lg:w-[350px] xl:w-[550px]">
                        <div class="text-left relative w-full mb-5">
                            <x-label for="name" value="Full Name" required="true" />
                            <x-input type="text" id="name" name="name" wire:model="name"
                                class="text-base font-normal" placeholder="Enter Full Name" />
                            <x-error field="name" />
                        </div>
                        <div class="text-left w-full">
                            <x-label for="email" value="Email" required="true" />
                            <x-input type="text" id="email" name="email" wire:model="email"
                                class="text-base font-normal" placeholder="Enter Your Email" />
                            <x-error field="email" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-[30px] pb-8 xl:pb-0">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="w-full sm:w-3/4">
                        <p class="text-sm lg:text-xl font-bold mb-2">Change Password</p>
                        <p class="text-sm lg:text-base text-[#707070]">You can change your password here to ensure your
                            account stays secure and protected.</p>
                    </div>
                    <x-link href="{{ route('admin.profile.change-password') }}"
                        class="bg-white font-medium text-sm lg:text-base py-2 px-4 lg:py-3 lg:px-8 sm:px-11 border border-[#CFCFCF] rounded-xl cursor-pointer whitespace-nowrap leading-normal">
                        Change Password
                    </x-link>
                </div>
            </div>
        </div>
    </div>
</div>
