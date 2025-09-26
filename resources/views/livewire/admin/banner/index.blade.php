<div class="pt-4 pb-6 px-6 max-[767px]:px-4 h-[calc(100%-100.8px)] outer-tabs flex-1 overflow-y-auto">

    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Banner Management', 'url' => null],
    ]" />

    <div class="border border-[#E7E7E7] bg-white rounded-xl">
        <div class="flex lg:items-center justify-between py-4 px-6 w-full max-[1024px]:flex-col">
            <x-table.title name="Banner Management" />
            <div class="flex items-center md:gap-x-6 max-[767px]:flex-col max-[767px]:gap-y-6">
                <form class="flex items-center relative w-full md:w-[250px]">
                    <x-search-input name="search" model="search" />
                    <x-button type="button" class="absolute right-[16px] top-1/2 -translate-y-1/2 transform !cursor-default">
                        <x-img url="search-icon.svg" width="20" height="20" />
                    </x-button>
                </form>
                <x-link href="{{ route('admin.banner.create') }}" class="bg-[#FFCD05] border border-[#FFCD05] font-medium text-base py-2.5 px-4 rounded-xl cursor-pointer whitespace-nowrap w-full md:w-[240px] 2xl:py-3.5 text-center">
                    Add Banner
                </x-link>
            </div>
        </div>
        <div class="overflow-auto max-h-[calc(10*55px)]">
            <table class="text-sm text-left w-full whitespace-nowrap">
                <thead class="bg-[#F3F3F3] text-[#282828]">
                    <x-table.row>
                        <x-table.th class="w-[96px]" sortable="false">Sr. No.</x-table.th>
                        <x-table.th class="w-[204px]" sortable="false">Banner Image</x-table.th>
                        <x-table.th class="w-[238px]" field="name" :sort-col="$sortCol" :sort-asc="$sortAsc">Banner Name</x-table.th>
                        <x-table.th class="w-[316px]" field="url" :sort-col="$sortCol" :sort-asc="$sortAsc">URL</x-table.th>
                        <x-table.th class="w-[300px]" field="created_at" :sort-col="$sortCol" :sort-asc="$sortAsc">Created</x-table.th>
                        <x-table.th class="w-[89px]" sortable="false">Status</x-table.th>
                        <x-table.th class="w-[89px]" sortable="false">Action</x-table.th>
                    </x-table.row>
                </thead>
                <tbody>
                    @forelse ($banners as $key => $banner)
                        <x-table.row>
                            <x-table.td>{{ $banner->id }}</x-table.td>
                            <td class="px-6 py-2 group-first/table:border-t-0 border-t border-[#E7E7E7]">
                                <div class="w-full h-[70px]">
                                    <x-img url="{{ $banner->image }}" width="156" height="70"
                                        class="w-full h-full object-contain bg-[#f0f0f0] rounded-sm" />
                                </div>
                            </td>
                            <x-table.td>{{ $banner->name }}</x-table.td>
                            <x-table.td>
                                <a href="{{ $banner->url }}" target="_blank" class="text-sm font-medium text-[#0000FF]">
                                    {{ $banner->url }}
                                </a>
                            </x-table.td>
                            <x-table.td>{{ $banner->created_at->format(config('constant.date_format')) }}</x-table.td>
                            <x-table.td>
                                @php($actionTitle = $banner->status->value === \App\Enums\Status::ACTIVE->value ? 'Are you sure you want to inactive this banner?' : 'Are you sure you want to active this banner?')
                                <x-button type="button" class="p-1 rounded-[4px] text-[10px] font-medium w-14 block text-center {{ $banner->status->badgeClass() ?? '' }}" :onclick="'window.dispatchEvent(new CustomEvent(\'show-custom-modal\', { detail: { id: ' . $banner->id . ', action: \'toggleStatus\', title: \'' . $actionTitle . '\' } }))'">
                                    {{ $banner->status->label() }}
                                </x-button>
                            </x-table.td>
                            <td class="px-6 py-[13px] group-first:border-t-0 border-t border-[#E7E7E7]">
                                <x-table.action-button :row-id="$banner->id"
                                    :on-edit="route('admin.banner.edit', $banner->id)"
                                    :on-delete="'window.dispatchEvent(new CustomEvent(\'show-delete\', { detail: { id: ' . $banner->id . ', module: \'banner\' } }))'"
                                />
                            </td>
                        </x-table.row>
                    @empty
                        <x-table.row>
                            <x-table.td colspan="7" class="text-center py-4">No banner found</x-table.td>
                        </x-table.row>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$banners" />
    </div>
    <x-delete />
    <x-custom-modal />
</div>
