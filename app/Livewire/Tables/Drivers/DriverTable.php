<?php

namespace App\Livewire\Tables\Drivers;

use App\Models\User;
use App\Traits\DateParser;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class DriverTable extends PowerGridComponent
{
    use DateParser;

    public string $tableName = 'driver-table-2f4jek-table';

    public bool $showFilters = false;

    public function boot(): void
    {
        config(['livewire-powergrid.filter' => 'outside']);
    }

    public function setUp(): array
    {
        // $this->showCheckBox();

        return [
            PowerGrid::header()
                ->showSearchInput()
                ->showToggleColumns(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        return User::query()
            ->where('role', 'driver');
    }


    public function relationSearch(): array
    {
        return [
            'meta' => ['phone_number'],
        ];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('name')
            ->add('last_name')
            ->add('phone_number', fn($driver) => e($driver->meta->phone_number) ?? '')
            ->add('email')
            ->add('created_at_formatted', function ($driver) {
                return $this->parseDatetime($driver->created_at);
            })
            ->add('actions', fn($driver) => Blade::render('<div class="table-dropdown"> <x-dropdown>
                    <x-dropdown.item icon="pencil" label="Edit" href="' . e(route('drivers.edit', $driver)) . '"/>
                    <x-dropdown.item href="#" > <span class="flex hover:text-red-500"><x-icon name="trash" class="w-5 h-5" /> <span class="pl-2">Delete</span> </span></x-dropdown.item>
                </x-dropdown> </div>'));
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id')
                ->sortable()
                ->searchable(),
            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),

            Column::make('Last name', 'last_name')
                ->sortable()
                ->searchable(),

            Column::make('Phone number', 'phone_number')
                ->searchable(),

            Column::make('Email', 'email')
                ->searchable(),

            Column::make('Created at', 'created_at_formatted', 'created_at')
                ->sortable()
                ->searchable(),

            Column::make('Action', 'actions'),

            // Column::action('Action')
        ];
    }

    public function beforeSearch(string $field, string $search)
    {
        if ($field === 'phone_number') {
            //+1-999-123-1235 => 19991231235
            return str($search)->replaceMatches('/[^0-9]+/', '')->toString();
        }

        return $search;
    }

    public function filters(): array
    {
        return [
            Filter::datepicker('created_at', 'created_at'),
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert(' . $rowId . ')');
    }

    // public function actions(User $row): array
    // {
    //     return [
    //         Button::add('edit')
    //             ->slot('Edit: ' . $row->id)
    //             ->id()
    //             ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
    //             ->dispatch('edit', ['rowId' => $row->id])
    //     ];
    // }

    /*
    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn($row) => $row->id === 1)
                ->hide(),
        ];
    }
    */
}
