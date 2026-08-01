<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Booking;
use App\Models\Payment;
use Flux\Flux;

new class extends Component

    use WithFileUploads;

    public $booking_id = '';
    public $payment_method = '';
    public $amount = '';
    public $proof;
    public $status = 'pending';
    public function bookings()
{
    return Booking::doesntHave('payment')
        ->with('user', 'field')
        ->latest()
        ->get();
}

public function updatedBookingId()
public function save()
{
    $this->validate([
        'booking_id' => 'required|exists:bookings,id',
        'payment_method' => 'required',
        'amount' => 'required|numeric',
        'proof' => 'nullable|image|max:2048',
        'status' => 'required',
    ]);

    $proof = null;

    if ($this->proof) {
        $proof = $this->proof->store('payments', 'public');
    }

    Payment::create([
        'booking_id'      => $this->booking_id,
        'payment_method'  => $this->payment_method,
        'amount'          => $this->amount,
        'proof'           => $proof,
        'status'          => $this->status,
        'payment_date'    => now(),
    ]);

    $this->reset();

    $this->status = 'pending';

    Flux::modal('create-payment')->close();

    $this->redirectRoute('payment.index', navigate: true);
}
{
    if ($this->booking_id) {

        $booking = Booking::find($this->booking_id);

        $this->amount = $booking->total_price;
    }
}