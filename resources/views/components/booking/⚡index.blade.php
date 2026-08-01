<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use App\Models\Booking;

new class extends Component
{
    use WithPagination;

    #[Computed]
    public function bookings()
    {
        return Booking::with(['user', 'field'])
            ->latest()
            ->paginate(10);
    }

    public function delete($id)
    {
        Booking::findOrFail($id)->delete();

        session()->flash('success', 'Booking berhasil dihapus.');
    }
};

?>

<div class="max-w-7xl mx-auto space-y-4">

    <flux:heading size="xl">
        Data Booking
    </flux:heading>

    <flux:subheading>
        Kelola Booking Lapangan
    </flux:subheading>

    <flux:separator variant="subtle"/>

    @if(session()->has('success'))
        <div class="bg-green-100 text-green-700 border border-green-300 rounded-lg px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <flux:modal.trigger name="create-booking">
        <flux:button
            variant="primary"
            icon="plus"
        >
            Tambah Booking
        </flux:button>
    </flux:modal.trigger>

    <livewire:booking.create />
    <livewire:booking.edit />

    <div class="overflow-x-auto">

        <flux:table :paginate="$this->bookings">

            <flux:table.columns>

                <flux:table.column>Pelanggan</flux:table.column>
                <flux:table.column>Lapangan</flux:table.column>
                <flux:table.column>Tanggal</flux:table.column>
                <flux:table.column>Jam</flux:table.column>
                <flux:table.column>Total Harga</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>

            </flux:table.columns>

            <flux:table.rows>

                @forelse($this->bookings as $booking)

                    <flux:table.row :key="$booking->id">

                        <flux:table.cell>
                            {{ $booking->user->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $booking->field->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $booking->booking_date }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $booking->start_time }}
                            -
                            {{ $booking->end_time }}
                        </flux:table.cell>

                        <flux:table.cell>
                            Rp {{ number_format($booking->total_price,0,',','.') }}
                        </flux:table.cell>

                        <flux:table.cell>

                            @switch($booking->status)

                                @case('pending')
                                    <span class="text-yellow-600 font-semibold">
                                        Pending
                                    </span>
                                    @break

                                @case('confirmed')
                                    <span class="text-blue-600 font-semibold">
                                        Confirmed
                                    </span>
                                    @break

                                @case('completed')
                                    <span class="text-green-600 font-semibold">
                                        Completed
                                    </span>
                                    @break

                                @case('cancelled')
                                    <span class="text-red-600 font-semibold">
                                        Cancelled
                                    </span>
                                    @break

                            @endswitch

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
                                        wire:click="$dispatch('edit-booking', { id: {{ $booking->id }} })"
                                    >
                                    Bayar
                                </flux:menu.item>
                                <flux:menu.separator />
                                <flux:menu.item
                                icon="pencil"
                                wire:click="$dispatch('edit-booking', { id: {{ $booking->id }} })"
                                >
                                        Edit
                                    </flux:menu.item>

                                    <flux:menu.separator />

                                    <flux:menu.item
                                        variant="danger"
                                        icon="trash"
                                        wire:click="delete({{ $booking->id }})"
                                        wire:confirm="Yakin ingin menghapus booking ini?"
                                    >
                                        Hapus
                                    </flux:menu.item>

                                </flux:menu>

                            </flux:dropdown>

                        </flux:table.cell>

                    </flux:table.row>

                @empty

                    <flux:table.row>

                        <flux:table.cell colspan="7" class="text-center py-5">
                            Belum ada data booking.
                        </flux:table.cell>

                    </flux:table.row>

                @endforelse

            </flux:table.rows>

        </flux:table>

    </div>

</div>