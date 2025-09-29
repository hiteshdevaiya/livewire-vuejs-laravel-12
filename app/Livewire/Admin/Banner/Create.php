<?php

namespace App\Livewire\Admin\Banner;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\Banner;
use App\Repositories\BannerRepository;
use App\Rules\MaxImageSize;
use App\Rules\ValidImageExtension;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('Add Banner')]
class Create extends BaseComponent
{
    use WithFileUploads;

    public $banner_name;
    public $banner_url;
    public $banner_type;
    public $image;
    public $image_preview;
    public $image_id;

    protected BannerRepository $bannerRepository;

    public function boot(BannerRepository $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    protected function rules()
    {
        return [
            'banner_name' => 'required|string|max:255',
            'banner_url' => 'nullable|url|max:255',
            'banner_type' => 'required',
            'image' => ['required', 'image', new MaxImageSize(), new ValidImageExtension()]
        ];
    }

    protected function messages()
    {
        $maxSize = config('media-library.max_file_size_in_mb');
        return [
            'banner_type.required' => 'Please select banner type',
            'banner_url.url' => "Please enter valid banner Url",
            'image.image' => 'The light image must be a valid image',
            'image.max' => "The light image may not be greater than {$maxSize}.MB",
        ];
    }

    protected function validationAttributes()
    {
        return [];
    }

    public function removeImage(): void
    {
        $this->image_preview = null;
        $this->image = null;
        $this->image_id = null;
    }

    protected function setPreviewUrl(string $property, string $url): void
    {
        $previewProperty = $property . '_preview';
        $this->$previewProperty = $url;
    }

    protected function resetPreviewUrl(string $property): void
    {
        $previewProperty = $property . '_preview';
        $this->$previewProperty = null;
    }

    public function updated(string $propertyName): void
    {
        if (str_starts_with($propertyName, 'image')) {

            try {
                $this->validateOnly($propertyName);

                $file = $this->$propertyName;

                if ($file instanceof TemporaryUploadedFile) {
                    $this->setPreviewUrl($propertyName, $file->temporaryUrl());
                }
            } catch (ValidationException $e) {
                $this->reset([$propertyName]);
                $this->resetPreviewUrl($propertyName);

                $field = $propertyName;
                $friendlyName = $this->attributes()[$field] ?? $field;
                $rawMessage = $e->validator->errors()->first($field);
                $prettyMessage = str_replace($field, $friendlyName, $rawMessage);

                $this->addError($field, $prettyMessage);
            }
        }
    }

    public function save()
    {
        $errors = [];
        try {
            $this->validate();
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->toArray();
        }

        if (empty($this->image) && empty($this->image_preview) && empty($this->image_id)) {
            $errors["image"] = "Please upload image";
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        $banner = $this->bannerRepository->create([
            'name' => $this->banner_name,
            'url' => $this->banner_url,
            'type' => $this->banner_type
        ]);

        foreach (['image' => 'image/banner'] as $imageKey => $collection) {
            if ($this->$imageKey instanceof TemporaryUploadedFile) {
                $banner->clearMediaCollection($collection)
                    ->addMedia($this->$imageKey->getRealPath())
                    ->usingFileName($this->$imageKey->getClientOriginalName())
                    ->toMediaCollection($collection);
            }
        }

        session()->flash('success', 'Banner created successfully.');
        $this->redirectRoute('admin.banner.index', navigate: true);
    }

    public function render()
    {
        $types = Banner::TYPES;
        return view('livewire.admin.banner.create', compact('types'));
    }
}
