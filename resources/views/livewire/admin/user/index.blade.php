<div class="pt-4 pb-6 px-6 max-[767px]:px-4 h-[calc(100%-100.8px)] outer-tabs flex-1 overflow-y-auto">

    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'User Management', 'url' => null],
    ]" />

    <div class="border border-[#E7E7E7] bg-white rounded-xl">
        <div class="flex items-center justify-between py-4 px-6 w-full max-[767px]:flex-col">
            <x-table.title name="User Management" />
            <div class="flex items-center md:gap-x-6 max-[767px]:flex-col max-[767px]:gap-y-6">
                <form class="flex items-center relative w-full md:w-[250px]">
                    <x-search-input name="search" model="search" />
                    <x-button type="button" class="absolute right-[16px] top-1/2 -translate-y-1/2 transform !cursor-default">
                        <x-img url="search-icon.svg" width="20" height="20" />
                    </x-button>
                </form>
                <x-link href="{{ route('admin.user.create') }}" class="bg-[#FFCD05] border border-[#FFCD05] font-medium text-base py-2.5 px-4 rounded-xl cursor-pointer whitespace-nowrap w-full md:w-[240px] 2xl:py-3.5 text-center">
                    Add User
                </x-link>
            </div>
        </div>
        <div class="overflow-auto">
            <table class="text-sm text-left w-full whitespace-nowrap">
                <thead class="bg-[#F3F3F3] text-[#282828]">
                    <x-table.row>
                        <x-table.th class="w-[120px]" field="id" :sort-col="$sortCol" :sort-asc="$sortAsc">User ID</x-table.th>
                        <x-table.th class="w-[480px]" field="name" :sort-col="$sortCol" :sort-asc="$sortAsc">User Details</x-table.th>
                        <x-table.th class="w-[480px]" field="phone" :sort-col="$sortCol" :sort-asc="$sortAsc">Mobile</x-table.th>
                        <x-table.th class="w-[480px]" field="created_at" :sort-col="$sortCol" :sort-asc="$sortAsc">Created</x-table.th>
                        <x-table.th class="w-[89px]" sortable="false">Status</x-table.th>
                        <x-table.th class="w-[89px]" sortable="false">Action</x-table.th>
                    </x-table.row>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <x-table.row class="group">
                            <x-table.td>{{ $user->custom_id }}</x-table.td>
                            <td class="px-6 py-[13px] group-first:border-t-0 border-t border-[#E7E7E7]">
                                <div class="flex items-center space-x-2">
                                <p class="w-[40px] h-[40px] rounded-full overflow-hidden flex items-center justify-center bg-[#F5F5F5]">
                                    <img src="{{ $user->profile_picture }}" class=" object-cover " width="40"
                                    height="40" alt="Seller" />
                                </p>

                                    <div class="flex items-center gap-x-2">
                                        <div class="font-semibold text-sm text-[#282828] mb-1">{{ $user->name }}</div>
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
                                </div>
                            </td>
                            <x-table.td>{{ $user->full_phone }}</x-table.td>
                            <x-table.td>{{ $user->created_at->format(config('constant.date_format')) }}</x-table.td>
                            <x-table.td>
                                @php($actionTitle = $user->status->value === \App\Enums\Status::ACTIVE->value ? 'Are you sure you want to inactive this user?' : 'Are you sure you want to active this user?')
                                <x-button type="button" class="p-1 rounded-[4px] text-[10px] font-medium w-14 block text-center {{ $user->status->badgeClass() ?? '' }}" :onclick="'window.dispatchEvent(new CustomEvent(\'show-custom-modal\', { detail: { id: ' . $user->id . ', action: \'toggleStatus\', title: \'' . $actionTitle . '\' } }))'">
                                    {{ $user->status->label() }}
                                </x-button>
                            </x-table.td>
                            <td class="px-6 py-[13px] group-first:border-t-0 border-t border-[#E7E7E7]">
                                <x-table.action-button :row-id="$user->id"
                                    :on-view="route('admin.user.show', $user->id)"
                                    :on-edit="route('admin.user.edit', $user->id)"
                                    :on-delete="'window.dispatchEvent(new CustomEvent(\'show-delete\', { detail: { id: ' . $user->id . ', module: \'user\' } }))'"
                                />
                            </td>
                        </x-table.row>
                    @empty
                        <x-table.row>
                            <x-table.td colspan="6" class="text-center py-4">No users found</x-table.td>
                        </x-table.row>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$users" />
    </div>
    <x-delete />
    <x-custom-modal />
</div>
