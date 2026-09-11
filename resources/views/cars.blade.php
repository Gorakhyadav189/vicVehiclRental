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
                    <label>Vehicle Type</label>

                    <select name="type">
                        <option value="">All Vehicles</option>

                        @foreach($vehicleTypes as $type)
                            <option
                                value="{{ $type }}"
                                @selected(request('type') == $type)
                            >
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="filter-field">
                    <label>Transmission</label>

                    <select name="transmission">
                        <option value="">All Transmissions</option>

                        @foreach($transmissions as $transmission)
                            <option
                                value="{{ $transmission }}"
                                @selected(request('transmission') == $transmission)
                            >
                                {{ ucfirst($transmission) }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="filter-field">
                    <label>Fuel Type</label>

                    <select name="fuel_type">
                        <option value="">All Fuel Types</option>

                        @foreach($fuelTypes as $fuelType)
                            <option
                                value="{{ $fuelType }}"
                                @selected(request('fuel_type') == $fuelType)
                            >
                                {{ ucfirst($fuelType) }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="filter-field">
                    <label>Sort By</label>

                    <select name="sort">
                        <option value="">Latest</option>

                        <option
                            value="low_to_high"
                            @selected(request('sort') == 'low_to_high')
                        >
                            Price: Low to High
                        </option>

                        <option
                            value="high_to_low"
                            @selected(request('sort') == 'high_to_low')
                        >
                            Price: High to Low
                        </option>
                    </select>
                </div>

            </div>


            <div class="filter-buttons">

                <button
                    type="submit"
                    class="search-filter-btn"
                >
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Search Vehicles
                </button>

                <a
                    href="{{ route('cars.index') }}"
                    class="clear-filter-btn"
                >
                    Clear Filters
                </a>

            </div>

        </div>

    </form>


    @if(request()->hasAny(['type', 'transmission', 'fuel_type', 'sort']))

        <div class="active-filters">

            <strong>Active Filters:</strong>

            @if(request('type'))
                Type: {{ ucfirst(request('type')) }}
            @endif

            @if(request('transmission'))
                | Transmission: {{ ucfirst(request('transmission')) }}
            @endif

            @if(request('fuel_type'))
                | Fuel: {{ ucfirst(request('fuel_type')) }}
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