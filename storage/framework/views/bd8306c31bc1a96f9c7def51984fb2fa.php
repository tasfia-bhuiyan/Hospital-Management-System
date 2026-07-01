<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospital Management System</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="antialiased bg-white text-gray-900">
    <header class="absolute inset-x-0 top-0 z-20">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8">
            <a href="/" class="flex items-center gap-3 text-white">
                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-cyan-500 font-bold">H</div>
                <span class="text-lg font-semibold">HealthCare HMS</span>
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium text-white md:flex">
                <a href="/" class="hover:text-cyan-200">Home</a>
                <a href="#services" class="hover:text-cyan-200">Services</a>
                <a href="#about" class="hover:text-cyan-200">About</a>
                <a href="#contact" class="hover:text-cyan-200">Contact</a>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative group">
                    <button class="rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/30 hover:bg-white/20">
                        Portals
                    </button>
                    <div class="invisible absolute right-0 mt-2 w-48 rounded-md bg-white py-2 shadow-lg ring-1 ring-black/5 group-hover:visible">
                        <a href="<?php echo e(route('login')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Admin Portal</a>
                        <a href="<?php echo e(route('login')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Doctor Portal</a>
                        <a href="<?php echo e(route('login')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Patient Portal</a>
                    </div>
                </div>

                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>" class="hidden rounded-full px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/30 hover:bg-white/10 sm:inline-flex">
                        Login
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="rounded-full bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                        Sign Up
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="rounded-full bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                        Go to Dashboard
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
        <section class="relative min-h-[720px] bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1800&q=80');">
            <div class="absolute inset-0 bg-slate-950/65"></div>
            <div class="relative mx-auto flex min-h-[720px] max-w-7xl items-center px-6 lg:px-8">
                <div class="max-w-3xl pt-20 text-white">
                    <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-cyan-200">Modern Healthcare Portal</p>
                    <h1 class="text-4xl font-bold tracking-tight sm:text-6xl">Transforming Lives Through Excellence in Healthcare</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-100">
                        A connected hospital platform for appointments, doctors, prescriptions, billing, and patient care.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="<?php echo e(route('login')); ?>" class="rounded-md bg-cyan-500 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-cyan-400">Book Now</a>
                        <a href="#services" class="rounded-md bg-white/10 px-6 py-3 text-sm font-semibold text-white ring-1 ring-white/40 hover:bg-white/20">Learn More</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="bg-gray-50 py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mb-10 max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-wide text-cyan-600">Our Services</p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">Care pathways built around patients</h2>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-lg bg-white p-8 shadow-sm ring-1 ring-gray-200">
                        <div class="text-4xl">+</div>
                        <h3 class="mt-5 text-xl font-semibold">Find a Doctor</h3>
                        <p class="mt-3 text-gray-600">Search specialists by department and availability.</p>
                        <a href="<?php echo e(route('login')); ?>" class="mt-6 inline-block font-semibold text-cyan-700">Learn More</a>
                    </div>
                    <div class="rounded-lg bg-white p-8 shadow-sm ring-1 ring-gray-200">
                        <div class="text-4xl">#</div>
                        <h3 class="mt-5 text-xl font-semibold">Make an Appointment</h3>
                        <p class="mt-3 text-gray-600">Book appointments and track approval status online.</p>
                        <a href="<?php echo e(route('login')); ?>" class="mt-6 inline-block font-semibold text-cyan-700">Learn More</a>
                    </div>
                    <div class="rounded-lg bg-white p-8 shadow-sm ring-1 ring-gray-200">
                        <div class="text-4xl">?</div>
                        <h3 class="mt-5 text-xl font-semibold">Find a Condition</h3>
                        <p class="mt-3 text-gray-600">Connect symptoms with departments and clinical support.</p>
                        <a href="#contact" class="mt-6 inline-block font-semibold text-cyan-700">Learn More</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="contact" class="bg-slate-950 py-14 text-slate-300">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-6 md:grid-cols-4 lg:px-8">
            <div>
                <h4 class="font-semibold text-white">Hospital Address</h4>
                <p class="mt-4 text-sm leading-6">123 Medical Avenue<br>Dhaka, Bangladesh<br>support@healthcare.test</p>
            </div>
            <div>
                <h4 class="font-semibold text-white">Patient Info</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>Appointments</li>
                    <li>Billing</li>
                    <li>Prescriptions</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white">Research & Education</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>Clinical Programs</li>
                    <li>Health Library</li>
                    <li>Medical Training</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white">Professional</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>Doctor Portal</li>
                    <li>Admin Portal</li>
                    <li>Careers</li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\Users\wwwan\hospital-management-system\resources\views/welcome.blade.php ENDPATH**/ ?>