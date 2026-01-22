<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    $destinations = \App\Models\Destination::latest()->take(5)->get();
    $testimonials = \App\Models\Testimonial::where('status', 'approved')->where('is_featured', true)->latest()->take(3)->get();
    $blogs = \App\Models\Blog::where('is_published', true)->latest()->take(3)->get();
    return view('travels.index', compact('destinations', 'testimonials', 'blogs'));
})->name('home');
Route::get('/travels/destinations', function () {
    $destinations = \App\Models\Destination::latest()->get();
    return view('travels.destination', compact('destinations'));
})->name('travels.destinations');
Route::get('/travels/destination/{id}', function ($id) {
    $destination = \App\Models\Destination::findOrFail($id);
    // Find tours that match the destination name (since strictly linked by location string)
    $tours = \App\Models\TourPackage::where('location', $destination->name)->where('status', 'active')->get();
    $testimonials = \App\Models\Testimonial::where('destination', $destination->name)
        ->where('status', 'approved')
        ->whereNotNull('photo')
        ->latest()
        ->take(4)
        ->get();

    return view('travels.detail-destination', compact('destination', 'tours', 'testimonials'));
})->name('travels.detail-destination');
Route::get('/travels/tour/{slug}', function ($slug) {
    $tour = \App\Models\TourPackage::where('slug', $slug)->firstOrFail();
    return view('travels.itinerary', compact('tour'));
})->name('travels.itinerary');
Route::get('/travels/payment/{slug}', function ($slug) {
    $tour = \App\Models\TourPackage::where('slug', $slug)->firstOrFail();
    return view('travels.payment', compact('tour'));
})->name('travels.payment');
Route::post('/travels/payment/{slug}', function (\Illuminate\Http\Request $request, $slug) {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $tour = \App\Models\TourPackage::where('slug', $slug)->firstOrFail();

    // Calculate total price based on guests (simple calculation for now: 1 base price + additional guests)
    // In a real app, this should come from the form properly, but let's assume 1 guest for base + additional
    // The previous form doesn't actually post guest count easily without JS handling submission, 
    // but let's assume for now we just create a booking for the logged-in user at base price (simplification as requested: "pesananya di payment masuk ke bopking")
    // Note: The payment form in blade is highly dynamic using AlpineJS. We should probably just rely on the user being logged in for the main booking record.
    // For this task, I will capture the basics to create a record.

    $booking = \App\Models\Booking::create([
        'user_id' => auth()->id(),
        'tour_package_id' => $tour->id,
        'booking_date' => now(),
        'status' => 'pending', // Initial status pending verification
        'total_price' => $tour->price, // Default to base price for this iteration
    ]);

    // Create notification for admin
    \App\Models\Notification::create([
        'type' => 'booking',
        'title' => 'New Booking Received',
        'message' => auth()->user()->name . ' booked "' . $tour->name . '" for IDR ' . number_format((float) $tour->price, 0),
        'data' => [
            'booking_id' => $booking->id,
            'tour_package_id' => $tour->id,
            'user_id' => auth()->id(),
        ],
    ]);

    return redirect()->route('travels.success', ['booking' => $booking->id]);
})->name('travels.payment.store');

Route::get('/travels/success/{booking}', function ($booking) {
    $booking = \App\Models\Booking::with(['tourPackage', 'user'])->findOrFail($booking);
    return view('travels.success', compact('booking'));
})->name('travels.success');

Route::get('/my-bookings', function () {
    $bookings = \App\Models\Booking::with('tourPackage')
        ->where('user_id', auth()->id())
        ->latest('booking_date')
        ->paginate(10);
    return view('travels.my-bookings', compact('bookings'));
})->middleware(['auth', 'verified'])->name('my-bookings');

