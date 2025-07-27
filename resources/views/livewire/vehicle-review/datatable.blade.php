<?php

use Livewire\Volt\Component;
use App\Models\Vehicle;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;
use App\Models\VehicleAssignment;
use App\Models\TollNumber;
use Livewire\Attributes\Lazy;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\On;

new class extends Component {

    use WithPagination;

    public $search = '';
    public $vehicleId = '';
    public $assign_date = '';
    public $toll_number_1 = '';
    public $toll_number_2 = '';
    public $toll_numbers = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function submit($assignmentId){

        $data = $this->toll_numbers[$assignmentId] ?? [];

        $this->validate([
            "toll_numbers.$assignmentId.toll_number_1" => 'required|string|max:255',
            "toll_numbers.$assignmentId.toll_number_2" => 'nullable|string|max:255',
        ]);

        $assignment = VehicleAssignment::findOrFail($assignmentId);
        //dd($assignment);

        TollNumber::create([
            'driver_id' => $assignment->driver_id,
            'vehicle_id' => $assignment->vehicle_id,
            'assign_id' => $assignment->id,
            'date' => now(),
            'tollNum_1' => $data['toll_number_1'] ?? null,
            'tollNum_2' => $data['toll_number_2'] ?? null,
            'tollStage' => 'in',
        ]);

        $this->generateAgreement();
        session()->flash('status', 'Toll numbers submitted successfully.');
        // $this->reset();
        unset($this->toll_numbers[$assignmentId]); // Optionally clear the fields for this row
    }

    #[Lazy]
    public function with()
    {
        $assignmentsQuery = VehicleAssignment::where('vehicle_id', $this->vehicleId);

        if ($this->assign_date) {
            $assignmentsQuery->whereDate('issued_datetime', $this->assign_date);
        }

        return [
            'assignments' => $assignmentsQuery->paginate(10),
        ];

    }

    #[On('generateTollPDF')]
    public function generateTollPDF(){
        info('Generating toll start');
        // $data=[
        //     'assignment'=>$assignment,
        // ];

        $pdf=Pdf::loadView('vehicle-review.toll-form');

        // dd('hi');

        return response()->streamDownload(function() use($pdf){
            echo $pdf->stream();
        },'Toll.pdf');
    }

    public function generateAgreement()
    {
        info('Generating toll for');
        $this->dispatch('generateTollPDF');
    }
}; ?>

<div class="mx-auto  p-6">
    <!-- Header Section -->
    <div class="flex justify-between items-center grid grid-cols-6 mb-4">
        <div class="col-span-3">
            <h2 class="text-xl font-semibold">Vehicle Reviews</h2>
            <p class="">A list of all the in out details related vehicle shows here!</p>

        </div>

        <div class=" col-span-3  mb-4 gap-4 ">
            <div class="relative grid grid-cols-6 gap-4 ">
                <div class="col-span-2 place-self-end">


                    <x-datetime-picker wire:model.live="assign_date" without-time="false" without-timezone="true"
                        placeholder="Assigned Date" />


                </div>
                <div class=" col-span-4">
                    {{-- <div class="flex justify-between items-start mb-4"> --}}
                        <x-select class="w-4xl" placeholder="Select some vehicle" option-label="reg_brand"
                            :async-data="route('review-vehicles.search', ['foo' => 'bar'])" option-value="id" wire:option-value="id"
                            wire:model.live="vehicleId"
                            input-class=" border color-blue-800 dark:border-neutral-700 text-sm rounded" />
                        {{--
                    </div> --}}
                </div>
            </div>

        </div>

    </div>

    <!-- Responsive Table -->
    <div class="overflow-x-auto">
        <div class=" mx-auto m-6 mb-4 rounded-md shadow-lg  ">
            <table class="w-full rounded-md border-gray-300" wire:loading.class="opacity-50">
                <thead>
                    <tr class="bg-zinc-800/5 text-gray-700 text-left dark:text-white">
                        <th class="border-b border-gray-300 px-4 py-2">ID</th>
                        {{-- <th class="border-b border-gray-300 px-4 py-2">Name</th> --}}
                        <th class="border-b border-gray-300 px-4 py-2">Driver</th>
                        <th class="border-b border-gray-300 px-4 py-2">Vehicle</th>
                        <th class="border-b border-gray-300 px-4 py-2">Status</th>
                        <th class="border-b border-gray-300 px-4 py-2">Out Date & TIme</th>
                        <th class="border-b border-gray-300 px-4 py-2">Out Odometer</th>
                        <th class="border-b border-gray-300 px-4 py-2">In Date & TIme</th>
                        <th class="border-b border-gray-300 px-4 py-2">In Odometer</th>
                        <th class="border-b border-gray-300 px-4 py-2">Tolll Notice Number</th>
                        <th class="border-b border-gray-300 px-4 py-2">Action</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($assignments as $assignment)
                    <tr class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white">
                        <td class="border-b border-gray-300 px-4 py-3 font-medium ">{{ $assignment->id }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $assignment->driver->name }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $assignment->vehicle->reg_number }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $assignment->status }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $assignment->issued_datetime }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $assignment->out_odometer }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $assignment->returned_datetime ? '' : "Not
                            Returned" }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $assignment->in_odometer ? '' : "Not
                            Returned" }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 max-w-4">
                            <form wire:submit.prevent="submit({{ $assignment->id }})">
                                <div class="grid grid-cols-6 gap-4">
                                    <div class="col-span-4">
                                        <flux:input wire:model="toll_numbers.{{ $assignment->id }}.toll_number_1"
                                            type="text" />
                                    </div>
                                    <div class="col-span-2">
                                        <flux:input wire:model="toll_numbers.{{ $assignment->id }}.toll_number_2"
                                            type="text" />
                                    </div>
                                </div>
                            </form>
                        </td>
                        <td class="border-b border-gray-300 px-4 py-3">
                            <div>
                                <flux:button wire:click="submit({{ $assignment->id }})" variant="primary">Toll Form
                                </flux:button>
                            </div>
                            {{-- <div>
                                <flux:button wire:click="generateAgreement()">Generate Agreement
                                </flux:button>
                            </div> --}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            {{ $assignments->links() }}
        </div>
    </div>
</div>
