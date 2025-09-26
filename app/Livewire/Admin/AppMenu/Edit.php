<?php

namespace App\Livewire\Admin\AppMenu;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\AppMenuLink;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;

#[Title('Edit App Menu')]
class Edit extends BaseComponent
{
    public array $locales = [];
    public array $titles = [];
    public array $descriptions = [];

    public AppMenuLink $page;

    public function mount()
    {
        $this->locales = array_keys(config('constant.locale'));

        foreach ($this->locales as $locale) {
            $this->titles[$locale] = $this->page?->getTranslation('title', $locale, false) ?? '';
            $this->descriptions[$locale] = $this->page?->getTranslation('value', $locale, false) ?? '';
        }
    }

    protected function rules()
    {
        $rules = [];
        foreach ($this->locales as $locale) {
            $rules["titles.$locale"] = 'required|string|min:2|max:255';
            $rules["descriptions.$locale"] = 'required|string|min:10';
        }
        return $rules;
    }

    public function validationAttributes()
    {
        $attributes = [];
        foreach ($this->locales as $locale) {
            $attributes["titles.$locale"] = "Policy title ($locale)";
            $attributes["descriptions.$locale"] = "Description ($locale)";
        }
        return $attributes;
    }

    public function update()
    {
        $this->validate();

        foreach ($this->locales as $locale) {
            $this->page->setTranslation('title', $locale, $this->titles[$locale]);
            $this->page->setTranslation('value', $locale, $this->descriptions[$locale]);
        }
        $this->page->save();

        $message = $this->page->title . ' updated successfully';

        session()->flash('success', $message);
        $this->redirectRoute('admin.app-menu.index', navigate: true);
    }

    #[On('updateDescription')]
    public function updateDescription($locale, $value)
    {
        $this->descriptions[$locale] = $value;
    }

    public function render()
    {
        return view('livewire.admin.app-menu.edit');
    }
}
