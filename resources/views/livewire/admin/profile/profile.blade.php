<div class="pt-4 pb-6 px-6 h-[calc(100%-100.8px)]">

    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'My Profile', 'url' => null],
    ]" />

    <div class="rounded-xl bg-white border border-[#E7E7E7] h-[calc(100%-40px)] flex flex-col">
        <div class="flex items-center justify-between py-4 px-4 sm:px-6 border-b border-[#E7E7E7]">
            <h1 class="text-sm lg:text-lg font-bold">My Profile</h1>
            <x-link href="{{ route('admin.profile.edit') }}"
                class="bg-[#FFCD05] font-medium text-sm lg:text-base py-2 px-4 lg:py-3 lg:px-6 rounded-xl cursor-pointer whitespace-nowrap">
                Edit Profile
            </x-link>
        </div>

        <div class="px-4 sm:px-6 w-full flex-grow md:overflow-auto">
            <div
                class="pt-6 pb-8 border-b border-[#E7E7E7] flex flex-col lg:flex-row items-center lg:items-start gap-6">
                <div class="w-[120px] h-[120px] rounded-full overflow-hidden">
                    <img x-cloak src="{{ $profile_picture }}" class="w-full h-full object-cover flex-shrink-0" />
                </div>

                <form class="w-full lg:w-[550px] space-y-4">
                    <div class="w-full">
                        <x-label for="full_name" value="Full Name" required="false" class="text-left" />
                        <x-input type="text" id="full_name" value="{{ $name }}" class="pointer-events-none text-base font-normal cursor-not-allowed" />
                    </div>

                    <div class="w-full">
                        <x-label for="email" value="Email" required="false" class="text-left" />
                        <x-input type="text" id="email" value="{{ $email }}" class="pointer-events-none text-base font-normal cursor-not-allowed" />
                    </div>
                </form>
            </div>

            <div class="pt-8 pb-8 xl:pb-0">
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
