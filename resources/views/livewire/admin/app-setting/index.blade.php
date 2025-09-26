<div class="pt-4 pb-6 px-6 max-[767px]:px-4 h-[calc(100%-100.8px)] outer-tabs flex-1 overflow-y-auto">

    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'App Management', 'url' => null],
    ]" />

    <div class="border border-[#E7E7E7] bg-white rounded-xl">
        <div class="flex items-center justify-between py-4 px-6 w-full max-[767px]:flex-col">
            <x-table.title name="App Management" />
            <form class="flex items-center relative w-full md:w-[250px]">
                <x-search-input name="search" model="search" />
                <x-button type="button" class="absolute right-[16px] top-1/2 -translate-y-1/2 transform !cursor-default">
                    <x-img url="search-icon.svg" width="20" height="20" />
                </x-button>
            </form>
        </div>
        <div class="overflow-auto">
            <table class="text-sm text-left w-full whitespace-nowrap">
                <thead class="bg-[#F3F3F3] text-[#282828]">
                    <x-table.row>
                        <x-table.th class="w-[120px]" field="id" :sort-col="$sortCol" :sort-asc="$sortAsc">App Label</x-table.th>
                        <x-table.th class="w-[480px]" field="title" :sort-col="$sortCol" :sort-asc="$sortAsc">App Version</x-table.th>
                        <x-table.th class="w-[480px]" field="for" :sort-col="$sortCol" :sort-asc="$sortAsc">App Force Update</x-table.th>
                        <x-table.th class="w-[480px]" field="updated_at" :sort-col="$sortCol" :sort-asc="$sortAsc">App Maintenance Update</x-table.th>
                        <x-table.th class="w-[480px]" field="updated_at" :sort-col="$sortCol" :sort-asc="$sortAsc">Last Modified</x-table.th>
                        <x-table.th class="w-[89px]" sortable="false">Action</x-table.th>
                    </x-table.row>
                </thead>
                <tbody>
                    @forelse ($app_settings as $index => $app_setting)
                        <x-table.row class="group">
                            <x-table.td>{{ $app_setting->app_label }}</x-table.td>
                            <x-table.td>{{ $app_setting->app_version }}</x-table.td>
                            <x-table.td>{{ $app_setting->force_updates }}</x-table.td>
                            <x-table.td>{{ $app_setting->maintenance_mode }}</x-table.td>
                            <x-table.td>{{ $app_setting->updated_at->format(config('constant.date_format')) }}</x-table.td>
                            <td class="px-6 py-[13px] group-first:border-t-0 border-t border-[#E7E7E7]">
                                <x-table.action-button :row-id="$app_setting->id"
                                    :on-edit="'js:window.dispatchEvent(new CustomEvent(\'open-edit-modal\', { detail: { id: ' . $app_setting->id . ' } }))'"
                                />
                            </td>
                        </x-table.row>
                    @empty
                        <x-table.row>
                            <x-table.td colspan="6" class="text-center py-4">No apps found</x-table.td>
                        </x-table.row>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$app_settings" />
    </div>
    @livewire('admin.app-setting.edit-modal')
</div>
