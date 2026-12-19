/* =========================================================
   Default new cars stock (pehli dafa website kholne par yeh cars aati hain)
   Baad mein admin.html se cars add / edit / delete karein.
   Prices sirf sample hain.
   ========================================================= */
var DEFAULT_CARS = [
    {
        id: 1, brand: 'Toyota', model: 'Corolla', variant: 'Altis X 1.6', year: 2026, price: 6999000,
        body_type: 'Sedan', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 1600, seats: 5,
        mileage: '12-14 km/l', colors: 'Super White, Silver Metallic, Black Mica, Grey', stock: 5,
        image: 'assets/img/cars/corolla.svg', featured: true,
        description: 'Toyota Corolla Altis X 1.6 — Pakistan ki sab se bharosemand family sedan. Smooth CVT gearbox, comfortable cabin aur behtareen resale value.',
        features: 'CVT Automatic, Push Start, Climate Control, 7 Airbags, Reverse Camera, Alloy Wheels, Cruise Control, LED Headlamps'
    },
    {
        id: 2, brand: 'Honda', model: 'Civic', variant: 'Oriel 1.5 Turbo', year: 2026, price: 9399000,
        body_type: 'Sedan', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 1500, seats: 5,
        mileage: '13-15 km/l', colors: 'Platinum White, Lunar Silver, Crystal Black, Meteoroid Grey', stock: 3,
        image: 'assets/img/cars/civic.svg', featured: true,
        description: 'Honda Civic Oriel 1.5 Turbo — sporty look, powerful turbo engine aur premium interior. Young drivers ki pasandeeda car.',
        features: 'Turbo Engine, Honda Sensing, Sunroof, Leather Seats, Smart Key, Lane Watch Camera, Paddle Shifters, Dual Zone AC'
    },
    {
        id: 3, brand: 'Honda', model: 'City', variant: 'Aspire 1.5 CVT', year: 2026, price: 5849000,
        body_type: 'Sedan', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 1500, seats: 5,
        mileage: '14-16 km/l', colors: 'Taffeta White, Lunar Silver, Modern Steel, Crystal Black', stock: 6,
        image: 'assets/img/cars/city.svg', featured: true,
        description: 'Honda City Aspire 1.5 — fuel efficient, spacious aur affordable sedan. Shehar aur highway dono ke liye perfect.',
        features: 'CVT Automatic, Push Start, Touchscreen Infotainment, Reverse Camera, Alloy Wheels, Cruise Control'
    },
    {
        id: 4, brand: 'Suzuki', model: 'Alto', variant: 'VXL AGS', year: 2026, price: 3290000,
        body_type: 'Hatchback', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 660, seats: 4,
        mileage: '20-22 km/l', colors: 'White, Silky Silver, Graphite Grey, Red', stock: 8,
        image: 'assets/img/cars/alto.svg', featured: true,
        description: 'Suzuki Alto VXL AGS — sab se zyada fuel average wali automatic city car. Pehli car ke liye behtareen choice.',
        features: 'AGS Automatic, Dual Airbags, ABS, Power Windows, Keyless Entry, Touchscreen'
    },
    {
        id: 5, brand: 'Suzuki', model: 'Swift', variant: 'GLX CVT', year: 2026, price: 4899000,
        body_type: 'Hatchback', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 1200, seats: 5,
        mileage: '16-18 km/l', colors: 'Pearl White, Silky Silver, Fire Red, Blue', stock: 2,
        image: 'assets/img/cars/swift.svg', featured: true,
        description: 'Suzuki Swift GLX CVT — stylish hatchback, zabardast handling aur modern features ke saath.',
        features: 'CVT Automatic, Push Start, Climate Control, Reverse Camera, Alloy Wheels, Android Auto & Apple CarPlay'
    },
    {
        id: 6, brand: 'Toyota', model: 'Fortuner', variant: 'Legender 2.8 4x4', year: 2026, price: 19599000,
        body_type: 'SUV', fuel: 'Diesel', transmission: 'Automatic', engine_cc: 2800, seats: 7,
        mileage: '9-11 km/l', colors: 'Pearl White, Attitude Black, Silver', stock: 2,
        image: 'assets/img/cars/fortuner.svg', featured: true,
        description: 'Toyota Fortuner Legender 2.8 Diesel 4x4 — powerful 7-seater SUV, har raste ke liye tayyar. Shandaar road presence.',
        features: '4x4 Drive, 2.8 Turbo Diesel, 7 Seats, 360 Camera, Leather Seats, Power Tailgate, Wireless Charging, 7 Airbags'
    },
    {
        id: 7, brand: 'Kia', model: 'Sportage', variant: 'AWD 2.0', year: 2026, price: 8999000,
        body_type: 'SUV', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 2000, seats: 5,
        mileage: '10-12 km/l', colors: 'Snow White Pearl, Steel Grey, Aurora Black, Gravity Blue', stock: 4,
        image: 'assets/img/cars/sportage.svg', featured: false,
        description: 'Kia Sportage AWD — modern family SUV, panoramic sunroof aur all-wheel drive ke saath.',
        features: 'All Wheel Drive, Panoramic Sunroof, Push Start, Ventilated Seats, Electric Parking Brake, 6 Airbags'
    },
    {
        id: 8, brand: 'Hyundai', model: 'Tucson', variant: 'AWD Ultimate', year: 2026, price: 9599000,
        body_type: 'SUV', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 2000, seats: 5,
        mileage: '10-12 km/l', colors: 'Polar White, Phantom Black, Amazon Grey, Titan Grey', stock: 3,
        image: 'assets/img/cars/tucson.svg', featured: false,
        description: 'Hyundai Tucson AWD Ultimate — bold design, smart safety features aur aaraamdeh safar.',
        features: 'All Wheel Drive, Smart Sense Safety, Panoramic Sunroof, Digital Cluster, Wireless Charging, Power Seats'
    },
    {
        id: 9, brand: 'MG', model: 'HS', variant: 'Essence 1.5 Turbo', year: 2026, price: 8799000,
        body_type: 'Crossover', fuel: 'Petrol', transmission: 'Automatic', engine_cc: 1500, seats: 5,
        mileage: '11-13 km/l', colors: 'Dover White, Starry Black, Regal Blue, Diamond Red', stock: 0,
        image: 'assets/img/cars/mghs.svg', featured: false,
        description: 'MG HS Essence — luxury crossover, turbo engine aur feature-packed cabin. (Nayi shipment jald aa rahi hai)',
        features: '1.5 Turbo, Panoramic Sunroof, 360 Camera, ADAS, Ambient Lighting, Leather Seats'
    }
];
