<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl">
            <div class="bg-white p-6 rounded shadow">
                {{--Header--}}
                <h1 class="text-2xl font-bold mb-4">Edit Service</h1>

                {{--Service Update Form--}}
                <form method="POST" action="{{route('services.update', $service->id)}}">
                    @csrf
                    @method('PUT')
                    {{--Service Name--}}
                    <div class="mb-4">
                        <label for="service_name" class="block text-gray-700">Service Name:</label>
                        <input type="text" name="service_name" id="service_name" class="w-full border rounded px-3 py-2" value="{{ old('service_name', $service->service_name) }}" required>
                    </div>
                    {{--Price--}}
                    <div class="mb-4">
                        <label for="price" class="block text-gray-700">Price (₱):</label>
                        <input type="number" name="price" id="price" class="w-full border rounded px-3 py-2" value="{{ old('price', $service->price) }}" step="0.01" min="0" required>
                    </div>
                    {{--Duration--}}
                    <div class="mb-4">
                        <label for="duration" class="block text-gray-700">Duration (minutes):</label>
                        <input type="number" name="duration" id="duration" class="w-full border rounded px-3 py-2" value="{{ old('duration', $service->duration) }}" min="0" required>
                    </div>                    
                    {{--Description--}}
                     <div class="mb-4">
                        <label for="description" class="block font-semibold mb-1">Description:</label>
                        <textarea name="description" id="description" class="w-full border rounded px-3 py-2" rows="4">{{ old('description', $service->description) }}</textarea>
                    </div>
                    {{--Buttons--}}
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Service</button>
                        <a href="{{route('services.index')}}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>