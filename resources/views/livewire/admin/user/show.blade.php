<div class="pt-4 pb-6 px-6 max-[767px]:px-4 h-[calc(100%-100.8px)] outer-tabs flex-1 overflow-y-auto"
    x-data="{
        dealModal: false,
        dealSuccessModal: false,
        selectedDeal: {
            qrNumber: '',
            qrImage: ''
        },
        openModal(qrNumber, qrImage) {
            this.selectedDeal.qrNumber = qrNumber;
            this.selectedDeal.qrImage = qrImage;
            this.dealModal = true;
        }
    }">

    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'User Management', 'url' => route('admin.user.index')],
        ['label' => $user->custom_id, 'url' => null],
    ]" />

    <div class="border border-[#E7E7E7] rounded-xl bg-white overflow-y-auto mb-2">
        <div class="border-b border-[#E7E7E7] py-2 px-4 flex items-center">
            <a href="{{ route('admin.user.index') }}" wire:navigate class="flex items-center">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"
                    class="mr-2">
                    <path d="M12.5 5L7.5 10L12.5 15" stroke="#292929" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <span class="text-lg font-bold mr-2">{{ $user->custom_id }}</span>
            </a>
        </div>
    </div>
    <div class="grid grid-cols-1 xl:grid-cols-[33%_auto] min-[1600px]:grid-cols-[43%_auto] gap-x-6 w-full">
        <div class="w-full">
            <div class="bg-white rounded-xl p-3 border border-[#E7E7E7] w-full mb-5">
                <div class="flex justify-between">
                    <div class="flex max-sm:flex-col max-sm:justify-center items-center">
                        <x-img url="{{ $user->profile_picture }}" width="80" height="80" class="w-[80px] h-[80px] object-cover rounded-lg max-sm:mb-2" />
                        <div class="ml-3">
                            <p class="text-[#707070] text-sm mb-1 font-medium uppercase">{{ $user->custom_id }}</p>
                            <p class="text-sm 2xl:text-lg font-medium">
                                <div class="flex items-center gap-x-2">
                                    <div class="text-sm 2xl:text-lg font-medium">{{ $user->name }}</div>
                                    @if($user->is_verified)
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.7489 2.44982C11.4389 1.85982 12.5689 1.85982 13.2689 2.44982L14.8489 3.80982C15.1489 4.06982 15.7089 4.27982 16.1089 4.27982H17.8089C18.8689 4.27982 19.7389 5.14982 19.7389 6.20982V7.90982C19.7389 8.29982 19.9489 8.86982 20.2089 9.16983L21.5689 10.7498C22.1589 11.4398 22.1589 12.5698 21.5689 13.2698L20.2089 14.8498C19.9489 15.1498 19.7389 15.7098 19.7389 16.1098V17.8098C19.7389 18.8698 18.8689 19.7398 17.8089 19.7398H16.1089C15.7189 19.7398 15.1489 19.9498 14.8489 20.2098L13.2689 21.5698C12.5789 22.1598 11.4489 22.1598 10.7489 21.5698L9.16891 20.2098C8.86891 19.9498 8.30891 19.7398 7.90891 19.7398H6.17891C5.11891 19.7398 4.24891 18.8698 4.24891 17.8098V16.0998C4.24891 15.7098 4.03891 15.1498 3.78891 14.8498L2.43891 13.2598C1.85891 12.5698 1.85891 11.4498 2.43891 10.7598L3.78891 9.16983C4.03891 8.86982 4.24891 8.30982 4.24891 7.91982V6.19982C4.24891 5.13982 5.11891 4.26982 6.17891 4.26982H7.90891C8.29891 4.26982 8.86891 4.05982 9.16891 3.79982L10.7489 2.44982Z" fill="#28A745" stroke="#06BA66" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.37891 12.0001L10.7889 14.4201L15.6189 9.58008" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @else
                                        <svg width="23" height="24" viewBox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.3025 2.84789C10.9637 2.28247 12.0467 2.28247 12.7175 2.84789L14.2317 4.15122C14.5192 4.40039 15.0558 4.60164 15.4392 4.60164H17.0683C18.0842 4.60164 18.9179 5.43539 18.9179 6.45122V8.08039C18.9179 8.45414 19.1192 9.00039 19.3683 9.28789L20.6717 10.8021C21.2371 11.4633 21.2371 12.5462 20.6717 13.2171L19.3683 14.7312C19.1192 15.0187 18.9179 15.5554 18.9179 15.9387V17.5679C18.9179 18.5837 18.0842 19.4175 17.0683 19.4175H15.4392C15.0654 19.4175 14.5192 19.6187 14.2317 19.8679L12.7175 21.1712C12.0563 21.7366 10.9733 21.7366 10.3025 21.1712L8.78833 19.8679C8.50083 19.6187 7.96417 19.4175 7.58083 19.4175H5.92292C4.90708 19.4175 4.07333 18.5837 4.07333 17.5679V15.9291C4.07333 15.5554 3.87208 15.0187 3.6325 14.7312L2.33875 13.2075C1.78292 12.5462 1.78292 11.4729 2.33875 10.8116L3.6325 9.28789C3.87208 9.00039 4.07333 8.46372 4.07333 8.08997V6.44164C4.07333 5.42581 4.90708 4.59206 5.92292 4.59206H7.58083C7.95458 4.59206 8.50083 4.39081 8.78833 4.14164L10.3025 2.84789Z" fill="#CFCFCF" stroke="#CFCFCF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.03125 11.9998L10.3408 14.319L14.9696 9.68066" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </div>
                            </p>
                            <p class="text-[#707070] text-sm mb-1 font-medium uppercase">{{ $user->full_phone }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full">
                <div class="flex items-center space-x-4 mb-4">
                    <a href="{{ route('admin.user.edit', $user->id) }}" wire:navigate
                        class="bg-[#FFFFFF] border border-[#FFCD05] font-medium text-sm lg:text-base py-2 px-4 lg:py-3 lg:px-6 rounded-xl cursor-pointer whitespace-nowrap w-1/2 text-center">Edit
                        Profile</a>
                    <button type="button" @click="$dispatch('open-popup')"
                        onclick="window.dispatchEvent(new CustomEvent('show-delete', { detail: { id: {{ $user->id }}, module: 'user' } }))"
                        class="bg-[#FFFFFF] border border-[##EC1A1A] font-medium text-sm lg:text-base py-2 px-4 lg:py-3 lg:px-6 rounded-xl cursor-pointer whitespace-nowrap w-1/2 text-[#EC1A1A]">Delete
                        Account</button>
                </div>
            </div>
        </div>
        <div class="bg-white border border-[#E7E7E7] rounded-2xl max-[1024px]:w-full p-4 inner-tabs overflow-hidden"
            x-data="{
                activeTab: 'my-address',
                init() {
                    const tabParam = new URLSearchParams(window.location.search).get('t');
                    if (tabParam) this.activeTab = tabParam;
                }
            }" x-init="init()">
            <div class="w-full max-w-full overflow-x-auto border-b border-[#E7E7E7] mb-4">
                <div class="grid grid-flow-col auto-cols-fr min-w-max gap-2">
                    <button @click="activeTab = 'my-address'" :class="activeTab === 'my-address' ? 'active' : ''"
                        class="inner-tab-btn text-[#707070] text-base font-medium py-[12px] xl:py-[17px] px-4 border-b-2 border-white [&.active]:text-[#292929] [&.active]:border-[#FFCD05] hover:text-[#292929] hover:border-[#FFCD05] transition-all duration-300 ease cursor-pointer"
                        data-tab="inner-tab-a">
                        My Address
                    </button>
                    <button @click="activeTab = 'my-documents'" :class="activeTab === 'my-documents' ? 'active' : ''"
                        class="inner-tab-btn text-[#707070] text-base font-medium py-[12px] xl:py-[17px] px-4 border-b-2 border-white [&.active]:text-[#292929] [&.active]:border-[#FFCD05] hover:text-[#292929] hover:border-[#FFCD05] transition-all duration-300 ease cursor-pointer"
                        data-tab="inner-tab-a">
                        Documents
                    </button>
                </div>
            </div>
            <div class="user-result">
                <div id="my-address-tab" x-show="activeTab === 'my-address'">
                    <div class="grid lg:grid-cols-3 sm:grid-cols-2 grid-cols-1 2xl:gap-6 md:gap-4 gap-3">
                        @forelse ($user->addresses as $address)
                            <div class="col-span-1">
                                <div
                                    class="border border-[#E7E7E7] py-3.5 px-3 rounded-xl h-full flex flex-col justify-between">
                                    <div class="flex flex-row gap-2 xl:pb-4 pb-3">
                                        @if ($address->type === 'home')
                                            <svg class="lg:min-w-5 min-w-4 lg:w-5 w-4 lg:h-5 h-4" width="18"
                                                height="19" viewBox="0 0 18 19" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M6.5 17.3331L6.50233 13.166C6.50258 12.706 6.87561 12.3331 7.33567 12.3331H10.6667C11.1269 12.3331 11.5 12.7062 11.5 13.1665V17.3331M1.5 15.6665V7.38729C1.5 6.87681 1.73395 6.39448 2.13485 6.07844L7.96817 1.47987C8.57333 1.0028 9.42667 1.0028 10.0318 1.47987L15.8652 6.07844C16.2661 6.39448 16.5 6.87682 16.5 7.38729V15.6665C16.5 16.587 15.7538 17.3331 14.8333 17.3331H3.16667C2.24619 17.3331 1.5 16.587 1.5 15.6665Z"
                                                    stroke="#414141" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        @else
                                            <svg class="lg:min-w-5 min-w-4 lg:w-5 w-4 lg:h-5 h-4" width="21"
                                                height="20" viewBox="0 0 21 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M12 18.3332V6.6665C12 4.30948 12 3.13097 11.2677 2.39874C10.5355 1.6665 9.357 1.6665 7 1.6665C4.64297 1.6665 3.46447 1.6665 2.73223 2.39874C2 3.13097 2 4.30948 2 6.6665V13.3332C2 15.6902 2 16.8687 2.73223 17.6009C3.46447 18.3332 4.64297 18.3332 7 18.3332H12Z"
                                                    stroke="#414141" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M5.7513 9.16683H4.91797M9.08464 9.16683H8.2513M5.7513 5.8335H4.91797M5.7513 12.5002H4.91797M9.08464 5.8335H8.2513M9.08464 12.5002H8.2513"
                                                    stroke="#414141" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M15.7513 12.4998H14.918M15.7513 9.1665H14.918"
                                                    stroke="#414141" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M15.3333 6.6665H12V18.3332H15.3333C16.9047 18.3332 17.6903 18.3332 18.1785 17.845C18.6667 17.3568 18.6667 16.5712 18.6667 14.9998V9.99984C18.6667 8.4285 18.6667 7.64281 18.1785 7.15466C17.6903 6.6665 16.9047 6.6665 15.3333 6.6665Z"
                                                    stroke="#414141" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        @endif
                                        <p class="text-[#292929] font-normal lg:text-base/5 text-sm/4.5">
                                            {{ $address->full_address }}</p>
                                    </div>
                                    <div class="flex items-center 2xl:space-x-4 space-x-3">
                                        <x-button type="button"
                                            @click="$dispatch('open-popup')"
                                            onclick="window.dispatchEvent(new CustomEvent('show-delete', { detail: { id: {{ $address->id }}, action: 'deleteAddress', module: 'address' } }))"
                                            class="bg-[#FFFFFF] border border-[#CFCFCF] font-medium text-sm lg:text-base py-2 px-3 lg:py-2.5 rounded-xl cursor-pointer whitespace-nowrap w-1/2 text-[#292929]">
                                            Delete
                                        </x-button>
                                        <a href="{{ route('admin.user.address.edit', $address->id) }}" wire:navigate
                                            class="bg-[#FFFFFF] border border-[#CFCFCF] font-medium text-sm lg:text-base py-2 px-3 lg:py-2.5 rounded-xl cursor-pointer whitespace-nowrap w-1/2 text-[#292929] text-center">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <x-empty-message message="No Address Found" />
                        @endforelse
                    </div>
                </div>

                <div id="my-documents-tab" x-show="activeTab === 'my-documents'">
                    <div class="grid lg:grid-cols-3 sm:grid-cols-2 grid-cols-1 2xl:gap-6 md:gap-4 gap-3">
                        @if ($user->sign)
                            <div class="col-span-1">
                                <div
                                    class="border border-[#E7E7E7] py-3.5 px-3 rounded-xl h-full flex flex-col justify-between">
                                    <div class="flex flex-row gap-2 xl:pb-4 pb-3">
                                        <p class="text-[#292929] font-normal lg:text-base/5 text-sm/4.5">Nafath Sign</p>
                                    </div>
                                    <div class="flex items-center 2xl:space-x-4 space-x-3">
                                        <a href="{{ $user->sign }}" target="_blank"
                                            class="bg-[#FFCD05] font-medium text-sm lg:text-base py-2 px-4 lg:py-3 lg:px-6 rounded-xl cursor-pointer whitespace-nowrap">
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <x-empty-message message="No Documents Found" />
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-delete />
</div>
