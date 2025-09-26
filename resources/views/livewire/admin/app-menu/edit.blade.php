<div class="pt-4 pb-6 px-6 max-[767px]:px-4 h-[calc(100%-100.8px)] outer-tabs flex-1 overflow-y-auto">

    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'App Menu Management', 'url' => route('admin.app-menu.index')],
        ['label' => 'Edit ' . $this->page->title, 'url' => null],
    ]" />

    <div class="border border-[#E7E7E7] rounded-xl bg-white h-[calc(100%-40px)] flex flex-col pb-8 overflow-y-auto  ">

        <div class="border-b border-[#E7E7E7] py-4 px-6 flex items-center">
            <a href="{{ route('admin.app-menu.index') }}" wire:navigate class="flex items-center">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"
                    class="mr-2">
                    <path d="M12.5 5L7.5 10L12.5 15" stroke="#292929" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <span class="text-lg font-bold mr-2">{{ 'Edit ' . $this->page->title }}</span>
            </a>
        </div>

        <div class="p-4">
            <form wire:submit.prevent="update" class="w-full">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-6">
                    @foreach ($locales as $locale)
                        <div class="form-item text-left mb-4">
                            <x-label for="titles.{{ $locale }}" value="Policy Title ({{ strtoupper($locale) }})"
                                required="true" />
                            <x-input type="text" id="titles.{{ $locale }}" name="titles.{{ $locale }}"
                                model="titles.{{ $locale }}"
                                class="px-3 text-base text-[#292929] border-[#E7E7E7]"
                                placeholder="Enter policy title ({{ $locale }})" />
                            <x-error field="titles.{{ $locale }}" />
                        </div>
                    @endforeach
                </div>
                @foreach ($locales as $locale)
                    <div class="form-item text-left mb-4">
                        <x-label for="descriptions.{{ $locale }}" value="Description ({{ strtoupper($locale) }})"
                            required="true" />
                        <div wire:ignore>
                            <div class="ckeditor"
                                id="editor-{{ $locale }}"
                                data-locale="{{ $locale }}"
                                data-content="{{ htmlspecialchars_decode($descriptions[$locale] ?? '') }}">
                            </div>
                        </div>
                        <x-error field="descriptions.{{ $locale }}" />
                    </div>
                @endforeach

                <div class="flex justify-end items-center">
                    <x-button
                        class="bg-[#FFCD05] border border-[#FFCD05] font-medium text-base py-3.5 px-4 rounded-xl whitespace-nowrap w-[200px]">
                        Update
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.initAllCKEditors = function () {
        if (!window.editors) window.editors = {};

        document.querySelectorAll('.ckeditor').forEach(el => {
            const locale = el.dataset.locale;
            const content = el.dataset.content;

            // Destroy existing editor if needed
            if (window.editors[locale]) {
                window.editors[locale].destroy().then(() => {
                    delete window.editors[locale];
                    createEditor(el, locale, content);
                });
            } else {
                createEditor(el, locale, content);
            }
        });

        function createEditor(el, locale, content) {
            ClassicEditor
                .create(el, {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'link',
                            'bulletedList', 'numberedList',
                            'blockQuote', 'undo', 'redo'
                        ]
                    }
                })
                .then(editor => {
                    window.editors[locale] = editor;
                    editor.setData(content);

                    editor.model.document.on('change:data', () => {
                        Livewire.dispatch('updateDescription', {
                            locale: locale,
                            value: editor.getData()
                        });
                    });
                })
                .catch(console.error);
        }
    };

    // Auto-reinit CKEditors on every Livewire SPA navigation
    window.addEventListener('livewire:navigated', () => {
        initAllCKEditors();
    });

    // Also run on first load
    document.addEventListener('DOMContentLoaded', () => {
        initAllCKEditors();
    });
</script>
@endpush

