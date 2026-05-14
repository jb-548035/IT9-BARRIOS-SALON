<x-app-layout>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                {{-- Header --}}
                <div class="flex justify-between items-center mb-4">

                    <h1 class="text-2xl font-bold">
                        Appointments
                    </h1>

                    <div class="flex gap-2">

                        {{-- CSV Export --}}
                        <a href="{{ route('appointments.export.csv') }}"
                        class="bg-green-500 text-white px-4 py-2 rounded">

                            Download CSV
                        </a>

                        {{-- PDF Export --}}
                        <a href="{{ route('appointments.export.pdf') }}"
                        class="bg-red-500 text-white px-4 py-2 rounded">

                            Download PDF
                        </a>

                        {{-- Add Appointment --}}
                        <a href="{{ route('appointments.create') }}"
                        class="bg-pink-500 text-white px-4 py-2 rounded">

                            Add Appointment
                        </a>

                    </div>

                </div>

                {{-- Appointment Table --}}
                <table class="w-full border">

                    <thead class="bg-gray-200">

                        <tr>

                            <th class="border p-2">Customer</th>

                            <th class="border p-2">Service</th>

                            <th class="border p-2">Date</th>

                            <th class="border p-2">Time</th>

                            <th class="border p-2">Status</th>

                            <th class="border p-2">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($appointments as $appointment)

                            <tr>

                                <td class="border p-2">
                                    {{ $appointment->customer_name }}
                                </td>

                                <td class="border p-2">
                                    {{ $appointment->service->service_name }}
                                </td>

                                <td class="border p-2">
                                    {{ $appointment->appointment_date }}
                                </td>

                                <td class="border p-2">
                                    {{ $appointment->appointment_time }}
                                </td>

                                <td class="border p-2">
                                    {{ $appointment->status }}
                                </td>

                                <td class="border p-2 space-x-2">

                                    {{-- View --}}
                                    <a href="{{ route('appointments.show', $appointment) }}"
                                       class="bg-blue-500 text-white px-3 py-1 rounded">

                                        View
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('appointments.edit', $appointment) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded">

                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('appointments.destroy', $appointment) }}"
                                          method="POST"
                                          class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Delete this appointment?')"
                                                class="bg-red-500 text-white px-3 py-1 rounded">

                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="border p-4 text-center">

                                    No appointments found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>