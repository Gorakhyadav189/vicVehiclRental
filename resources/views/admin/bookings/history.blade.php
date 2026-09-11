@include('components.header')

<div class="container py-5">

    <h1>Rental History</h1>

    <p>
        Your rental history is working.
    </p>

    @forelse($bookings as $booking)

        <div class="card mb-3 p-3">

            <h5>
                {{ $booking->booking_number }}
            </h5>

            <p>
                Vehicle:
                {{ $booking->vehicle->name ?? 'Vehicle' }}
            </p>

            <p>
                Pickup:
                {{ $booking->pickup_date->format('d M Y') }}
            </p>

            <p>
                Return:
                {{ $booking->drop_date->format('d M Y') }}
            </p>

            <p>
                Total:
                ₹{{ number_format($booking->total_amount, 2) }}
            </p>

            <p>
                Status:
                {{ ucfirst($booking->status) }}
            </p>

            <a
                href="{{ route('booking.summary', $booking->id) }}"
                class="btn btn-primary"
            >
                View Booking
            </a>

        </div>

    @empty

        <div class="alert alert-info">

            No rental history found.

        </div>

    @endforelse


    @if($bookings->hasPages())

        <div class="mt-4">

            {{ $bookings->links() }}

        </div>

    @endif

</div>

@include('components.footer')