Route::get('/travels/tours', function () {
    $packages = \App\Models\TourPackage::where('status', 'active')->latest()->simplePaginate(9);
    return view('travels.tours', compact('packages'));
})->name('travels.tours');
Route::get('/travels/about', function () {
    $guides = \App\Models\Guide::where('status', 'active')->latest()->get();
    $blogs = \App\Models\Blog::where('is_published', true)->latest()->take(3)->get();
    return view('travels.about', compact('guides', 'blogs'));
})->name('travels.about');

Route::get('/travels/guide/{id}', function ($id) {
    $guide = \App\Models\Guide::findOrFail($id);
    return view('travels.detail-guide', compact('guide'));
})->name('travels.guide');
Route::get('/travels/blog', function () {
    $featured = \App\Models\Blog::where('is_published', true)->latest()->first();
    $blogs = \App\Models\Blog::where('is_published', true)
        ->when($featured, function ($query) use ($featured) {
            return $query->where('id', '!=', $featured->id);
        })
        ->latest()
        ->paginate(9);

    return view('travels.blog', compact('blogs', 'featured'));
})->name('travels.blog');

Route::get('/travels/blog/{slug}', function ($slug) {
    $blog = \App\Models\Blog::with('author')->where('slug', $slug)->where('is_published', true)->firstOrFail();
    $related = \App\Models\Blog::where('is_published', true)
        ->where('id', '!=', $blog->id)
        ->where('category', $blog->category)
        ->limit(3)
        ->get();
    return view('travels.detail-blog', compact('blog', 'related'));
})->name('travels.blog-detail');
Route::view('/travels/testimoni', 'travels.testimoni')->name('travels.testimoni');
Route::view('/help-center', 'travels.help-center')->name('travels.help-center');
Route::view('/terms-of-service', 'travels.terms')->name('travels.terms');
Route::view('/privacy-policy', 'travels.privacy')->name('travels.privacy');
Route::view('/contact-us', 'travels.contact')->name('travels.contact');

