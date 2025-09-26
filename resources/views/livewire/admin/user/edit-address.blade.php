<div class="pt-4 pb-6 px-6 max-[767px]:px-4 h-[calc(100%-100.8px)] outer-tabs flex-1 overflow-y-auto">
    <livewire:components.breadcrumb :links="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'User Management', 'url' => route('admin.user.index')],
        ['label' => $address->addressable->custom_id, 'url' => route('admin.user.show', $address->addressable_id)],
        ['label' => $address->custom_id, 'url' => null],
    ]" />

    <div class="rounded-xl bg-white border border-[#E7E7E7] flex flex-col">
        <div class="flex items-center justify-between py-4 px-6 border-b border-[#E7E7E7]">
            <h1 class="text-sm lg:text-lg font-bold">Edit Address</h1>
            <x-button wire:click.prevent="update"
                class="bg-[#FFCD05] font-medium text-sm lg:text-base py-2 px-6 lg:py-3.5 lg:px-14 rounded-xl block cursor-pointer">
                Save
            </x-button>
        </div>
        <div class="px-6 sm:px-6 w-full flex-grow overflow-auto">
            <div class="pt-6 py-[30px] flex flex-col lg:flex-row items-center lg:items-start">
                <form wire:submit.prevent="update" class="space-y-4 w-full" x-cloak>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="text-left relative w-full mb-5">
                            <x-label for="type" value="Type" required="true" />
                            <x-select model="type" name="type" id="type" selected="{{ $this->address->type }}"
                                :options="$types" class="home-select-field" wire:change="$refresh" />
                            <x-error field="type" />
                        </div>

                        @if ($type === 'other')
                            <div class="text-left w-full">
                                <x-label for="other_address_name" value="Other Address Name" required="true" />
                                <x-input type="text" id="other_address_name" name="other_address_name"
                                    model="other_address_name" class="text-base font-normal"
                                    placeholder="Enter Other Address Name" />
                                <x-error field="other_address_name" />
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="text-left w-full relative overflow-visible">
                            <x-label for="address_line" value="Address" required="true" />
                            <x-input type="text" id="autocomplete" name="autocomplete"
                                value="{{ $address->address }}" class="text-base font-normal z-10"
                                placeholder="Enter Address" />
                            <x-input type="hidden" id="address_line" name="address_line" model="address_line" />
                            <x-error field="address_line" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <x-input type="text" label="Postal Code" id="postal_code" name="postal_code" model="postal_code"
                            class="font-normal text-gray-500 !px-4 pointer-events-none cursor-not-allowed" placeholder="Postal Code" />

                        <x-input type="text" label="City" id="city" name="city" model="city"
                            class="font-normal text-gray-500 !px-4 pointer-events-none cursor-not-allowed" placeholder="City" />

                        <x-input type="text" label="State" id="state" name="state" model="state"
                            class="font-normal text-gray-500 !px-4 pointer-events-none cursor-not-allowed" placeholder="State" />

                        <x-input type="text" label="Country" id="country" name="country" model="country"
                            class="font-normal text-gray-500 !px-4 pointer-events-none cursor-not-allowed" placeholder="Country" />

                        <x-input type="text" label="Latitude" id="latitude" name="latitude" model="latitude"
                            class="font-normal text-gray-500 !px-4 pointer-events-none cursor-not-allowed" placeholder="Latitude" />

                        <x-input type="text" label="Longitude" id="longitude" name="longitude" model="longitude"
                            class="font-normal text-gray-500 !px-4 pointer-events-none cursor-not-allowed" placeholder="Longitude" />
                    </div>

                    <div id="map-container" class="h-64 w-full" wire:ignore>
                        <div id="map" class="h-full w-full"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        if (typeof map === 'undefined') {
            var map, marker, autocomplete;
        }

        function loadGoogleMaps() {
            return new Promise((resolve, reject) => {
                if (window.google && window.google.maps) return resolve();

                // Check if already added to DOM
                const existingScript = document.querySelector('script[src*="maps.googleapis.com"]');
                if (existingScript) {
                    existingScript.addEventListener('load', resolve);
                    existingScript.addEventListener('error', reject);
                    return;
                }

                const script = document.createElement('script');
                script.src =
                    `https://maps.googleapis.com/maps/api/js?key={{ config('constant.google_map_key') }}&libraries=places,marker`;
                script.async = true;
                script.defer = true;
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        async function initMap() {
            try {
                await loadGoogleMaps();

                const mapEl = document.getElementById('map');
                const input = document.getElementById('autocomplete');
                if (!mapEl || !input) return;

                const lat = Number(document.getElementById('latitude')?.value ?? 0);
                const lng = Number(document.getElementById('longitude')?.value ?? 0);
                const zoom = (lat && lng) ? 15 : 2;

                map = new google.maps.Map(mapEl, {
                    center: {
                        lat,
                        lng
                    },
                    zoom: zoom,
                    streetViewControl: false,
                    mapTypeControl: false,
                    mapId: 'EditAddress'
                });

                marker = new google.maps.marker.AdvancedMarkerElement({
                    map,
                    position: {
                        lat,
                        lng
                    },
                    gmpDraggable: true
                });

                marker.addListener('gmp-dragend', (event) => {
                    updateLocationFromLatLng(event.latLng);
                });

                map.addListener('click', (e) => {
                    marker.position = e.latLng;
                    updateLocationFromLatLng(e.latLng);
                });

                autocomplete = new google.maps.places.Autocomplete(input, {
                    // types: ['geocode']
                });
                autocomplete.addListener('place_changed', () => {
                    const place = autocomplete.getPlace();
                    if (!place.geometry) return;
                    updateLocationFromPlace(place);
                });
            } catch (error) {
                console.error('Google Maps failed to load:', error);
            }
        }

        function updateLocationFromPlace(place) {
            const components = {};
            place.address_components.forEach(component => {
                const type = component.types[0];
                components[type] = component.long_name;
            });

            const lat = place.geometry.location.lat();
            const lng = place.geometry.location.lng();

            updateLivewireFields({
                address_line: place.formatted_address,
                latitude: lat,
                longitude: lng,
                postal_code: components.postal_code || '',
                city: components.locality || components.sublocality || '',
                state: components.administrative_area_level_1 || '',
                country: components.country || ''
            });

            const input = document.getElementById('autocomplete');
            if (input) {
                input.value = place.formatted_address;
            }

            if (map && marker) {
                marker.position = {
                    lat,
                    lng
                };
                map.setCenter({
                    lat,
                    lng
                });
                map.setZoom(15);
            }
        }

        function updateLocationFromLatLng(latLng) {
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                location: latLng
            }, (results, status) => {
                if (status === 'OK' && results[0]) {
                    updateLocationFromPlace(results[0]);
                }
            });
        }

        function updateLivewireFields(data) {
            Object.entries(data).forEach(([field, value]) => {
                const el = document.querySelector(`[name="${field}"]`);
                if (el) {
                    el.value = value;
                    el.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        }

        function observeAndFixAutocompleteDropdown() {
            const input = document.getElementById('autocomplete');
            const observer = new MutationObserver(() => fixPacPosition(input));
            if (input) {
                observer.observe(input, {
                    attributes: true,
                    childList: true,
                    subtree: true
                });
            }

            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    fixPacPosition(input);
                }
            });

            document.addEventListener('keydown', () => fixPacPosition(input));
            window.addEventListener('scroll', () => fixPacPosition(input), true);
            window.addEventListener('resize', () => fixPacPosition(input));
        }

        function fixPacPosition(input) {
            const pacContainers = document.querySelectorAll('.pac-container');

            if (pacContainers.length > 1) {
                // Remove all but the last one
                pacContainers.forEach((pac, index) => {
                    if (index < pacContainers.length - 1) {
                        pac.remove();
                    }
                });
            }

            const pac = document.querySelector('.pac-container');
            if (input && pac) {
                const rect = input.getBoundingClientRect();
                pac.style.width = rect.width + 'px';
                pac.style.position = 'absolute';
                pac.style.top = `${rect.top + rect.height + window.scrollY}px`;
                pac.style.left = `${rect.left + window.scrollX}px`;
                pac.style.zIndex = 10000;
            }
        }

        function updateAddressFiled() {
            document.getElementById('autocomplete').addEventListener('keyup', function() {
                const el = document.querySelector(`[name="address_line"]`);
                if (el) {
                    el.value = this.value;
                    el.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        }

        document.addEventListener('livewire:navigated', () => {
            setTimeout(() => {
                if (document.getElementById('map-container')) {
                    initMap();
                }

                updateAddressFiled();
            }, 100);
        });

        window.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById('map-container')) {
                initMap();
            }

            updateAddressFiled();
        });

        window.addEventListener('scroll', () => {
            observeAndFixAutocompleteDropdown();
            updateAddressFiled();
        }, true);
    </script>
@endpush
