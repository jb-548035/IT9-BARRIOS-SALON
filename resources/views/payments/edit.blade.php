<x-app-layout>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Edit Payment
                </h1>

                <form action="{{ route('payments.update', $payment) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- Appointment --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Appointment
                        </label>

                        <select name="appointment_id"
                                class="w-full border rounded p-2">

                            @foreach($appointments as $appointment)

                                <option value="{{ $appointment->id }}"
                                    {{ old('appointment_id', $payment->appointment_id) == $appointment->id ? 'selected' : '' }}>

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
                               value="{{ old('amount', $payment->amount) }}"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Payment Status --}}
                    <div class="mb-4">

                        <label class="block font-semibold mb-1">
                            Payment Status
                        </label>

                        <select name="payment_status"
                                class="w-full border rounded p-2">

                            <option value="Paid"
                                {{ $payment->payment_status == 'Paid' ? 'selected' : '' }}>

                                Paid

                            </option>

                            <option value="Unpaid"
                                {{ $payment->payment_status == 'Unpaid' ? 'selected' : '' }}>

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
                               value="{{ old('payment_method', $payment->payment_method) }}"
                               class="w-full border rounded p-2">

                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-2">

                        <button type="submit"
                                class="bg-yellow-500 text-white px-4 py-2 rounded">

                            Update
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