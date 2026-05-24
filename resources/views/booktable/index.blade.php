@extends('layouts.app')

@section('content')
    <section id="booktable-list" class="py-5">
        <div class="container">

          
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-primary">Booked Tables</h2>
                <p class="text-muted fs-5">
                    View all <span class="fw-semibold">Table Reservations</span>
                </p>
            </div>

           
            <div class="card shadow-lg border-0" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                          
                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>People</th>
                                    <th>Message</th>
                                </tr>
                            </thead>

                          
                            <tbody>
                                @forelse ($booktables as $booking)
                                    <tr>
                                        <td class="fw-semibold">{{ $booking->name }}</td>
                                        <td>{{ $booking->email }}</td>
                                        <td>{{ $booking->phone }}</td>
                                        <td>{{ \Carbon\Carbon::parse($booking->date)->format('d M, Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($booking->time)->format('h:i A') }}</td>
                                        <td><span class="badge bg-primary fs-6">{{ $booking->people }}</span></td>
                                        <td>{{ $booking->message ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No bookings found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>
@endsection
