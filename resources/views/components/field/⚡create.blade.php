<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Field;
use App\Models\Category;

new class extends Component
{
    use WithFileUploads;

    public $name = '';
    public $category_id = '';
    public $price = '';
    public $description = '';
    public $image;

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;

        if ($this->image) {
            $imagePath = $this->image->store('fields', 'public');
        }

        Field::create([
            'name' => $this->name,
            'category_id' => $this->category_id,
            'price' => $this->price,
            'description' => $this->description,
            'image' => $imagePath,
        ]);

        $this->reset();
        // Tutup modal
        Flux::modal('create-field')->close();

        $this->redirectRoute('field.index', navigate: true);
    }

    public function categories()
    {
        return Category::orderBy('name')->get();
    }
};

?>

<div>
    <flux:modal name="create-field" class="md:w-2xl">

        <form wire:submit.prevent="save" class="space-y-5">

            <div>
                <flux:heading size="lg">
                    Tambah Lapangan
                </flux:heading>

                <flux:text>
                    Isi data lapangan futsal.
                </flux:text>
            </div>

            <flux:input
                label="Nama Lapangan"
                wire:model="name"
                placeholder="Contoh: Lapangan A"
            />

            <flux:select
                label="Kategori"
                wire:model="category_id"
            >
                <option value="">-- Pilih Kategori --</option>

                @foreach($this->categories() as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </flux:select>

            <flux:input
                label="Harga / Jam"
                type="number"
                wire:model="price"
            />

            <flux:textarea
                label="Deskripsi"
                wire:model="description"
            />

            <input
                type="file"
                wire:model="image"
                class="block w-full border rounded-lg p-2"
            >  
            @if ($image)
            <img
                src="{{ $image->temporaryUrl() }}"
                class="w-24 h-24 rounded-lg object-cover border mt-2"
            >
            @endif

            <div class="flex justify-end gap-2">

                <flux:modal.close>
                    <flux:button variant="ghost">
                        Batal
                    </flux:button>  
                </flux:modal.close>

                <flux:button
                    type="submit"
                    variant="primary"
                >
                    Simpan
                </flux:button>

            </div>

        </form>

    </flux:modal>
</div>