<?php

namespace App\Livewire\Tables\Vehicles;

use App\Models\Vehicle;
use App\Traits\DateParser;
use FFI;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class VehicleTable extends PowerGridComponent
{
    use DateParser;

    public string $tableName = 'vehicle-table-mdxrdk-table';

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
        return Vehicle::query();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('reg_number')
            ->add('brand')
            ->add('model')
            ->add('made_year')
            ->add('status', function ($vehicle) {
                return Blade::render('
                    @if (!$vehicle->status)
                        <flux:badge color="red">Extinct</flux:badge>
                    @elseif ($vehicle->agreements->where("cancelled", false)->isEmpty())
                        <flux:badge color="blue">Available</flux:badge>
                    @elseif ($vehicle->vehicle_assignments && $vehicle->vehicle_assignments->where("status", "out")->count() > 0)
                        <flux:badge color="green">Out</flux:badge>
                    @elseif ($vehicle->vehicle_assignments)
                        <flux:badge color="blue">Available</flux:badge>
                    @else
                        N/A
                    @endif
                ', ['vehicle' => $vehicle]);
            })

            // ->add('Make')
            // ->add('model_info', fn($row) => "{$row->brand} {$row->model} ({$row->made_year})")
            ->add('created_at_formatted', function ($driver) {
                return $this->parseDatetime($driver->created_at);
            })
            ->add('actions', fn($vehicle) => Blade::render('<div class="table-dropdown"> <x-dropdown>
                    <x-dropdown.item icon="pencil" label="Edit" href="' . e(route('vehicles.edit', $vehicle)) . '"/>
                    <x-dropdown.item href="#" > <span class="flex hover:text-red-500"><x-icon name="trash" class="w-5 h-5" /> <span class="pl-2">Delete</span> </span></x-dropdown.item>
                </x-dropdown> </div>'));
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id'),
            Column::make('Rego number', 'reg_number')
                ->sortable()
                ->searchable(),
            Column::make('Brand', 'brand')
                ->sortable()
                ->searchable(),
            Column::make('Model', 'model')
                ->sortable()
                ->searchable(),
            Column::make('Made year', 'made_year')
                ->sortable()
                ->searchable(),
            Column::make('Status', 'status'),
            // Column::make('Make', 'model')
            //     ->sortable()
            //     ->searchable()
            //     ->hidden(isHidden: true, isForceHidden: false),
            // Column::make('Model Info', 'model_info', 'brand')
            //     ->sortable()
            //     ->searchable(),
            Column::make('Created at', 'created_at_formatted', 'created_at')
                ->sortable(),

            Column::make('Action', 'actions'),
        ];
    }

    public function filters(): array
    {
        return [
            Filter::select('status', 'Status')
                ->dataSource([
                    ['id' => 'available', 'name' => 'Available'],
                    ['id' => 'out', 'name' => 'Out'],
                    ['id' => 'extinct', 'name' => 'Extinct'],
                ])
                ->optionLabel('name')
                ->optionValue('id')
                ->builder(function (Builder $query, string $value) {
                    if ($value === 'extinct') {
                        return $query->where('status', 0);
                    }

                    if ($value === 'available') {
                        return $query->where('status', 1)
                            ->whereDoesntHave('agreements', fn($q) => $q->where('cancelled', false))
                            ->where(function ($q) {
                                $q->whereDoesntHave('vehicle_assignments')
                                    ->orWhereHas('vehicle_assignments', fn($assign) => $assign->where('status', '!=', 'out'));
                            });
                    }

                    if ($value === 'out') {
                        return $query->whereHas('vehicle_assignments', fn($assign) => $assign->where('status', 'out'));
                    }

                    return $query;
                }),
            Filter::datepicker('created_at', 'created_at'),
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