// User Dashboard (for regular users)
// User Dashboard (redirect to home for now)
Route::get('dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes (protected by admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Admin Dashboard
    // Admin Dashboard
    Route::get('dashboard', function () {
        $destinations = \App\Models\Destination::latest()->take(3)->get();
        $packages = \App\Models\TourPackage::latest()->take(3)->get();
        $testimonials = \App\Models\Testimonial::latest()->take(5)->get();
        $bookings = \App\Models\Booking::with(['user', 'tourPackage'])->latest()->take(5)->get();

        // Statistics
        $totalBookings = \App\Models\Booking::count();
        $totalRevenue = \App\Models\Booking::where('status', 'confirmed')->sum('total_price');
        $pendingPayments = \App\Models\Booking::where('status', 'pending')->count();

        // Simple most popular package (by total bookings)
        $popularPackageId = \App\Models\Booking::select('tour_package_id')
            ->selectRaw('count(*) as count')
            ->groupBy('tour_package_id')
            ->orderByDesc('count')
            ->limit(1)
            ->value('tour_package_id');

        $popularPackage = $popularPackageId
            ? \App\Models\TourPackage::withCount(['bookings as bookings_count'])->find($popularPackageId)
            : null;

        // Chart Data (Last 7 Days)
        $chartData = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo)->format('Y-m-d');
            return \App\Models\Booking::whereDate('booking_date', $date)->count();
        });

        return view('admin.dashboard', compact(
            'destinations',
            'packages',
            'testimonials',
            'bookings',
            'totalBookings',
            'totalRevenue',
            'pendingPayments',
            'popularPackage',
            'chartData'
        ));
    })->name('admin.dashboard');

    // Booking Verification
    Route::post('/bookings/{id}/verify', function ($id) {
        $booking = \App\Models\Booking::findOrFail($id);
        $booking->update(['status' => 'confirmed']);

        \App\Models\Notification::create([
            'type' => 'booking_confirmed',
            'title' => 'Booking Confirmed',
            'message' => 'Your booking for ' . $booking->tourPackage->name . ' has been confirmed.',
            'data' => [
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
            ],
            // In a real app we'd map this to a user_id column or polymorphic relation to notify the specific user
        ]);

        return back()->with('success', 'Booking confirmed successfully.');
    })->name('admin.bookings.verify');

    // Destinations
    Route::view('destinations', 'admin.destination-master')->name('admin.destinations');
    Route::view('destinations/create', 'admin.create-destination')->name('admin.destinations.create');
    Route::get('destinations/{id}/edit', function ($id) {
        return view('admin.create-destination', ['id' => $id]);
    })->name('admin.destinations.edit');
    Route::view('destinations/trash', 'admin.destination-trash')->name('admin.destinations.trash');

    // Tour Packages
    Route::get('tour-packages', function () {
        $totalPackages = \App\Models\TourPackage::count();
        $activePackages = \App\Models\TourPackage::where('status', 'active')->count();
        $draftPackages = \App\Models\TourPackage::where('status', 'draft')->count();
        $soldOutPackages = \App\Models\TourPackage::where('status', 'sold_out')->count();

        return view('admin.tour-packages', compact(
            'totalPackages',
            'activePackages',
            'draftPackages',
            'soldOutPackages'
        ));
    })->name('admin.packages');
    Route::view('tour-packages/create', 'admin.create-package')->name('admin.packages.create');
    Route::get('tour-packages/{id}/edit', function ($id) {
        return view('admin.create-package', ['id' => $id]);
    })->name('admin.packages.edit');
    Route::view('tour-packages/trash', 'admin.tour-package-trash')->name('admin.packages.trash');

    // Guides
    Route::view('guides', 'admin.guide-master')->name('admin.guides');
    Route::view('guides/create', 'admin.create-guide')->name('admin.guides.create');
    Route::get('guides/{id}/edit', function ($id) {
        return view('admin.create-guide', ['id' => $id]);
    })->name('admin.guides.edit');
    Route::view('guides/trash', 'admin.guide-trash')->name('admin.guides.trash');

    // Blog / News
    Route::view('blogs', 'admin.blog-master')->name('admin.blogs');
    Route::view('blogs/create', 'admin.create-blog')->name('admin.blogs.create');
    Route::get('blogs/{id}/edit', function ($id) {
        return view('admin.create-blog', ['id' => $id]);
    })->name('admin.blogs.edit');
    Route::view('blogs/trash', 'admin.blog-trash')->name('admin.blogs.trash');

    // Operations
    Route::get('live-bookings', function () {
        // Statistics for 24h
        $total24h = \App\Models\Booking::where('booking_date', '>=', now()->subDay())->count();
        $pendingCount = \App\Models\Booking::where('status', 'pending')->count();
        $revenue24h = \App\Models\Booking::where('booking_date', '>=', now()->subDay())
            ->where('status', 'confirmed')
            ->sum('total_price');

        // Get all bookings with pagination
        $bookings = \App\Models\Booking::with(['user', 'tourPackage'])
            ->latest('booking_date')
            ->paginate(10);

        return view('admin.live-bookings', compact('total24h', 'pendingCount', 'revenue24h', 'bookings'));
    })->name('admin.live-bookings');
    Route::get('user-reviews', function () {
        $totalReviews = \App\Models\Testimonial::count();
        $pendingReviews = \App\Models\Testimonial::where('status', 'pending')->count();
        $avgRating = \App\Models\Testimonial::avg('rating') ?? 0;

        // Round to 1 decimal place
        $avgRating = round($avgRating, 1);

        return view('admin.user-reviews', compact(
            'totalReviews',
            'pendingReviews',
            'avgRating'
        ));
    })->name('admin.user-reviews');
});

// User Settings (for all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    // User-specific settings (public layout)
    Route::get('user/settings/profile', \App\Livewire\UserSettings\UpdateProfileForm::class)->name('user.profile.edit');
    Route::get('user/settings/password', \App\Livewire\UserSettings\UpdatePasswordForm::class)->name('user.password.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
