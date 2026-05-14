<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                {{--Header--}}
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold mb-4">Services</h1>
                    <a href="{{route('services.create')}}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Service</a>
                </div>

                {{--Services Table--}}
                <table class="w-full bg-white">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="py-2">Name</th>
                            <th class="py-2">Price</th>
                            <th class="py-2">Duration</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                            <tr>
                                <td class="border px-4 py-2">{{ $service->service_name }}</td>
                                <td class="border px-4 py-2">₱{{ number_format($service->price, 2) }}</td>
                                <td class="border px-4 py-2">{{ $service->duration }}</td>
                                <td class="border p-2 space-x-2">
                                    {{--View--}}
                                    <a href="{{route('services.show', $service)}}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded">View</a>
                                    
                                    {{--Edit--}}
                                    <a href="{{route('services.edit', $service)}}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded">Edit</a>

                                    {{--Delete Form--}}
                                    <form method="POST" action="{{route('services.destroy', $service)}}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded">Delete</button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="border px-4 py-2" colspan="4">No services found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>