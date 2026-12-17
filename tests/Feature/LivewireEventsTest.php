<?php

declare(strict_types=1);

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Livewire\Livewire;
use ModusDigital\LivewireDatatables\Livewire\Table;

class EventUserModel extends Model
{
    protected $table = 'users';
}

class EventTable extends Table
{
    protected string $model = EventUserModel::class;

    public function render(): View
    {
        return view('tests::blank');
    }
}

it('dispatcht events bij resetFilters en resetFilter', function () {
    Livewire::test(EventTable::class)
        ->call('resetFilters')
        ->assertDispatched('filters-cleared')
        ->call('resetFilter', 'status')
        ->assertDispatched('filter-cleared');
});
