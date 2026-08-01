<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use App\Models\Field;
use Illuminate\Support\Facades\Storage; 

new class extends Component
{
    use WithPagination;

    #[Computed]
    public function fields()
    {
        return Field::with('category')
            ->latest()
            ->paginate(10);
    }

    public function delete($id)
    {
        $field = Field::findOrFail($id);

        if ($field->image && Storage::disk('public')->exists($field->image)) {
            Storage::disk('public')->delete($field->image);
        }

        $field->delete();

        session()->flash('success', 'Data lapangan berhasil dihapus.');
    }
};

?>

<div class="max-w-7xl mx-auto space-y-4">

    <flux:heading size="xl">
        Data Lapangan
    </flux:heading>

    <flux:subheading>
        Kelola Data Lapangan Futsal
    </flux:subheading>

    <flux:separator variant="subtle" />

    <flux:modal.trigger name="create-field">
        <flux:button variant="primary" icon="plus">
            Tambah Lapangan
        </flux:button>
    </flux:modal.trigger>

    <livewire:field.create />
    <livewire:field.edit />

    <div class="overflow-x-auto">

        <flux:table :paginate="$this->fields">

            <flux:table.columns>
                <flux:table.column>Foto</flux:table.column>
                <flux:table.column>Nama Lapangan</flux:table.column>
                <flux:table.column>Kategori</flux:table.column>
                <flux:table.column>Harga / Jam</flux:table.column>
                <flux:table.column>Deskripsi</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>

                @forelse($this->fields as $field)

                    <flux:table.row :key="$field->id">

                        <flux:table.cell>
                            @if($field->image)
                                <img
                                    src="{{ asset('storage/'.$field->image) }}"
                                    class="w-16 h-16 object-cover rounded-lg border"
                                >
                            @else
                                <img
                                    src="https://placehold.co/64x64?text=No+Image"
                                    class="w-16 h-16 object-cover rounded-lg border"
                                >
                            @endif
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $field->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $field->category?->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            Rp {{ number_format($field->price,0,',','.') }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $field->description }}
                        </flux:table.cell>

                        <flux:table.cell>

                            <flux:dropdown>

                                <flux:button
                                    variant="ghost"
                                    icon="ellipsis-horizontal"
                                />

                                <flux:menu>
                                    <flux:menu.item
                                    icon="pencil"
                                    wire:click="$dispatch('edit-field', { id: {{ $field->id }} })"
                                >
                                    Edit
                                </flux:menu.item>

                                    <flux:menu.separator />

                                    <flux:menu.item
                                        variant="danger"
                                        icon="trash"
                                        wire:click="delete({{ $field->id }})"
                                        wire:confirm="Yakin ingin menghapus data ini?"
                                    >
                                        Hapus
                                    </flux:menu.item>

                                </flux:menu>

                            </flux:dropdown>

                        </flux:table.cell>

                    </flux:table.row>

                @empty

                    <flux:table.row>

                        <flux:table.cell colspan="6" class="text-center">
                            Belum ada data lapangan.
                        </flux:table.cell>

                    </flux:table.row>

                @endforelse

            </flux:table.rows>

        </flux:table>

    </div>

</div>