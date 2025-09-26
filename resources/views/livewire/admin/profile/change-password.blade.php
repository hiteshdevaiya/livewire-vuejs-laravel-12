<div class="pt-4 pb-6 px-6 h-[calc(100%-100.8px)]">

    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'My Profile', 'url' => route('admin.profile')],
        ['label' => 'Change Password', 'url' => null],
    ]" />

    <div class="rounded-xl bg-white border border-[#E7E7E7] h-[calc(100%-40px)] flex flex-col">
        <div class="flex items-center justify-between py-4 px-6 border-b border-[#E7E7E7]">
            <h1 class="text-lg font-bold">Change Password</h1>
        </div>
        <div wire:submit.prevent="change" class="px-6 sm:px-6 w-full flex-grow overflow-auto">
            <div class="pt-6 pb-[30px] md:w-[504px] mx-auto">
                <form class="space-y-5">
                    <div class="text-left w-full" x-data="{ show: false }">
                        <x-label for="current_password" value="Current Password" required="true" />
                        <div class="relative">
                            <x-input x-bind:type="show ? 'text' : 'password'" id="current_password" name="current_password"
                                model="current_password" placeholder="Enter Current Password" @keydown.space.prevent maxlength="15" />
                            <x-password-toggle class="absolute right-3.5 bottom-[18px]" />
                        </div>
                        <x-error field="current_password" />
                    </div>
                    <div class="text-left w-full" x-data="{ show: false }">
                        <x-label for="new_password" value="New Password" required="true" />
                        <div class="relative">
                            <x-input x-bind:type="show ? 'text' : 'password'" id="new_password" name="new_password"
                                model="new_password" placeholder="Enter New Password" @keydown.space.prevent maxlength="15" />
                            <x-password-toggle class="absolute right-3.5 bottom-[18px]" />
                        </div>
                        <x-error field="new_password" />
                    </div>
                    <div class="text-left w-full" x-data="{ show: false }">
                        <x-label for="new_password_confirmation" value="Confirm New Password" required="true" />
                        <div class="relative">
                            <x-input x-bind:type="show ? 'text' : 'password'" id="new_password_confirmation"
                                name="new_password_confirmation" model="new_password_confirmation"
                                placeholder="Enter Confirm New Password" @keydown.space.prevent maxlength="15" />
                            <x-password-toggle class="absolute right-3.5 bottom-[18px]" />
                        </div>
                        <x-error field="new_password_confirmation" />
                    </div>
                    <x-button class="w-full bg-[#FFCD05] font-medium text-base py-3.5 rounded-xl block cursor-pointer">
                        Update Password
                    </x-button>
                </form>
            </div>
        </div>
    </div>
</div>
