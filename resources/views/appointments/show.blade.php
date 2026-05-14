<x-app-layout>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Appointment Details
                </h1>

                <div class="space-y-3">

                    <p>
                        <strong>Customer:</strong>
                        {{ $appointment->customer_name }}
                    </p>

                    <p>
                        <strong>Service:</strong>
                        {{ $appointment->service->service_name }}
                    </p>

                    <p>
                        <strong>Contact:</strong>
                        {{ $appointment->customer_number }}
                    </p>

                    <p>
                        <strong>Date:</strong>
                        {{ $appointment->appointment_date }}
                    </p>

                    <p>
                        <strong>Time:</strong>
                        {{ $appointment->appointment_time }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ $appointment->status }}
                    </p>

                </div>

                <div class="mt-6">

                    <a href="{{ route('appointments.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">

                        Back
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>