@include('components.header')

<link rel="stylesheet" href="{{ asset('css/cars.css') }}">

<div class="cars-page">

    <div class="cars-header">
        <h1>Available Vehicles</h1>
        <p>Find the perfect vehicle for your journey.</p>
    </div>


    <form action="{{ route('cars.index') }}" method="GET">
        <div class="vehicle-filter-box">
            <div class="filter-grid">
                <div class="filter-field">
                    <label for="keyword">Keyword</label>
                    <input
                        id="keyword"
                        type="search"
                        name="keyword"
                        value="{{ request('keyword') }}"
                        placeholder="Name, brand or model"
                    >
                </div>

                <div class="filter-field">
                    <label for="vehicle_type">Vehicle Type</label>
                    <select id="vehicle_type" name="vehicle_type">
                        <option value="">All Vehicles</option>
                        @foreach($vehicleTypes as $type)
                            <option
                                value="{{ $type }}"
                                @selected(request('vehicle_type', request('type')) === $type)
                            >
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="fuel_type">Fuel Type</label>
                    <select id="fuel_type" name="fuel_type">
                        <option value="">All Fuel Types</option>
                        @foreach($fuelTypes as $fuelType)
                            <option
                                value="{{ $fuelType }}"
                                @selected(request('fuel_type') === $fuelType)
                            >
                                {{ ucfirst($fuelType) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="transmission">Transmission</label>
                    <select id="transmission" name="transmission">
                        <option value="">All Transmissions</option>
                        @foreach($transmissions as $transmission)
                            <option
                                value="{{ $transmission }}"
                                @selected(request('transmission') === $transmission)
                            >
                                {{ ucfirst($transmission) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="min_price">Minimum Price per Day</label>
                    <input
                        id="min_price"
                        type="number"
                        name="min_price"
                        min="0"
                        step="0.01"
                        value="{{ request('min_price') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="max_price">Maximum Price per Day</label>
                    <input
                        id="max_price"
                        type="number"
                        name="max_price"
                        min="0"
                        step="0.01"
                        value="{{ request('max_price') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="seats">Seats</label>
                    <input
                        id="seats"
                        type="number"
                        name="seats"
                        min="1"
                        step="1"
                        value="{{ request('seats') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="pickup_date">Pickup Date</label>
                    <input
                        id="pickup_date"
                        type="date"
                        name="pickup_date"
                        value="{{ request('pickup_date') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="drop_date">Drop Date</label>
                    <input
                        id="drop_date"
                        type="date"
                        name="drop_date"
                        value="{{ request('drop_date') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="sort">Sort By</label>
                    <select id="sort" name="sort">
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>
                            Newest
                        </option>
                        <option value="low_to_high" @selected(request('sort') === 'low_to_high')>
                            Price: Low to High
                        </option>
                        <option value="high_to_low" @selected(request('sort') === 'high_to_low')>
                            Price: High to Low
                        </option>
                    </select>
                </div>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="search-filter-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Search Vehicles
                </button>

                <a href="{{ route('cars.index') }}" class="clear-filter-btn">
                    Clear Filters
                </a>
            </div>
        </div>
    </form>

    @if($errors->any())
        <div class="filter-errors" role="alert">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(request()->hasAny([
        'keyword',
        'vehicle_type',
        'type',
        'fuel_type',
        'transmission',
        'min_price',
        'max_price',
        'seats',
        'pickup_date',
        'drop_date',
        'sort',
    ]))
        <div class="active-filters">
            <strong>Active Filters:</strong>
            @if(request('keyword'))
                <span>Keyword: {{ request('keyword') }}</span>
            @endif
            @if(request('vehicle_type', request('type')))
                <span>Type: {{ ucfirst(request('vehicle_type', request('type'))) }}</span>
            @endif
            @if(request('fuel_type'))
                <span>Fuel: {{ ucfirst(request('fuel_type')) }}</span>
            @endif
            @if(request('transmission'))
                <span>Transmission: {{ ucfirst(request('transmission')) }}</span>
            @endif
            @if(request('min_price'))
                <span>Min/day: ₹{{ request('min_price') }}</span>
            @endif
            @if(request('max_price'))
                <span>Max/day: ₹{{ request('max_price') }}</span>
            @endif
            @if(request('seats'))
                <span>Seats: {{ request('seats') }}</span>
            @endif
            @if(request('pickup_date') && request('drop_date'))
                <span>
                    Dates: {{ request('pickup_date') }} to {{ request('drop_date') }}
                </span>
            @endif
            @if(request('sort') && request('sort') !== 'newest')
                <span>
                    Sort: {{ request('sort') === 'low_to_high' ? 'Price: Low to High' : 'Price: High to Low' }}
                </span>
            @endif
        </div>
    @endif


    <div class="results-header">
        <h3>
            {{ $cars->total() }}
            {{ $cars->total() == 1 ? 'Vehicle' : 'Vehicles' }} Found
        </h3>
    </div>


    @if($cars->count())

        <div class="vehicle-grid">

            @foreach($cars as $car)

                <div class="vehicle-card">

                    @if($car->image)

                        <img
                           src="{{ asset('images/vehicles/' . $car->image) }}"
                            class="vehicle-image"
                            alt="{{ $car->vehicle_name }}"
                        >

                    @else

                        <div class="vehicle-no-image">
                            No Image Available
                        </div>

                    @endif


                    <div class="vehicle-content">

                        <h2 class="vehicle-name">
                            {{ $car->vehicle_name }}
                        </h2>

                        <p class="vehicle-model">
                            {{ $car->brand }} {{ $car->model }}
                        </p>

                        @if($car->approved_reviews_count > 0)
                            <div class="vehicle-rating" aria-label="Average rating {{ number_format($car->approved_reviews_avg_rating, 1) }} out of 5">
                                <i class="fa-solid fa-star"></i>
                                {{ number_format($car->approved_reviews_avg_rating, 1) }}
                                <span class="vehicle-rating-count">
                                    ({{ $car->approved_reviews_count }} {{ $car->approved_reviews_count === 1 ? 'review' : 'reviews' }})
                                </span>
                            </div>
                        @endif


                        <div class="vehicle-tags">

                            @if($car->vehicle_type)
                                <span class="vehicle-tag">
                                    {{ ucfirst($car->vehicle_type) }}
                                </span>
                            @endif

                            @if($car->fuel_type)
                                <span class="vehicle-tag">
                                    {{ ucfirst($car->fuel_type) }}
                                </span>
                            @endif

                            @if($car->transmission)
                                <span class="vehicle-tag">
                                    {{ ucfirst($car->transmission) }}
                                </span>
                            @endif

                        </div>


                        <div class="vehicle-info">

                            <p>
                                <strong>Seats:</strong>
                                {{ $car->seats }}
                            </p>

                        </div>


                        <span class="vehicle-price-label">
                            Starting from
                        </span>

                        <div class="vehicle-price">
                            ₹{{ number_format($car->price_per_day, 2) }}
                            <small>/ day</small>
                        </div>


                        <span class="vehicle-status">
                            ● Available
                        </span>


                        <a
                            href="{{ route('cars.show', $car->id) }}"
                            class="vehicle-details-btn"
                        >
                            View Details
                        </a>

                    </div>

                </div>

            @endforeach

        </div>


        <div class="pagination-wrapper">
            {{ $cars->links() }}
        </div>


    @else

        <div class="no-results">

            <h3>No Vehicles Found</h3>

            <p>
                No vehicles match your selected filters.
            </p>

            <a href="{{ route('cars.index') }}">
                View All Vehicles
            </a>

        </div>

    @endif

</div>
@include('components.footer')