<x-app-layout>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Payment Details
                </h1>

                <div class="space-y-3">

                    <p>
                        <strong>Customer:</strong>
                        {{ $payment->appointment->customer_name }}
                    </p>

                    <p>
                        <strong>Service:</strong>
                        {{ $payment->appointment->service->service_name }}
                    </p>

                    <p>
                        <strong>Amount:</strong>
                        ₱{{ number_format($payment->amount, 2) }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ $payment->payment_status }}
                    </p>

                    <p>
                        <strong>Payment Method:</strong>
                        {{ $payment->payment_method }}
                    </p>

                </div>

                <div class="mt-6">

                    <a href="{{ route('payments.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">

                        Back
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>