<?php

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component {
    use AuthorizesRequests;

    public $show = false;
    public $title = 'Confirm Action';
    public $message = 'Are you sure you want to continue?';
    public $action = null; // Event name to emit
    public $itemId = null; // ID to pass
    public $policy = null; // E.g. 'delete'
    public $modelClass = null; // Fully-qualified class name (e.g. App\Models\User)

    // This method is called when the modal is opened
    #[On('openActionModal')]
    public function openActionModal($title, $message, $action, $itemId, $policy, $modelClass)
    {
        logger()->info('openActionModal called with parameters: ' . json_encode(func_get_args()));

        $this->title = $title;
        $this->message = $message;
        $this->action = $action;
        $this->itemId = $itemId;
        $this->policy = $policy;
        $this->modelClass = $modelClass;

        // Show the modal
        //$this->show = true;
        Flux::modal('action-confirm-modal')->show();
    }

    public function execute()
    {
        try {
            // Optional authorization
            if ($this->policy && $this->modelClass && $this->itemId) {
                $model = $this->modelClass::findOrFail($this->itemId);
                $this->authorize($this->policy, $model);
            }

            // Dispatch the action
            $this->dispatch($this->action, $this->itemId);
            $this->dispatch('notify', title: 'Success', message: 'Action completed successfully.', type: 'success');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            logger()->info('Authorization failed: ' . $e->getMessage());
            $this->dispatch('notify', title: 'Access Denied', message: 'You are not authorized to perform this action.', type: 'error');
        } catch (\Throwable $e) {
            logger()->error('An error occurred: ' . $e->getMessage());
            $this->dispatch('notify', title: 'Error', message: 'Something went wrong. Please try again.', type: 'error');
        }

        //$this->show = false;
        Flux::modal('action-confirm-modal')->close();
    }
}; ?>
<div>
    <flux:modal name="action-confirm-modal" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $title }}</flux:heading>
                <flux:text class="mt-2">
                    <p>{{ $message }}</p>
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel
                    </flux:button>
                </flux:modal.close>
                <flux:button wire:click="execute" variant="danger">Confirm</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
