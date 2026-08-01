<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Payment;

new class extends Component
{
    use WithFileUploads;

    public $booking;
    public $booking_id = '';
    public $payment_method = '';
    public $amount = '';
    public $proof;

    public function mount($booking)
{
    $this->booking = $booking;
    $this->booking_id = $booking;
}
    public function save()
    {
        $this->validate([
            'payment_method' => 'required',
            'amount' => 'required|numeric|min:1',
            'proof' => 'nullable|image|max:2048',
        ]);

        $path = null;

        if ($this->proof) {
            $path = $this->proof->store('payments', 'public');
        }

        Payment::create([
            'booking_id' => $this->booking_id,
            'payment_method' => $this->payment_method,
            'amount' => $this->amount,
            'proof' => $path,
            'status' => 'pending',
            'payment_date' => now(),
        ]);

        session()->flash('success', 'Pembayaran berhasil disimpan.');

        $this->reset([
            'payment_method',
            'amount',
            'proof',
        ]);
    }

    public function render()
    {
        return view('components.payment.index');
    }
};

?>

<div class="max-w-4xl mx-auto space-y-6">

    <flux:heading size="xl">
        Pembayaran
    </flux:heading>

    <flux:subheading>
        Kelola data pembayaran booking.
    </flux:subheading>

    <flux:separator variant="subtle"/>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 rounded-lg px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <flux:card>
        <div class="space-y-4">

            <flux:select
                label="Metode Pembayaran"
                wire:model="payment_method"
            >
                <option value="">Pilih Metode</option>
                <option value="Transfer BCA">Transfer BCA</option>
                <option value="Transfer BRI">Transfer BRI</option>
                <option value="QRIS">QRIS</option>
            </flux:select>

            <flux:input
                label="Total Bayar"
                type="number"
                wire:model="amount"
            />

            <flux:input
                type="file"
                label="Upload Bukti Pembayaran"
                wire:model="proof"
            />

            <flux:button
                variant="primary"
                wire:click="save"
            >
                Simpan Pembayaran
            </flux:button>

        </div>
    </flux:card>

</div>