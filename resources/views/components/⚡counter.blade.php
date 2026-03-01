<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Counter Example')] class extends Component {
    // Counter ki value
    public $count = 0;

    // Increment function
    public function increment()
    {
        $this->count++;
    }

    // Decrement function
    public function decrement()
    {
        $this->count--;
    }

    // Reset function
    public function reset()
    {
        $this->count = 0;
    }
};
?>

<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Counter Component</h2>

    <!-- Counter Display -->
    <div class="text-center mb-6">
        <div class="text-6xl font-bold text-blue-600">
            {{ $count }}
        </div>
        <p class="text-gray-600 mt-2">Current Count</p>
    </div>

    <!-- Buttons -->
    <div class="flex gap-3 justify-center">
        <button wire:click="decrement" class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
            - Minus
        </button>

        <button wire:click="reset" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
            Reset
        </button>

        <button wire:click="increment"
            class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
            + Plus
        </button>
    </div>

    <!-- Info -->
    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
        <p class="text-sm text-gray-700">
            <strong>Ye component kaise kaam karta hai:</strong><br>
            - <code class="bg-gray-200 px-1 rounded">wire:click</code> button click ko handle karta hai<br>
            - <code class="bg-gray-200 px-1 rounded">$count</code> reactive property hai<br>
            - Jab value change hoti hai, automatically UI update hota hai
        </p>
    </div>
</div>
