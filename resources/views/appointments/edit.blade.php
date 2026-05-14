<x-app-layout>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Edit Appointment
                </h1>

                <form action="{{ route('appointments.update', $appointment) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- Service --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Service
                        </label>

                        <select name="service_id"
                                class="w-full border rounded p-2">

                            @foreach($services as $service)

                                <option value="{{ $service->id }}"
                                    {{ old('service_id', $appointment->service_id) == $service->id ? 'selected' : '' }}>

                                    {{ $service->service_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Customer Name --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Customer Name
                        </label>

                        <input type="text"
                               name="customer_name"
                               value="{{ old('customer_name', $appointment->customer_name) }}"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Contact --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Contact Number
                        </label>

                        <input type="text"
                               name="customer_number"
                               value="{{ old('customer_number', $appointment->customer_number) }}"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Date --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Appointment Date
                        </label>

                        <input type="date"
                               name="appointment_date"
                               value="{{ old('appointment_date', $appointment->appointment_date) }}"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Time --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Appointment Time
                        </label>

                        <input type="time"
                               name="appointment_time"
                               value="{{ old('appointment_time', $appointment->appointment_time) }}"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Status --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Status
                        </label>

                        <select name="status"
                                class="w-full border rounded p-2">

                            <option value="Pending"
                                {{ $appointment->status == 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="Confirmed"
                                {{ $appointment->status == 'Confirmed' ? 'selected' : '' }}>
                                Confirmed
                            </option>

                            <option value="Completed"
                                {{ $appointment->status == 'Completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="Cancelled"
                                {{ $appointment->status == 'Cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>

                        </select>

                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-2">

                        <button type="submit"
                                class="bg-yellow-500 text-white px-4 py-2 rounded">

                            Update
                        </button>

                        <a href="{{ route('appointments.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded">

                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>