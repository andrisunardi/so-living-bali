<?php

use App\Enums\Property\PropertyListingType;
use App\Enums\Property\PropertyRentalType;
use App\Enums\Property\PropertyStatus;
use App\Livewire\Component;
use App\Services\PropertyService;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Attributes\Url;

new #[Lazy] class extends Component {
    public string $area = '';

    #[Url(except: [])]
    public array $districts = [];

    #[Url(except: [])]
    public array $areas = [];

    #[Reactive]
    public ?string $availableDate = null;

    #[Url(except: [])]
    public array $bedrooms = [];

    #[Url(except: null)]
    public ?int $livingStyle = null;

    public ?int $rentalType = null;

    #[Url(except: [])]
    public array $prices = [];

    public function properties(): object
    {
        $statuses = [PropertyStatus::AcceptUpper->value, PropertyStatus::AcceptPremium->value];
        $listingTypes = [PropertyListingType::ForRent->value, PropertyListingType::ForRentAndSale->value];

        $rentalTypes = [];

        if ($this->rentalType == PropertyRentalType::Monthly->value) {
            $rentalTypes = [PropertyRentalType::Monthly->value, PropertyRentalType::Both->value];
        }

        if ($this->rentalType == PropertyRentalType::Yearly->value) {
            $rentalTypes = [PropertyRentalType::Yearly->value, PropertyRentalType::Both->value];
        }

        dd($this->availableDate);

        $service = new PropertyService();
        // prettier-ignore
        $properties = $service->index(
            availableDate: $this->availableDate,
            districts: $this->districts,
            areas: $this->areas,
            bedrooms: $this->bedrooms,
            livingStyle: $this->livingStyle,
            rentalTypes: $rentalTypes,
            listingTypes: $listingTypes,
            prices: $this->prices,
            statuses: $statuses,
            paginate: true,
            perPage: 12,
        );

        $properties->loadMissing(['area', 'district', 'image']);

        return $properties;
    }

    #[On('districts-changed')]
    public function handleDistrictsChanged(array $districts = []): void
    {
        $this->districts = $districts;
        $this->resetPage();
    }

    #[On('areas-changed')]
    public function handleAreasChanged(array $areas = []): void
    {
        $this->areas = $areas;
        $this->resetPage();
    }

    #[On('bedrooms-changed')]
    public function handleBedroomsChanged(array $bedrooms = []): void
    {
        $this->bedrooms = $bedrooms;
        $this->resetPage();
    }

    #[On('living-style-changed')]
    public function handleLivingStyleChanged(?int $livingStyle = null): void
    {
        $this->livingStyle = $livingStyle;
        $this->resetPage();
    }

    #[On('rental-type-changed')]
    public function handleRentalTypeChanged(?int $rentalType = null): void
    {
        $this->rentalType = $rentalType;
        $this->resetPage();
    }

    #[On('prices-changed')]
    public function handlePricesChanged(array $prices = []): void
    {
        $this->prices = $prices;
        $this->resetPage();
    }

    public function updatedAvailableDate(): void
    {
        $this->resetPage();
    }
};
?>

@placeholder
    <section class="py-5">
        <div class="container-md">
            <div class="d-flex flex-column gap-4">
                <div>
                    <div class="placeholder-glow">
                        <span class="placeholder col-6"></span>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                    @for ($i = 0; $i < 8; $i++)
                        <div class="col">
                            <div class="ratio ratio-16x9 overflow-hidden">
                                <div class="placeholder-glow">
                                    <div class="placeholder w-100 h-100 rounded"></div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <div class="placeholder-glow">
                                    <span class="placeholder col-4"></span>
                                </div>
                            </div>

                            <div class="mt-3">
                                <div class="placeholder-glow">
                                    <span class="placeholder col-8"></span>
                                </div>
                            </div>

                            <div class="d-flex gap-3 mt-3">
                                <div class="placeholder-glow">
                                    <span class="placeholder col-3 rounded"></span>
                                </div>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-3 rounded"></span>
                                </div>
                            </div>

                            <div class="mt-3 d-grid gap-2">
                                <div class="placeholder-glow">
                                    <span class="placeholder col-6"></span>
                                </div>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-6"></span>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>
