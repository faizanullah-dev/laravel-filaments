# 📚 Livewire Dashboard - Learning Guide

Ye ek complete admin dashboard hai jo Livewire 3 (Volt) ke saath banaya gaya hai. Is guide se aap seekh kar apne khud ke modules bana sakte hain.

## 🎯 Project Structure

```
prolivewire/
├── app/
│   └── Models/
│       ├── Product.php          # Product model
│       └── Lead.php             # Lead model
├── database/
│   └── migrations/
│       ├── create_products_table.php
│       └── create_leads_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── dashboard.blade.php    # Main layout (Sidebar + Header)
│       ├── dashboard/
│       │   └── index.blade.php        # Dashboard home page
│       └── components/
│           ├── products/
│           │   └── ⚡index.blade.php   # Products CRUD module
│           └── leads/
│               └── ⚡index.blade.php   # Leads CRUD module
└── routes/
    └── web.php                        # All routes
```

## 🚀 Features

### ✅ Dashboard Layout
- **Sidebar Navigation** - Left side menu with active states
- **Header** - Top bar with title and user info
- **Responsive Design** - Mobile aur desktop dono pe kaam karta hai

### ✅ Products Module
- ➕ Add new products
- ✏️ Edit existing products
- 🗑️ Delete products
- 🔍 Search functionality
- 📄 Pagination
- ✔️ Form validation

### ✅ Leads Module
- ➕ Add new leads
- ✏️ Edit existing leads
- 🗑️ Delete leads
- 🔍 Search functionality
- 🎯 Filter by status (New, Active, Converted, Closed)
- 📄 Pagination
- ✔️ Form validation

## 📖 Kaise Kaam Karta Hai

### 1. Layout System
**File:** `resources/views/layouts/dashboard.blade.php`

```blade
<x-layouts.dashboard title="Page Title" subtitle="Page Subtitle">
    <!-- Your content here -->
</x-layouts.dashboard>
```

- Sidebar automatically active state show karta hai
- Header mein title aur subtitle dynamic hai
- `{{ $slot }}` mein aapka content render hota hai

### 2. Livewire Component Structure

Har Livewire component mein 2 parts hote hain:

#### Part 1: PHP Logic (Component Class)
```php
<?php
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;
    
    // Properties (reactive data)
    public $name = '';
    public $email = '';
    
    // Methods (actions)
    public function create() {
        // Create logic
    }
    
    public function render() {
        return view('component.view');
    }
};
?>
```

#### Part 2: Blade View (HTML)
```blade
<div>
    <input type="text" wire:model="name">
    <button wire:click="create">Save</button>
</div>
```

### 3. Important Livewire Directives

| Directive | Kya Karta Hai | Example |
|-----------|---------------|---------|
| `wire:model` | Two-way data binding | `<input wire:model="name">` |
| `wire:model.live` | Real-time binding (har keystroke pe) | `<input wire:model.live="search">` |
| `wire:click` | Click event handle karta hai | `<button wire:click="save">` |
| `wire:submit.prevent` | Form submit handle karta hai | `<form wire:submit.prevent="create">` |
| `wire:confirm` | Confirmation dialog | `wire:confirm="Are you sure?"` |

### 4. Validation

```php
protected $rules = [
    'name' => 'required|min:3',
    'email' => 'required|email',
    'price' => 'required|numeric|min:0',
];

public function create() {
    $this->validate();  // Validation check
    // Create logic
}
```

Blade mein error show karna:
```blade
@error('name')
    <span class="text-red-500">{{ $message }}</span>
@enderror
```

## 🎓 Apna Khud Ka Module Kaise Banayein

### Step 1: Migration Banao
```bash
php artisan make:migration create_customers_table
```

### Step 2: Model Banao
```bash
php artisan make:model Customer
```

Model mein fillable add karo:
```php
protected $fillable = ['name', 'email', 'phone'];
```

### Step 3: Livewire Component Banao
```bash
php artisan make:livewire Customers/Index
```

### Step 4: Component Code Likho
Products ya Leads component ko copy karke customize karo.

### Step 5: Route Add Karo
`routes/web.php` mein:
```php
Route::get('/customers', function () {
    return Volt::route('customers.⚡index');
})->name('customers.index');
```

### Step 6: Sidebar Mein Link Add Karo
`resources/views/layouts/dashboard.blade.php` mein navigation add karo.

## 🔥 Important Concepts

### Reactive Properties
```php
public $count = 0;  // Jab ye change hoga, UI automatically update hoga
```

### Pagination
```php
use WithPagination;

$products = Product::paginate(10);
```

Blade mein:
```blade
{{ $products->links() }}
```

### Search
```php
public $search = '';

Product::where('name', 'like', '%' . $this->search . '%')->get();
```

### Flash Messages
```php
session()->flash('message', 'Product created successfully!');
```

Blade mein:
```blade
@if (session()->has('message'))
    <div class="alert">{{ session('message') }}</div>
@endif
```

## 🎨 Tailwind CSS Classes

Is project mein Tailwind CSS use ho raha hai:
- `bg-blue-600` - Background color
- `text-white` - Text color
- `px-4 py-2` - Padding
- `rounded-lg` - Rounded corners
- `hover:bg-blue-700` - Hover effect
- `flex gap-4` - Flexbox with gap

## 🚦 Server Chalana

```bash
# Development server
composer dev

# Ya manually
php artisan serve
npm run dev
```

Dashboard access karo: `http://localhost:8000/dashboard`

## 📝 Next Steps

1. ✅ Is code ko achhe se samjho
2. ✅ Apna khud ka module banao (e.g., Customers, Orders)
3. ✅ Styling customize karo
4. ✅ Naye features add karo (e.g., Image upload, Export to Excel)

---

**Happy Coding! 🎉**

