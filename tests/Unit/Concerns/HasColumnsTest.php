<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use ModusDigital\LivewireDatatables\Columns\Column;
use ModusDigital\LivewireDatatables\Columns\IconColumn;
use ModusDigital\LivewireDatatables\Columns\ImageColumn;
use ModusDigital\LivewireDatatables\Columns\TextColumn;
use ModusDigital\LivewireDatatables\Concerns\HasColumns;
use ModusDigital\LivewireDatatables\Livewire\Table;

class DummyUserModel extends Model
{
    protected $table = 'users';

    public function getFullNameAttribute(): string
    {
        return ($this->first_name ?? '') . ' ' . ($this->last_name ?? '');
    }

    public function account()
    {
        return $this->belongsTo(DummyAccountModel::class, 'account_id');
    }
}

class DummyAccountModel extends Model
{
    protected $table = 'accounts';

    public function getLabelAttribute(): string
    {
        return (string) ($this->attributes['label'] ?? '');
    }
}

class DummyHasColumnsTable extends Table
{
    protected string $model = DummyUserModel::class;

    protected function columns(): array
    {
        return [
            Column::make('first_name')->searchable(),
            Column::make('last_name')->hidden(),
            Column::make('account.label', 'Account'),
            Column::make('account_id', 'Account Id')->sortable(),
        ];
    }
}

beforeEach(function () {
    HasColumns::clearAttributeDetectionCache();
});

it('getColumns cache en hidden filtering', function () {
    $table = new DummyHasColumnsTable;

    $first = $table->getColumns();
    $second = $table->getColumns();

    expect($first)->toBeInstanceOf(Collection::class)
        ->and($first->count())->toBe(3) // hidden last_name is gefilterd
        ->and($first)->toBe($second); // cache gebruikt
});

it('getColumn vindt kolommen ook bij relatie/dot notatie', function () {
    $table = new DummyHasColumnsTable;

    expect($table->getColumn('first_name'))->not->toBeNull()
        ->and($table->getColumn('account.label'))->not->toBeNull()
        ->and($table->getColumn('account'))->not->toBeNull(); // relatie root
});

it('isFieldAttribute detectie en cache (direct en relatie)', function () {
    $table = new DummyHasColumnsTable;

    // direct accessor op DummyUserModel
    expect($table->isFieldAttribute('full_name'))->toBeTrue();

    // relatie attribute op DummyAccountModel
    expect($table->isFieldAttribute('account.label'))->toBeTrue();

    // non-attribute
    expect($table->isFieldAttribute('first_name'))->toBeFalse();

    // cache pad (call nogmaals)
    expect($table->isFieldAttribute('full_name'))->toBeTrue();
});

it('renderCell gebruikt view als set', function () {
    $table = new DummyHasColumnsTable;
    $record = new DummyUserModel;
    $record->first_name = 'Jane';
    $column = Column::make('first_name')->view('tests::stub-cell');

    $html = $table->renderCell($column, $record);

    expect((string) $html)->toContain('Jane');
});

it('renderCell escapes cell values by default', function () {
    $table = new DummyHasColumnsTable;
    $record = new DummyUserModel;
    $record->first_name = '<script>alert(1)</script>';

    $html = (string) $table->renderCell(Column::make('first_name'), $record);

    expect($html)->not->toContain('<script>')
        ->and($html)->toContain('&lt;script&gt;');
});

it('renderCell escapes output of format callbacks unless html is opted in', function () {
    $table = new DummyHasColumnsTable;
    $record = new DummyUserModel;
    $record->first_name = 'Jane';

    $plain = Column::make('first_name')->format(fn ($value) => "<b>{$value}</b>");
    $html = Column::make('first_name')->format(fn ($value) => "<b>{$value}</b>")->html();
    $htmlString = Column::make('first_name')->format(fn ($value) => new HtmlString("<i>{$value}</i>"));

    expect((string) $table->renderCell($plain, $record))->toBe('&lt;b&gt;Jane&lt;/b&gt;')
        ->and((string) $table->renderCell($html, $record))->toBe('<b>Jane</b>')
        ->and((string) $table->renderCell($htmlString, $record))->toBe('<i>Jane</i>');
});

it('renderCell escapes data inside badge, icon and image columns', function () {
    $table = new DummyHasColumnsTable;
    $record = new DummyUserModel;
    $record->first_name = '<img src=x onerror=alert(1)>';
    $record->count = '<script>1</script>';

    $badge = (string) $table->renderCell(TextColumn::make('first_name')->badge(), $record);
    $image = (string) $table->renderCell(ImageColumn::make('first_name'), $record);
    $icon = (string) $table->renderCell(IconColumn::make('first_name')->icon('fa-x')->count('count'), $record);

    expect($badge)->toContain('<span')->not->toContain('<img src=x')
        ->and($image)->toStartWith('<img src="')->not->toContain('<img src=x')
        ->and($icon)->toContain('<i class="fa-x">')->not->toContain('<script>');
});
