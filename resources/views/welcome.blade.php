<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Happy Paws | Find Your Perfect Furry Friend</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-[#f6f3ee] font-['Outfit'] text-[#1f1a17] antialiased">
    <div class="w-full bg-[#f6f3ee]">
        <header class="px-5 pt-5 md:px-8 md:pt-8">
            <nav
                class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#e9e2d8] bg-white px-4 py-3 md:px-6">
                <a href="#home" class="inline-flex items-center gap-2 text-lg font-extrabold tracking-tight">
                    <span
                        class="grid h-8 w-8 place-items-center rounded-full bg-[#f0822b] text-xs font-bold text-white">HP</span>
                    <span>Happy<span class="text-[#f0822b]">Paws</span></span>
                </a>

                <div class="hidden items-center gap-7 text-sm font-medium text-[#5c534c] md:flex">
                    <a href="#home" class="transition hover:text-black">Home</a>
                    <a href="#services" class="transition hover:text-black">Services</a>
                    <a href="#pets" class="transition hover:text-black">Our Pets</a>
                    <a href="#team" class="transition hover:text-black">Team</a>
                    <a href="#about" class="transition hover:text-black">About</a>
                </div>

                <div class="flex items-center gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="rounded-full border border-[#d8d1c7] px-4 py-2 text-sm font-semibold text-[#433a34] transition hover:bg-[#f3efe9]">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="rounded-full border border-[#d8d1c7] px-4 py-2 text-sm font-semibold text-[#433a34] transition hover:bg-[#f3efe9]">Log
                                in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="rounded-full bg-[#2f2018] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#1e130d]">Adopt
                                    Now</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>
        </header>

        <main>
            <section id="home" class="px-5 pb-14 pt-10 md:px-8 md:pb-20 md:pt-14">
                <div class="grid items-center gap-10 lg:grid-cols-2">
                    <div class="animate-fade-up">
                        <p
                            class="inline-flex rounded-full border border-[#e7dfd2] bg-white px-4 py-1 text-xs font-semibold text-[#756b63] sm:text-sm">
                            Over 5,000+ happy pets adopted
                        </p>
                        <h1
                            class="mt-5 max-w-[16ch] text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl md:text-6xl">
                            Find Your <span class="text-[#f0822b]">Perfect</span> Furry Friend
                        </h1>
                        <p class="mt-5 max-w-[52ch] text-[15px] text-[#6a6058] sm:text-base">
                            Open your heart and home to a loving companion. Every pet deserves a family, and every
                            family deserves the unconditional
                            love of a pet.
                        </p>

                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            <a href="#pets"
                                class="rounded-full bg-[#2f2018] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1f140f]">
                                Start Adopting
                            </a>
                            <a href="#about"
                                class="rounded-full border border-[#d7cec2] bg-white px-5 py-2.5 text-sm font-semibold text-[#3f3732] transition hover:bg-[#f2ede6]">
                                Learn More
                            </a>
                        </div>

                        <div
                            class="mt-8 inline-flex items-center gap-3 rounded-2xl border border-[#e3dbcf] bg-white px-4 py-3">
                            <div class="flex -space-x-2">
                                <img src="https://images.unsplash.com/photo-1547425260-76bcadfb4f2c?auto=format&fit=crop&w=120&q=80"
                                    alt="Customer" class="h-8 w-8 rounded-full border-2 border-white object-cover">
                                <img src="https://images.unsplash.com/photo-1504593811423-6dd665756598?auto=format&fit=crop&w=120&q=80"
                                    alt="Customer" class="h-8 w-8 rounded-full border-2 border-white object-cover">
                                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&q=80"
                                    alt="Customer" class="h-8 w-8 rounded-full border-2 border-white object-cover">
                            </div>
                            <p class="text-sm font-semibold text-[#4d443d]">Our Happy Customers</p>
                        </div>
                    </div>

                    <div class="relative animate-fade-up [animation-delay:180ms]">
                        <div class="rounded-[28px] border border-[#e3dacc] bg-white p-3 shadow-lg">
                            <img src="https://images.unsplash.com/photo-1525253086316-d0c936c814f8?auto=format&fit=crop&w=980&q=80"
                                alt="Cat and dog sitting together" class="h-[420px] w-full rounded-[22px] object-cover">
                        </div>
                        <div
                            class="absolute -right-2 top-4 rounded-xl bg-[#f7a338] px-3 py-1 text-xs font-bold text-white sm:right-3">
                            Now Looking for Love</div>
                        <div
                            class="absolute -bottom-2 right-4 rounded-xl border border-[#e5dccf] bg-white px-3 py-2 text-xs font-semibold text-[#4a423c] sm:bottom-4">
                            Best Petcare Awards
                        </div>
                    </div>
                </div>
            </section>

            <section id="services" class="px-5 pb-16 md:px-8 md:pb-20">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#f0822b]">Why Choose Us</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Everything Your <span
                            class="text-[#f0822b]">Pet</span> Needs</h2>
                    <p class="mt-4 text-[#6c625a]">We make adoption and pet care simple through trusted support,
                        complete health checks, and loving community care.</p>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6">
                        <span
                            class="inline-flex rounded-lg bg-[#fff1e6] px-2 py-1 text-xs font-semibold text-[#f0822b]">Care</span>
                        <h3 class="mt-3 text-xl font-bold">Loving Care</h3>
                        <p class="mt-2 text-sm text-[#6b6159]">Every pet in our care receives affection and safe shelter
                            while waiting for their forever home.</p>
                    </article>
                    <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6">
                        <span
                            class="inline-flex rounded-lg bg-[#fff7dc] px-2 py-1 text-xs font-semibold text-[#b18800]">Health</span>
                        <h3 class="mt-3 text-xl font-bold">Fully Vaccinated</h3>
                        <p class="mt-2 text-sm text-[#6b6159]">All listed pets are medically checked and vaccinated
                            before adoption for peace of mind.</p>
                    </article>
                    <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6">
                        <span
                            class="inline-flex rounded-lg bg-[#e9f8df] px-2 py-1 text-xs font-semibold text-[#4f8a1f]">Support</span>
                        <h3 class="mt-3 text-xl font-bold">24/7 Helpdesk</h3>
                        <p class="mt-2 text-sm text-[#6b6159]">Our team is available to answer your care questions and
                            provide practical guidance.</p>
                    </article>
                    <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6">
                        <span
                            class="inline-flex rounded-lg bg-[#e7f7ef] px-2 py-1 text-xs font-semibold text-[#27895f]">Community</span>
                        <h3 class="mt-3 text-xl font-bold">Community</h3>
                        <p class="mt-2 text-sm text-[#6b6159]">Join a network of pet lovers and share advice, stories,
                            and support with fellow adopters.</p>
                    </article>
                    <article class="rounded-2xl border border-[#0d4b39] bg-[#0d4b39] p-6 text-white">
                        <span
                            class="inline-flex rounded-lg bg-white px-2 py-1 text-xs font-semibold text-[#0d4b39]">Guarantee</span>
                        <h3 class="mt-3 text-xl font-bold">Health Guarantee</h3>
                        <p class="mt-2 text-sm text-[#d7ece5]">We provide a complete post-adoption health guideline and
                            support for every pet parent.</p>
                    </article>
                    <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6">
                        <span
                            class="inline-flex rounded-lg bg-[#e8fbfb] px-2 py-1 text-xs font-semibold text-[#23989f]">Match</span>
                        <h3 class="mt-3 text-xl font-bold">Perfect Match</h3>
                        <p class="mt-2 text-sm text-[#6b6159]">Our matching process helps you find a pet that fits your
                            lifestyle and family setup.</p>
                    </article>
                </div>
            </section>

            <section id="pets" class="bg-[#0d4b39] px-5 py-16 text-white md:px-8 md:py-20">
                <div class="mx-auto max-w-5xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#9fd0c1]">Meet Our Friends</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Pets Looking for Love</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-[#cee3dc]">These adorable pets are waiting for a warm home.
                        Connect, visit, and adopt with confidence.</p>

                    <div class="mt-10 grid gap-4 md:grid-cols-3">
                        <article class="rounded-2xl border border-[#236955] bg-[#145842] p-3 text-left">
                            <img src="https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=640&q=80"
                                alt="Orange cat" class="h-40 w-full rounded-xl object-cover">
                            <h3 class="mt-3 text-lg font-bold">Milo</h3>
                            <p class="text-sm text-[#cae5dc]">2 years old | playful indoor cat</p>
                        </article>
                        <article class="rounded-2xl border border-[#236955] bg-[#145842] p-3 text-left">
                            <img src="https://images.unsplash.com/photo-1583512603784-a8e3ea8359b0?auto=format&fit=crop&w=640&q=80"
                                alt="Small dog" class="h-40 w-full rounded-xl object-cover">
                            <h3 class="mt-3 text-lg font-bold">Coco</h3>
                            <p class="text-sm text-[#cae5dc]">1 year old | gentle and friendly</p>
                        </article>
                        <article class="rounded-2xl border border-[#236955] bg-[#145842] p-3 text-left">
                            <img src="https://images.unsplash.com/photo-1592194996308-7b43878e84a6?auto=format&fit=crop&w=640&q=80"
                                alt="Fluffy cat" class="h-40 w-full rounded-xl object-cover">
                            <h3 class="mt-3 text-lg font-bold">Sunny</h3>
                            <p class="text-sm text-[#cae5dc]">3 years old | calm lap companion</p>
                        </article>
                    </div>

                    <a href="#about"
                        class="mt-8 inline-flex rounded-full border border-[#2b6f5b] bg-[#145842] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#1a6a4f]">View
                        More</a>
                </div>
            </section>

            <section id="about" class="px-5 py-16 md:px-8 md:py-20">
                <div class="mx-auto max-w-6xl">
                    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#f0822b]">About Us</p>
                            <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">What Our Pet Parents
                                Say</h2>
                        </div>
                        <p class="max-w-xl text-sm text-[#6f655d]">Happy Paws connects families with healthy, cared-for
                            pets while supporting responsible adoption and lifelong pet wellness.</p>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-4">
                        <article class="rounded-2xl border border-[#e4dbcf] bg-[#f5e8cf] p-6">
                            <p class="text-5xl font-extrabold leading-none">4.9</p>
                            <p class="mt-2 text-sm font-semibold text-[#6a6158]">Average Rating</p>
                            <p class="mt-4 text-xs text-[#6f665d]">Based on 2,300+ reviews from verified adopters.</p>
                        </article>
                        <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6">
                            <p class="text-sm text-[#f0822b]">★★★★★</p>
                            <p class="mt-3 text-sm text-[#5f554d]">"The adoption process was clear and quick. Our dog
                                settled in within days, and the team checked in after we got home."</p>
                            <p class="mt-4 text-sm font-semibold">- Carla M.</p>
                        </article>
                        <article class="rounded-2xl border border-[#e4dbcf] bg-[#f4efda] p-6">
                            <p class="text-sm text-[#f0822b]">★★★★★</p>
                            <p class="mt-3 text-sm text-[#5f554d]">"Staff were patient and helped us choose a cat that
                                matched our apartment setup. Very smooth and honest service."</p>
                            <p class="mt-4 text-sm font-semibold">- Jason R.</p>
                        </article>
                        <article class="rounded-2xl border border-[#d8e4ce] bg-[#eaf5df] p-6">
                            <p class="text-sm text-[#f0822b]">★★★★★</p>
                            <p class="mt-3 text-sm text-[#5f554d]">"Love the post-adoption tips. We felt supported even
                                after bringing our pet home."</p>
                            <p class="mt-4 text-sm font-semibold">- Mica T.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="team" class="bg-[#fff8ef] px-5 py-16 md:px-8 md:py-20">
                <div class="mx-auto max-w-6xl">
                    <div class="mx-auto max-w-3xl text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#f0822b]">Our Team</p>
                        <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">The People Behind Happy
                            Paws</h2>
                        <p class="mt-4 text-[#6a6058]">Meet the team members helping us deliver a smooth and caring pet
                            adoption experience.</p>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6 text-center">
                            <div
                                class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#ffe5d1] text-sm font-bold text-[#d46a16]">
                                MT</div>
                            <h3 class="mt-4 text-lg font-bold">May Taclobos</h3>
                            <p
                                class="mt-2 inline-flex rounded-full bg-[#f3efe9] px-3 py-1 text-xs font-semibold text-[#5f554d]">
                                Project Manager
                            </p>
                        </article>

                        <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6 text-center">
                            <div
                                class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#e3f6ed] text-sm font-bold text-[#1f7a55]">
                                MM</div>
                            <h3 class="mt-4 text-lg font-bold">Marichel Manzano</h3>
                            <p
                                class="mt-2 inline-flex rounded-full bg-[#f3efe9] px-3 py-1 text-xs font-semibold text-[#5f554d]">
                                Frontend Developer
                            </p>
                        </article>

                        <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6 text-center">
                            <div
                                class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#e7f0ff] text-sm font-bold text-[#1f4fa6]">
                                JB</div>
                            <h3 class="mt-4 text-lg font-bold">Jodelyn Besano</h3>
                            <p
                                class="mt-2 inline-flex rounded-full bg-[#f3efe9] px-3 py-1 text-xs font-semibold text-[#5f554d]">
                                Backend Developer
                            </p>
                        </article>

                        <article class="rounded-2xl border border-[#e4dbcf] bg-white p-6 text-center">
                            <div
                                class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#fff4d8] text-sm font-bold text-[#9c6f00]">
                                EG</div>
                            <h3 class="mt-4 text-lg font-bold">Emeliza Garlit</h3>
                            <p
                                class="mt-2 inline-flex rounded-full bg-[#f3efe9] px-3 py-1 text-xs font-semibold text-[#5f554d]">
                                QA Tester
                            </p>
                        </article>
                    </div>
                </div>
            </section>
        </main>

        <section class="px-5 pb-5 md:px-8 md:pb-8">
            <div class="rounded-2xl bg-[#4b3529] px-6 py-10 text-center text-white">
                <h3 class="text-3xl font-extrabold tracking-tight">Ready to Find Your New Best Friend?</h3>
                <p class="mx-auto mt-3 max-w-2xl text-[#ddcdc2]">Call or visit Happy Paws to meet available pets and
                    start your adoption journey today.</p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="#pets"
                        class="rounded-full bg-white px-5 py-2 text-sm font-semibold text-[#2f2018] transition hover:bg-[#f0ebe5]">Browse
                        Pets</a>
                    <a href="#home"
                        class="rounded-full border border-[#7b6154] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#5d4334]">Book
                        Visit</a>
                </div>
            </div>

            <footer class="mt-4 rounded-2xl bg-[#232323] px-6 py-8 text-[#cccccc]">
                <div class="grid gap-8 md:grid-cols-4">
                    <div>
                        <p class="text-lg font-extrabold text-white">Happy Paws</p>
                        <p class="mt-3 text-sm text-[#b4b4b4]">Connecting loving families with healthy pets through
                            responsible adoption.</p>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Company</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li><a href="#about" class="hover:text-white">About</a></li>
                            <li><a href="#services" class="hover:text-white">Services</a></li>
                            <li><a href="#pets" class="hover:text-white">Our Pets</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Support</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white">Contact Us</a></li>
                            <li><a href="#" class="hover:text-white">FAQs</a></li>
                            <li><a href="#" class="hover:text-white">Help Center</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Resources</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white">Pet Care Tips</a></li>
                            <li><a href="#" class="hover:text-white">Adoption Guide</a></li>
                            <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                <p class="mt-8 border-t border-[#3b3b3b] pt-4 text-center text-xs text-[#9d9d9d]">© {{ date('Y') }}
                    Happy Paws. All rights reserved.</p>
            </footer>
        </section>
    </div>
</body>

</html>
