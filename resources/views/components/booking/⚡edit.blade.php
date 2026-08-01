<?php

use Livewire\Component;
use App\Models\Booking;
use App\Models\Field;
use Flux\Flux;

new class extends Component
{
    public $bookingId;

    public $field_id = '';
    public $booking_date = '';
    public $start_time = '';
    public $end_time = '';
    public $status = 'pending';
    public $total_price = 0;

    protected $listeners = [
        'edit-booking' => 'edit',
    ];

    public function fields()
    {
        return Field::orderBy('name')->get();
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);

        $this->bookingId = $booking->id;
        $this->field_id = $booking->field_id;
        $this->booking_date = $booking->booking_date;
        $this->start_time = $booking->start_time;
        $this->end_time = $booking->end_time;
        $this->status = $booking->status;
        $this->total_price = $booking->total_price;

        Flux::modal('edit-booking')->show();
    }

    public function updated($property)
    {
        if (
            in_array($property, ['field_id', 'start_time', 'end_time']) &&
            $this->field_id &&
            $this->start_time &&
            $this->end_time
        ) {

            $field = Field::find($this->field_id);

            if ($field) {

                $start = strtotime($this->start_time);
                $end   = strtotime($this->end_time);

                if ($end > $start) {

                    $hours = ($end - $start) / 3600;

                    $this->total_price = $hours * $field->price;
                }
            }
        }
    }

    public function update()
    {
        $this->validate([
            'field_id'     => 'required|exists:fields,id',
            'booking_date' => 'required|date',
            'start_time'   => 'required',
            'end_time'     => 'required|after:start_time',
            'status'       => 'required',
        ]);

        Booking::findOrFail($this->bookingId)->update([
            'field_id'     => $this->field_id,
            'booking_date' => $this->booking_date,
            'start_time'   => $this->start_time,
            'end_time'     => $this->end_time,
            'status'       => $this->status,
            'total_price'  => $this->total_price,
        ]);

        Flux::modal('edit-booking')->close();

        $this->redirectRoute('booking.index', navigate: true);
    }
};

?>

<div>

    <flux:modal name="edit-booking" class="md:w-2xl">

        <form wire:submit.prevent="update" class="space-y-5">

            <div>
                <flux:heading size="lg">
                    Edit Booking
                </flux:heading>

                <flux:text>
                    Ubah data booking lapangan.
                </flux:text>
            </div>

            <flux:select
                label="Lapangan"
                wire:model.live="field_id"
            >
                <option value="">-- Pilih Lapangan --</option>

                @foreach($this->fields() as $field)
                    <option value="{{ $field->id }}">
                        {{ $field->name }}
                    </option>
                @endforeach
            </flux:select>

            <flux:input
                type="date"
                label="Tanggal Booking"
                wire:model.live="booking_date"
            />

            <div class="grid grid-cols-2 gap-4">

                <flux:input
                    type="time"
                    label="Jam Mulai"
                    wire:model.live="start_time"
                />

                <flux:input
                    type="time"
                    label="Jam Selesai"
                    wire:model.live="end_time"
                />

            </div>

            <flux:select
                label="Status"
                wire:model="status"
            >
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </flux:select>

            <flux:input
                label="Total Harga"
                wire:model="total_price"
                readonly
            />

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