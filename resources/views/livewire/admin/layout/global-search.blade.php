<form class="flex items-center relative w-full md:w-auto mr-auto">
    <input type="text" id="q" name="q" wire:model.debounce.100ms="q" wire:keyup.debounce="runSearch" autocomplete="off"
        placeholder="Search..." class="pl-4 py-2.5 xl:py-2.5 2xl:py-3.5 text-gray-700 bg-white border border-[rgba(41,41,41,0.2)] rounded-xl pr-10 focus:outline-none w-full lg:w-[300px] xl:w-[400px] 2xl:w-[600px]">
    <x-button type="button" class="absolute right-[16px] top-1/2 -translate-y-1/2 transform !cursor-default">
        <x-img url="search-icon.svg" width="20" height="20"  />
    </x-button>
    <div
        @class([
            "live-search-result absolute left-0 right-0 top-full bg-white border border-[#E7E7E7] z-30 py-2.5 px-3.5 rounded-xl shadow-[0_3px_5px_0_rgba(0,0,0,0.15)] max-h-72 lg:max-h-96 overflow-y-auto",
            "hidden" => empty($results)
        ]) id="search-dropdown">

        @forelse ($results as $letter => $result)
            <div class="user-result-section">
                <div class="search-result-label py-2.5 pl-2 text-xs uppercase text-[#677593] font-semibold">
                    {{ $result['type'] }} ({{ $result['count'] }})</div>
                <div class="result-container">
                    @foreach ($result['items'] as $type => $item)
                        <div class="result-entity py-1">
                            <a href="{{ $item['url'] }}" wire:navigate data-type="{{ $letter }}"
                                class="flex gap-2.5 py-1.5 px-2 hover:bg-[#FFCD05] rounded-md">
                                @isset($item['image'])
                                    <div class="search-logo w-[22px] h-[22px] overflow-hidden flex justify-center items-center rounded-full">
                                        <x-img url="{{ $item['image'] }}" class="max-w-5 max-h-5 w-full rounded-full" />
                                    </div>
                                @endisset
                                <span class="entity-title w-[calc(100%-22px)]">{!! $this->highlightMatches($item['name'], $q) !!}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="user-result-section">
                <div class="result-container">
                    <div class="result-entity py-1">
                        <div
                            class="flex gap-2.5 py-1.5 px-2 hover:bg-[#FFCD05] rounded-md">
                            <span class="entity-title w-[calc(100%-22px)]">No serach found</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</form>

@once
<script>
    document.addEventListener('click', function(event) {
        const searchDropdown = document.getElementById('search-dropdown');
        const searchInput = document.getElementById('q');

        if (!event.target.closest('#search-dropdown') && event.target !== searchInput) {
            if (searchDropdown) {
                searchDropdown.classList.add('hidden');
            }
            if (searchInput) {
                searchInput.value = '';
            }
        }
    });
</script>
@endonce
