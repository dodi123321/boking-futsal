<?php

use Livewire\Component;
use App\Models\Booking;
use App\Models\Field;
use Flux\Flux;

new class extends Component
{
    public $field_id = '';
    public $booking_date = '';
    public $start_time = '';
    public $end_time = '';
    public $status = 'pending';

    public function fields()
    {
        return Field::orderBy('name')->get();
    }

    public function save()
    {
        $this->validate([
            'field_id' => 'required|exists:fields,id',
            'booking_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

       // Cek apakah jadwal bentrok
            $exists = Booking::where('field_id', $this->field_id)
            ->where('booking_date', $this->booking_date)
            ->where(function ($query) {
                $query->where('start_time', '<', $this->end_time)
              ->where('end_time', '>', $this->start_time);
            })
            ->exists();
        if ($exists) {
            $this->addError(
            'start_time',
            'Lapangan sudah dibooking pada jam tersebut.'
        );
        return;
    }
    $field = Field::findOrFail($this->field_id);

    $start = strtotime($this->start_time);
    $end = strtotime($this->end_time);

    $hours = ($end - $start) / 3600;

    $total = $hours * $field->price;

    Booking::create([
            'user_id' => auth()->id(),
            'field_id' => $this->field_id,
            'booking_date' => $this->booking_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'total_price' => $total,
            'status' => $this->status,
        ]);

        $this->reset();

        Flux::modal('create-booking')->close();

        $this->redirectRoute('booking.index', navigate: true);
    }
};

?>

<div>

    <flux:modal name="create-booking" class="md:w-2xl">

        <form wire:submit.prevent="save" class="space-y-5">

            <div>

                <flux:heading size="lg">
                    Tambah Booking
                </flux:heading>

                <flux:text>
                    Silakan isi data booking.
                </flux:text>

            </div>

            <flux:select
                label="Lapangan"
                wire:model="field_id"
            >

                <option value="">-- Pilih Lapangan --</option>

                @foreach($this->fields() as $field)

                    <option value="{{ $field->id }}">
                        {{ $field->name }}
                    </option>

                @endforeach

            </flux:select>

            <flux:input
                label="Tanggal Booking"
                type="date"
                wire:model="booking_date"
            />

            <flux:input
                label="Jam Mulai"
                type="time"
                wire:model="start_time"
            />

            <flux:input
                label="Jam Selesai"
                type="time"
                wire:model="end_time"
            />

            <flux:select
                label="Status"
                wire:model="status"
            >

                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>

            </flux:select>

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