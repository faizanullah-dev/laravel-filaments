<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\Lead;

new #[Title('Leads Management')] class extends Component {
    use WithPagination;

    // Form properties
    public $name = '';
    public $email = '';
    public $phone = '';
    public $company = '';
    public $status = 'new';
    public $notes = '';

    // Edit mode
    public $editingId = null;
    public $showForm = false;

    // Search & Filter
    public $search = '';
    public $filterStatus = '';

    // Validation rules
    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'nullable|string',
        'company' => 'nullable|string',
        'status' => 'required|in:new,active,converted,closed',
        'notes' => 'nullable',
    ];

    // Reset form
    public function resetForm()
    {
        $this->reset(['name', 'email', 'phone', 'company', 'status', 'notes', 'editingId']);
        $this->showForm = false;
    }

    // Create new lead
    public function create()
    {
        $this->validate();

        Lead::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'status' => $this->status,
            'notes' => $this->notes,
        ]);

        session()->flash('message', 'Lead created successfully!');
        $this->resetForm();
    }

    // Edit lead
    public function edit($id)
    {
        $lead = Lead::findOrFail($id);
        $this->editingId = $id;
        $this->name = $lead->name;
        $this->email = $lead->email;
        $this->phone = $lead->phone;
        $this->company = $lead->company;
        $this->status = $lead->status;
        $this->notes = $lead->notes;
        $this->showForm = true;
    }

    // Update lead
    public function update()
    {
        $this->validate();

        $lead = Lead::findOrFail($this->editingId);
        $lead->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'status' => $this->status,
            'notes' => $this->notes,
        ]);

        session()->flash('message', 'Lead updated successfully!');
        $this->resetForm();
    }

    // Delete lead
    public function delete($id)
    {
        Lead::findOrFail($id)->delete();
        session()->flash('message', 'Lead deleted successfully!');
    }

    // Render component
    public function render()
    {
        $query = Lead::query();

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('company', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by status
        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $leads = $query->latest()->paginate(10);

        return view('components.leads.⚡index', [
            'leads' => $leads,
        ]);
    }
};
?>

<x-layouts.dashboard title="Leads" subtitle="Manage your leads">

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    <!-- Header Actions -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-start md:items-center">
        <div class="flex gap-4 flex-1">
            <input type="text" wire:model.live="search" placeholder="Search leads..."
                class="flex-1 max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">

            <select wire:model.live="filterStatus"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="new">New</option>
                <option value="active">Active</option>
                <option value="converted">Converted</option>
                <option value="closed">Closed</option>
            </select>
        </div>

        <button wire:click="$set('showForm', true)"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            + Add Lead
        </button>
    </div>

    <!-- Add/Edit Form -->
    @if ($showForm)
        <div class="mb-6 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">{{ $editingId ? 'Edit Lead' : 'Add New Lead' }}</h3>

            <form wire:submit.prevent="{{ $editingId ? 'update' : 'create' }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                        <input type="text" wire:model="name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('name')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" wire:model="email"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('email')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="text" wire:model="phone"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Company -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                        <input type="text" wire:model="company"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                        <select wire:model="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="new">New</option>
                            <option value="active">Active</option>
                            <option value="converted">Converted</option>
                            <option value="closed">Closed</option>
                        </select>
                        @error('status')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea wire:model="notes" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-4 flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        {{ $editingId ? 'Update' : 'Create' }}
                    </button>
                    <button type="button" wire:click="resetForm"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Leads Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Company</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($leads as $lead)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $lead->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $lead->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $lead->company ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $lead->phone ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'new' => 'bg-blue-100 text-blue-800',
                                    'active' => 'bg-green-100 text-green-800',
                                    'converted' => 'bg-purple-100 text-purple-800',
                                    'closed' => 'bg-gray-100 text-gray-800',
                                ];
                            @endphp
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $statusColors[$lead->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <button wire:click="edit({{ $lead->id }})"
                                class="text-blue-600 hover:text-blue-900">Edit</button>
                            <button wire:click="delete({{ $lead->id }})"
                                wire:confirm="Are you sure you want to delete this lead?"
                                class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No leads found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $leads->links() }}
    </div>

</x-layouts.dashboard>
