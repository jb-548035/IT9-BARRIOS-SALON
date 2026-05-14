<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                {{--Header--}}
                <h1 class="text-2xl font-bold mb-4">Service Details</h1>

                <div class="space-y-3">
                    <p><strong>Service Name:</strong> {{ $service->service_name }}</p>
                    <p><strong>Price:</strong> ₱{{ number_format($service->price, 2) }}</p>
                    <p><strong>Duration:</strong> {{ $service->duration }} minutes</p>
                    <p><strong>Description:</strong> {{ $service->description }}</p>
                </div>
                <div class="mt-6">
                    <a href="{{route('services.edit', $service)}}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Edit Service</a>
                    <a href="{{route('services.index')}}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back to Services</a> 
                </div>
            </div>
        </div>
    </div>
</x-app-layout>