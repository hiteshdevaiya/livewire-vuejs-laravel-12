<?php

namespace App\Livewire\Admin\Layout;

use App\Models\Product;
use App\Models\Promocode;
use App\Models\User;
use Laravel\Scout\Builder;
use Laravel\Scout\EngineManager;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $q = '';
    public array $results = [];

    public function updatedQ()
    {
        $this->runSearch();
    }

    public function runSearch()
    {
        if (strlen(trim($this->q)) < 2) {
            $this->results = [];
            return;
        }
        $this->results = [];

        $models = [
            'users' => [
                'model' => User::class,
                'order_by' => 'name',
                'title' => fn($m) => $m->name,
                'id'    => fn($m) => $m->id,
                'url' => fn($m) => route('admin.user.show', $m->id),
                'image' => fn($m) => $m->avatar,
            ],
        ];

        foreach ($models as $key => $config) {
            $hits = $config['model']::search($this->q)->orderBy($config['order_by'], 'asc')->get();

            if ($hits->isEmpty()) {
                continue;
            }

            $items = $hits->map(fn($m) => [
                'id'   => $config['id']($m),
                'name' => $config['title']($m),
                'url'  => $config['url']($m) ?? null,
                'image'  => isset($config['image']) ? $config['image']($m) : null,
            ])->all();

            $this->results[$key] = [
                'type'  => ucfirst($key),
                'count' => count($items),
                'items' => $items,
            ];
        }

        // dd($this->results);
    }

    public function highlightMatches($text)
    {
        if (empty($this->q)) {
            return e($text);
        }

        $escapedText = e($text);
        $pattern = '/(' . preg_quote($this->q, '/') . ')/i';
        $highlighted = preg_replace(
            $pattern,
            '<strong class="font-bold">$1</strong>',
            $escapedText
        );

        return $highlighted ?: $escapedText;
    }

    public function render()
    {
        return view('livewire.admin.layout.global-search');
    }
}
