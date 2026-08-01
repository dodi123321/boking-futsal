<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Field;
use App\Models\Category;
use Flux\Flux;

new class extends Component
{
    use WithFileUploads;

    public $fieldId;
    public $name = '';
    public $category_id = '';
    public $price = '';
    public $description = '';
    public $image;
    public $oldImage;

    protected $listeners = [
        'edit-field' => 'edit',
    ];

    public function edit($id = null)
    {
        $field = Field::findOrFail($id);

        $this->fieldId = $field->id;
        $this->name = $field->name;
        $this->category_id = $field->category_id;
        $this->price = $field->price;
        $this->description = $field->description;
        $this->oldImage = $field->image;

        Flux::modal('edit-field')->show();
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        $field = Field::findOrFail($this->fieldId);

        if ($this->image) {
            $this->oldImage = $this->image->store('fields', 'public');
        }

        $field->update([
            'name' => $this->name,
            'category_id' => $this->category_id,
            'price' => $this->price,
            'description' => $this->description,
            'image' => $this->oldImage,
        ]);

        Flux::modal('edit-field')->close();

        $this->redirectRoute('field.index', navigate: true);
    }

    public function categories()
    {
        return Category::orderBy('name')->get();
    }
};

?>

<div>

    <flux:modal name="edit-field" class="md:w-2xl">

        <form wire:submit.prevent="update" class="space-y-5">

            <flux:heading size="lg">
                Edit Lapangan
            </flux:heading>

            <flux:input
                label="Nama Lapangan"
                wire:model="name"
            />

            <flux:select
                label="Kategori"
                wire:model="category_id"
            >
                @foreach($this->categories() as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </flux:select>

            <flux:input
                label="Harga"
                type="number"
                wire:model="price"
            />

            <flux:textarea
                label="Deskripsi"
                wire:model="description"
            />

            <div>

                <label class="block text-sm mb-2">
                    Foto Lapangan
                </label>

                <input
                    type="file"
                    wire:model="image"
                    class="w-full border rounded-lg p-2"
                >

                @if($image)

                    <img
                        src="{{ $image->temporaryUrl() }}"
                        class="w-24 h-24 mt-3 rounded-lg object-cover"
                    >

                @elseif($oldImage)

                    <img
                        src="{{ asset('storage/'.$oldImage) }}"
                        class="w-24 h-24 mt-3 rounded-lg object-cover"
                    >

                @endif

            </div>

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
                    Update
                </flux:button>

            </div>

        </form>

    </flux:modal>

</div>