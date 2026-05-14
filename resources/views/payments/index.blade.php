<x-app-layout>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                {{-- Header --}}
                <div class="flex justify-between items-center mb-4">

                    <h1 class="text-2xl font-bold">
                        Payments
                    </h1>

                    <a href="{{ route('payments.create') }}"
                       class="bg-pink-500 text-white px-4 py-2 rounded">

                        Add Payment
                    </a>

                </div>

                {{-- Payment Table --}}
                <table class="w-full border">

                    <thead class="bg-gray-200">

                        <tr>

                            <th class="border p-2">Customer</th>

                            <th class="border p-2">Service</th>

                            <th class="border p-2">Amount</th>

                            <th class="border p-2">Status</th>

                            <th class="border p-2">Method</th>

                            <th class="border p-2">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            <tr>

                                <td class="border p-2">
                                    {{ $payment->appointment->customer_name }}
                                </td>

                                <td class="border p-2">
                                    {{ $payment->appointment->service->service_name }}
                                </td>

                                <td class="border p-2">
                                    ₱{{ number_format($payment->amount, 2) }}
                                </td>

                                <td class="border p-2">

                                    @if($payment->payment_status == 'Paid')

                                        <span class="bg-green-500 text-white px-2 py-1 rounded">
                                            Paid
                                        </span>

                                    @else

                                        <span class="bg-red-500 text-white px-2 py-1 rounded">
                                            Unpaid
                                        </span>

                                    @endif

                                </td>

                                <td class="border p-2">
                                    {{ $payment->payment_method }}
                                </td>

                                <td class="border p-2 space-x-2">

                                    {{-- View --}}
                                    <a href="{{ route('payments.show', $payment) }}"
                                       class="bg-blue-500 text-white px-3 py-1 rounded">

                                        View
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('payments.edit', $payment) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded">

                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('payments.destroy', $payment) }}"
                                          method="POST"
                                          class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Delete this payment?')"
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

                                    No payment records found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>