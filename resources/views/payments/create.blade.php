<x-app-layout>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Add Payment
                </h1>

                <form action="{{ route('payments.store') }}"
                      method="POST">

                    @csrf

                    {{-- Appointment Selection --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Select Appointment
                        </label>

                        <select name="appointment_id"
                                class="w-full border rounded p-2">

                            <option value="">
                                -- Select Appointment --
                            </option>

                            @foreach($appointments as $appointment)

                                <option value="{{ $appointment->id }}"
                                    {{ old('appointment_id') == $appointment->id ? 'selected' : '' }}>

                                    {{ $appointment->customer_name }}
                                    -
                                    {{ $appointment->service->service_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Amount --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Amount
                        </label>

                        <input type="number"
                               step="0.01"
                               name="amount"
                               value="{{ old('amount') }}"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Payment Status --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Payment Status
                        </label>

                        <select name="payment_status"
                                class="w-full border rounded p-2">

                            <option value="Paid">
                                Paid
                            </option>

                            <option value="Unpaid">
                                Unpaid
                            </option>

                        </select>

                    </div>

                    {{-- Payment Method --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Payment Method
                        </label>

                        <input type="text"
                               name="payment_method"
                               value="{{ old('payment_method') }}"
                               placeholder="Cash, GCash, Card"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-2">

                        <button type="submit"
                                class="bg-pink-500 text-white px-4 py-2 rounded">

                            Save
                        </button>

                        <a href="{{ route('payments.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded">

                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>