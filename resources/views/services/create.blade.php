<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                {{--Header--}}
                <h1 class="text-2xl font-bold mb-4">Add New Service</h1>

                {{--Service Form--}}
                <form method="POST" action="{{route('services.store')}}">
                    @csrf
                    {{--Service Name--}}
                    <div class="mb-4">
                        <label for="service_name" class="block text-gray-700">Service Name:</label>
                        <input type="text" name="service_name" id="service_name" class="w-full border rounded p-2" value="{{ old('service_name') }}" required> 
                    </div>
                    {{--Price--}}
                    <div class="mb-4">
                        <label for="price" class="block text-gray-700">Price (₱):</label>
                        <input type="number" name="price" id="price" class="w-full border rounded p-2" value="{{ old('price') }}" step="0.01" min="0" required>
                    </div>
                    {{--Duration--}}
                    <div class="mb-4">
                        <label for="duration" class="block text-gray-700">Duration (minutes):</label>
                        <input type="number" name="duration" id="duration" class="w-full border rounded p-2" value="{{ old('duration') }}" min="1" required>
                    </div>
                    {{--Description--}}
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 mb-1">Description:</label>
                        <textarea name="description" id="description" class="w-full border rounded p-2" rows="4">{{ old('description') }}</textarea>
                    </div>
                    {{--Button--}}
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create Service</button>
                        <a href="{{route('services.index')}}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>