@endplaceholder

<section class="py-5">
    <div class="container-md">
        @php($properties = $this->properties())
        <div class="d-flex flex-column gap-4">
            <div>
                <p class="mb-0">
                    {!! trans('property.property_count', [
                        'count' => $properties->total(),
                        'area' => $area ?: 'all areas',
                    ]) !!}
                </p>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                @foreach ($properties as $property)
                    <div class="col" wire:key="property-{{ $property['id'] }}">
                        <div class="ratio ratio-16x9 overflow-hidden">
                            <a draggable="false" href="{{ route('property.detail', ['slug' => $property['slug']]) }}"
                                wire:navigate>
                                <img draggable="false" loading="lazy" decoding="async"
                                    class="img-fluid w-100 h-100 object-fit-cover rounded user-select-none pe-none"
                                    src="{{ $property->image->image_url ?? asset('images/placeholder.png') }}"
                                    alt="{{ trans('property.property') }} - {{ $property->name }} - {{ config('constants.meta.title') }}"
                                    onerror="this.onerror=null; this.src='/images/placeholder.png';" />

                                {{-- <div class="position-absolute top-0 start-0 w-100">
                                    <span class="bg-sand px-2 rounded-top-start rounded-bottom-end">
                                        <small>{{ trans('property.inquiry_availability') }}</small>
                                    </span>
                                </div> --}}
                            </a>
                        </div>

                        <div class="mt-3">
                            <span class="fas fa-location-dot fa-fw"></span>
                            @if ($property->area || $property->district)
                                {{ $property->area?->name ?? $property->district?->name }}
                            @endif
                        </div>

                        <h2 class="h6 mt-3">
                            <a draggable="false" class="text-body"
                                href="{{ route('property.detail', ['slug' => $property->slug]) }}" wire:navigate>
                                {{ $property->name }}
                            </a>
                        </h2>

                        <div class="d-flex text-nowrap gap-2">
                            <span class="px-2 py-1 small rounded bg-sand">
                                <span class="fas fa-code fa-fw fa-xs text-success"></span>
                                <span class="text-black small">{{ $property->code }}</span>
                            </span>

                            <span class="px-2 py-1 small rounded bg-sand">
                                <span class="fas fa-location-dot fa-fw fa-xs text-success"></span>
                                <span class="text-black small">
                                    @if ($property->area || $property->district)
                                        {{ $property->area?->name ?? $property->district?->name }}
                                    @endif
                                </span>
                            </span>

                            <span class="px-2 py-1 small rounded bg-sand">
                                <span class="fas fa-bed fa-fw fa-xs text-success"></span>
                                <span class="text-black small">{{ $property->bedroom?->description() ?? 0 }}</span>
                            </span>
                        </div>

                        <div class="mt-3 d-grid gap-2">
                            @if ($property->rental_type == PropertyRentalType::Both || $property->rental_type == PropertyRentalType::Monthly)
                                <div class="d-flex justify-content-between">
                                    <span class="fw-medium">{{ Str::currency($property->monthly_price) }}</span>
                                    <span class="text-secondary">{{ trans('property.per_month') }}</span>
                                </div>
                            @endif
                            @if ($property->rental_type == PropertyRentalType::Both || $property->rental_type == PropertyRentalType::Yearly)
                                <div class="d-flex justify-content-between">
                                    <span class="fw-medium">{{ Str::currency($property->yearly_price) }}</span>
                                    <span class="text-secondary">{{ trans('property.per_year') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($properties->hasPages())
                <div>
                    {{ $properties->links('pagination') }}
                </div>
            @endif
        </div>
    </div>
</section>
