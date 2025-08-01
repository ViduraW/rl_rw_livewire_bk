<?php

namespace App\Livewire\Tables\Agreements;

use App\Models\Agreement;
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

final class AgreementTable extends PowerGridComponent
{
    use DateParser;

    public string $tableName = 'agreement-table-0idfxl-table';

    public bool $showFilters = false;

    public function boot(): void
    {
        config(['livewire-powergrid.filter' => 'outside']);
    }

    public function setUp(): array
    {

        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        return Agreement::query();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('agreement_type', fn($agreement) => $agreement->agreement_type == 'rideagree' ? 'RideShare Rental Agreement' : '-')
            ->add('agreement_date', function ($agreement) {
                return $this->parseDate($agreement->agreement_date);
            })
            ->add('vehicle', function ($agreement) {
                return $agreement->vehicle->brand . ' ' . $agreement->vehicle->model . ' ' . $agreement->vehicle->made_year;
            })
            ->add('reg_number', function ($agreement) {
                return $agreement->vehicle->reg_number;
            })
            ->add('cancelled', function ($agreement) {
                return Blade::render('
                @if ($agreement->cancelled == 1)
                                    <flux:badge color="red">Cancelled</flux:badge>
                @else
                                    <flux:badge color="green">Active</flux:badge>
                @endif
                ', ['agreement' => $agreement]);
            })
            ->add('created_by', function ($agreement) {
                return $agreement->createdBy->name;
            })
            ->add('created_at_formatted', function ($agreement) {
                return $this->parseDatetime($agreement->created_at);
            });
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id'),
            Column::make('Agreement type', 'agreement_type')
                ->sortable(),
            Column::make('Agreement date', 'agreement_date')
                ->sortable()
                ->searchable(),
            Column::make('Vehicle', 'vehicle')
                ->sortable(),
            Column::make('Rego', 'reg_number')
                ->sortable()
                ->searchable(),
            Column::make('Status', 'cancelled')
                ->sortable(),
            Column::make('Created by', 'created_by')
                ->sortable()
                ->searchable(),
            Column::make('Created at', 'created_at_formatted', 'created_at')
                ->sortable(),

            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [
            Filter::datepicker('created_at', 'created_at'),
            Filter::datepicker('agreement_date', 'agreement_date'),
            Filter::select('cancelled', 'cancelled')
                ->dataSource([
                    ['id' => '0', 'name' => 'Active'],
                    ['id' => '1', 'name' => 'Cancelled'],
                ])
                ->optionLabel('name')
                ->optionValue('id'),
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert(' . $rowId . ')');
    }

    public function actions(Agreement $row): array
    {
        return [
            Button::add('edit')
                ->slot('Edit: ' . $row->id)
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('edit', ['rowId' => $row->id])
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
