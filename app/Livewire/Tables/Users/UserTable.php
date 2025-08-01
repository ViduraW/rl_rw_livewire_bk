<?php

namespace App\Livewire\Tables\Users;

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

final class UserTable extends PowerGridComponent
{
    use DateParser;

    public string $tableName = 'user-table-ahnvju-table';

    public bool $showFilters = false;

    public function boot(): void
    {
        config(['livewire-powergrid.filter' => 'outside']);
    }

    public function setUp(): array
    {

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
            ->whereNot('role', 'driver');;
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('name')
            ->add('last_name')
            ->add('email')
            ->add('role')
            ->add('created_at_formatted', function ($user) {
                return $this->parseDatetime($user->created_at);
            })
            ->add('actions', fn($user) => Blade::render('<div class="table-dropdown"> <x-dropdown>
                    <x-dropdown.item icon="pencil" label="Edit" href="' . e(route('users.edit', $user)) . '"/>
                    <x-dropdown.item href="#" > <span class="flex hover:text-red-500"><x-icon name="trash" class="w-5 h-5" /> <span class="pl-2">Delete</span> </span></x-dropdown.item>
                </x-dropdown> </div>'));;
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id'),
            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),

            Column::make('Last name', 'last_name')
                ->sortable()
                ->searchable(),

            Column::make('Email', 'email')
                ->sortable()
                ->searchable(),

            Column::make('Role', 'role')
                ->sortable()
                ->searchable(),

            Column::make('Created at', 'created_at_formatted', 'created_at')
                ->sortable(),

            Column::make('Action', 'actions'),

        ];
    }

    public function filters(): array
    {
        $role = ['admin' => 'admin', 'driver' => 'driver', 'staff' => 'staff', 'user' => 'user'];
        return [
            Filter::datepicker('created_at', 'created_at'),
            Filter::select('role', 'Role')
                ->dataSource([
                    ['id' => 'admin', 'name' => 'Admin'],
                    ['id' => 'user', 'name' => 'User'],
                    ['id' => 'staff', 'name' => 'Staff'],
                ])
                ->optionLabel('name')
                ->optionValue('id'),
        ];
    }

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
