<x-app-layout>
    <x-slot name="header">
        @include('includes.header')
    </x-slot>

    <div class="container p-5 mx-auto my-12 md:px-12">
        <h1 class="text-2xl mb-4">تعديل الموقع</h1>
        <hr class="mb-5" />

        {{-- نموذج تعديل الموقع --}}
        <form action="{{ route('place.update', $place->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>اسم الموقع</label>
                    <input type="text" name="name" value="{{ $place->name }}" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
                <div>
                    <label>اختر التصنيف</label>
                    <select name="category_id" class="w-full px-4 py-2 border rounded-lg">
                        @include('includes.category_list', ['selected' => $place->category_id])
                    </select>
                </div>
            </div>

            <div>
                <label>نبذة عن الموقع</label>
                <textarea name="overview" rows="5" class="w-full px-4 py-2 border rounded-lg">{{ $place->overview }}</textarea>
            </div>

            <div>
                <label>اختر صورة</label>
                <input type="file" name="image" class="form-control">
                @if($place->image)
                    <img src="{{ asset('storage/images/' . $place->image) }}" width="150" class="mt-2 rounded-lg shadow">
                @endif
            </div>

            <div>
                <label>العنوان</label>
                <input type="text" name="address" value="{{ $place->address }}" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>خط الطول</label>
                    <input type="number" step="any" name="longitude" id="longitude" value="{{ $place->longitude }}" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
                <div>
                    <label>خط العرض</label>
                    <input type="number" step="any" name="latitude" id="latitude" value="{{ $place->latitude }}" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
            </div>

            <div id="mapid" style="height: 350px;" class="mt-4 rounded-lg overflow-hidden border"></div>

            {{-- زر تحديث --}}
            <div class="mt-6">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500 w-40 h-10">
                    تحديث الموقع
                </button>
            </div>
        </form>

        {{-- زر الحذف --}}
        @if(Auth::id() === $place->user_id || Auth::user()->role === 'admin')
            <form action="{{ route('place.destroy', $place->id) }}" method="POST" class="flex mt-4 gap-4"
                onsubmit="return confirm('هل ترغب بالتأكيد من حذف هذا الموقع بشكل نهائي؟');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-500 w-40 h-10">
                    حذف الموقع
                </button>
            </form>
        @endif
    </div>

    {{-- روابط مكتبات Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/esri-leaflet@2.3.3/dist/esri-leaflet.js"></script>
    <script src="https://unpkg.com/esri-leaflet-geocoder@2.3.2/dist/esri-leaflet-geocoder.js"></script>

    {{-- كود الخريطة --}}
    <script>
        var map = L.map('mapid').setView([{{ $place->latitude }}, {{ $place->longitude }}], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var marker = L.marker([{{ $place->latitude }}, {{ $place->longitude }}], { draggable: true })
            .addTo(map)
            .bindPopup("{{ $place->name }}").openPopup();

        marker.on('dragend', function(e) {
            var latlng = e.target.getLatLng();
            document.getElementById('latitude').value = latlng.lat;
            document.getElementById('longitude').value = latlng.lng;
        });

        map.on('click', function(e) {
            var latlng = e.latlng;
            marker.setLatLng(latlng);
            document.getElementById('latitude').value = latlng.lat;
            document.getElementById('longitude').value = latlng.lng;
        });
    </script>
</x-app-layout>
